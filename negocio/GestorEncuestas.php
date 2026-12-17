<?php

require_once __DIR__ . '/../datos/EncuestaRepositorio.php';
require_once __DIR__ . '/../datos/PacienteEncuestaRepositorio.php';

class GestorEncuestas
{
    private $conexion;
    private $encuestas;
    private $pacientes;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
        $this->encuestas = new EncuestaRepositorio($conexion);
        $this->pacientes = new PacienteEncuestaRepositorio($conexion);
    }

    public function listarCategorias()
    {
        return $this->encuestas->listarCategorias();
    }

    public function listarAdministracion()
    {
        return $this->encuestas->listarAdministracion();
    }

    public function listarDisponibles($idPaciente, $categoria)
    {
        if ($categoria !== 'todas' && $categoria !== 'otras' && (!ctype_digit($categoria) || (int)$categoria < 1)) {
            throw new InvalidArgumentException('enc_error_categoria');
        }
        return $this->encuestas->listarDisponibles($idPaciente, $categoria);
    }

    public function obtenerEncuesta($idEncuesta)
    {
        $encuesta = $this->encuestas->buscarPorId($idEncuesta);
        if (!$encuesta) {
            throw new InvalidArgumentException('enc_error_inexistente');
        }
        $encuesta['preguntas'] = $this->encuestas->obtenerPreguntas($idEncuesta);
        $encuesta['bloqueada'] = $this->encuestas->tieneRespuestas($idEncuesta);
        return $encuesta;
    }

    public function comprobarDisponible($encuesta, $idPaciente)
    {
        if (!$encuesta || $encuesta['estadoRecurso'] !== 'Publicado' || !$encuesta['vigente']) {
            throw new InvalidArgumentException('enc_error_disponible');
        }
        if ($this->encuestas->yaRespondio($encuesta['idEncuesta'], $idPaciente)) {
            throw new InvalidArgumentException('enc_error_repetida');
        }
    }

    public function obtenerParaResponder($idEncuesta, $idPaciente)
    {
        $encuesta = $this->encuestas->buscarPorId($idEncuesta);
        $this->comprobarDisponible($encuesta, $idPaciente);
        $encuesta['preguntas'] = $this->encuestas->obtenerPreguntas($idEncuesta);
        return $encuesta;
    }

    private function leerTexto($entrada, $clave)
    {
        if (!isset($entrada[$clave])) {
            return '';
        }
        if (!is_string($entrada[$clave]) || !mb_check_encoding($entrada[$clave], 'UTF-8')) {
            throw new InvalidArgumentException('enc_error_formato');
        }
        return trim($entrada[$clave]);
    }

    private function validarDatos($entrada)
    {
        $datos = [];
        $datos['titulo'] = $this->leerTexto($entrada, 'titulo');
        $datos['descripcion'] = $this->leerTexto($entrada, 'descripcion');
        $datos['idioma'] = $this->leerTexto($entrada, 'idioma');
        if (mb_strlen($datos['titulo']) < 5 || mb_strlen($datos['titulo']) > 150
            || mb_strlen($datos['descripcion']) > 255) {
            throw new InvalidArgumentException('enc_error_titulo');
        }
        if (!in_array($datos['idioma'], ['Espanol', 'Ingles'], true)) {
            throw new InvalidArgumentException('err_idioma');
        }
        $categoria = $this->leerTexto($entrada, 'idCategoria');
        $datos['idCategoria'] = null;
        if ($categoria !== '') {
            $categorias = [];
            foreach ($this->encuestas->listarCategorias() as $fila) {
                $categorias[] = (int)$fila['idCategoria'];
            }
            if ((!ctype_digit($categoria) || (int)$categoria < 1) || !in_array((int)$categoria, $categorias)) {
                throw new InvalidArgumentException('enc_error_categoria');
            }
            $datos['idCategoria'] = (int)$categoria;
        }
        return $datos;
    }

    private function validarPreguntas($entrada)
    {
        if (!is_array($entrada) || count($entrada) < 1 || count($entrada) > 30) {
            throw new InvalidArgumentException('enc_error_preguntas');
        }
        $preguntas = [];
        foreach ($entrada as $fila) {
            if (!is_array($fila)) {
                throw new InvalidArgumentException('enc_error_formato');
            }
            $texto = $this->leerTexto($fila, 'texto');
            $tipo = $this->leerTexto($fila, 'tipo');
            if ($texto === '' || mb_strlen($texto) > 255
                || !in_array($tipo, ['Binaria', 'Multiple', 'Unica', 'Estrellas', 'Libre'], true)) {
                throw new InvalidArgumentException('enc_error_preguntas');
            }
            $obligatoria = $this->leerTexto($fila, 'obligatoria');
            if (!in_array($obligatoria, ['', '1'], true)) {
                throw new InvalidArgumentException('enc_error_formato');
            }
            $opciones = [];
            if ($tipo === 'Multiple' || $tipo === 'Unica') {
                $opciones = $this->validarOpciones($this->leerTexto($fila, 'opciones'));
            }
            $esObligatoria = 0;
            if ($obligatoria === '1') {
                $esObligatoria = 1;
            }
            $preguntas[] = [
                'texto' => $texto,
                'tipo' => $tipo,
                'obligatoria' => $esObligatoria,
                'opciones' => $opciones
            ];
        }
        return $preguntas;
    }

    private function validarOpciones($texto)
    {
        $texto = str_replace(["\r\n", "\r"], "\n", $texto);
        $opciones = [];
        foreach (explode("\n", $texto) as $linea) {
            $linea = trim($linea);
            if ($linea === '') {
                continue;
            }
            if (mb_strlen($linea) > 100 || in_array($linea, $opciones, true)) {
                throw new InvalidArgumentException('enc_error_opciones');
            }
            $opciones[] = $linea;
        }
        if (count($opciones) < 2 || count($opciones) > 20) {
            throw new InvalidArgumentException('enc_error_opciones');
        }
        return $opciones;
    }

    public function guardarEncuesta($idEncuesta, $entrada, $idAdministrativo)
    {
        $datos = $this->validarDatos($entrada);
        $this->conexion->begin_transaction();
        try {
            if ($idEncuesta > 0) {
                $encuesta = $this->encuestas->buscarPorId($idEncuesta, true);
                if (!$encuesta) {
                    throw new InvalidArgumentException('enc_error_inexistente');
                }
                $bloqueada = $this->encuestas->tieneRespuestas($idEncuesta);
                if ($bloqueada && array_key_exists('preguntas', $entrada)) {
                    throw new InvalidArgumentException('enc_error_edicion');
                }
                $this->encuestas->actualizar($encuesta, $datos);
                $tipoGestion = 'Modificacion';
            } else {
                $bloqueada = false;
                $idEncuesta = $this->encuestas->crear($datos);
                $tipoGestion = 'Creacion';
            }
            if (!$bloqueada) {
                $preguntas = $this->validarPreguntas($entrada['preguntas'] ?? null);
                $this->encuestas->reemplazarPreguntas($idEncuesta, $preguntas);
            }
            $this->encuestas->registrarGestion($idEncuesta, $idAdministrativo, $tipoGestion);
            $this->conexion->commit();
            return $idEncuesta;
        } catch (Exception $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    public function cambiarEstado($idEncuesta, $estado, $idAdministrativo)
    {
        if (!in_array($estado, ['Publicado', 'Archivado'], true)) {
            throw new InvalidArgumentException('err_estado');
        }
        $this->conexion->begin_transaction();
        try {
            $encuesta = $this->encuestas->buscarPorId($idEncuesta);
            if (!$encuesta) {
                throw new InvalidArgumentException('enc_error_inexistente');
            }
            if ($estado === 'Publicado' && !$this->encuestas->obtenerPreguntas($idEncuesta)) {
                throw new InvalidArgumentException('enc_error_preguntas');
            }
            $this->encuestas->cambiarEstado($encuesta['idRecursoBase'], $estado);
            $tipoGestion = 'Archivado';
            if ($estado === 'Publicado') {
                $tipoGestion = 'Publicacion';
            }
            $this->encuestas->registrarGestion($idEncuesta, $idAdministrativo, $tipoGestion);
            $this->conexion->commit();
        } catch (Exception $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    private function validarRespuestas($preguntas, $entrada)
    {
        if (!is_array($entrada)) {
            throw new InvalidArgumentException('enc_error_respuestas');
        }
        $idsPreguntas = [];
        foreach ($preguntas as $pregunta) {
            $idsPreguntas[] = (int)$pregunta['idPregunta'];
        }
        foreach ($entrada as $idPregunta => $valor) {
            if (!ctype_digit((string)$idPregunta)) {
                throw new InvalidArgumentException('enc_error_respuestas');
            }
            if (!in_array((int)$idPregunta, $idsPreguntas, true)) {
                throw new InvalidArgumentException('enc_error_respuestas');
            }
        }
        $respuestas = [];
        foreach ($preguntas as $pregunta) {
            $valor = $entrada[$pregunta['idPregunta']] ?? '';
            if ($pregunta['tipoRespuesta'] === 'Multiple') {
                if ($valor === '') {
                    $valores = [];
                } elseif (is_array($valor) && count($valor) <= count($pregunta['opciones'])) {
                    $valores = $valor;
                } else {
                    throw new InvalidArgumentException('enc_error_respuestas');
                }
            } else {
                if (!is_string($valor)) {
                    throw new InvalidArgumentException('enc_error_respuestas');
                }
                $valor = trim($valor);
                if ($valor === '') {
                    $valores = [];
                } else {
                    $valores = [$valor];
                }
            }
            if ($pregunta['obligatoria'] && !$valores) {
                throw new InvalidArgumentException('enc_error_obligatorias');
            }
            $elegidas = [];
            foreach ($valores as $valor) {
                $this->validarValor($pregunta, $valor);
                if (in_array($valor, $elegidas, true)) {
                    throw new InvalidArgumentException('enc_error_respuestas');
                }
                $elegidas[] = $valor;
                $respuestas[] = ['idPregunta' => $pregunta['idPregunta'], 'valor' => $valor];
            }
        }
        return $respuestas;
    }

    private function validarValor($pregunta, $valor)
    {
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8')) {
            throw new InvalidArgumentException('enc_error_respuestas');
        }
        $tipo = $pregunta['tipoRespuesta'];
        if ($tipo === 'Libre') {
            $valido = mb_strlen($valor) <= 4000;
        } elseif ($tipo === 'Binaria') {
            $valido = in_array($valor, ['SI', 'NO'], true);
        } elseif ($tipo === 'Estrellas') {
            $valido = in_array($valor, ['1', '2', '3', '4', '5'], true);
        } else {
            $opciones = [];
            foreach ($pregunta['opciones'] as $opcion) {
                $opciones[] = (string)$opcion['idOpcion'];
            }
            $valido = in_array($valor, $opciones, true);
        }
        if (!$valido) {
            throw new InvalidArgumentException('enc_error_respuestas');
        }
    }

    public function guardarRespuestas($idEncuesta, $idPaciente, $entrada)
    {
        $this->conexion->begin_transaction();
        try {
            $encuesta = $this->encuestas->buscarPorId($idEncuesta, true);
            $this->comprobarDisponible($encuesta, $idPaciente);
            $paciente = $this->pacientes->buscarPorId($idPaciente);
            if (!$paciente || $paciente['estadoUsuario'] !== 'Activo') {
                throw new InvalidArgumentException('enc_error_sesion');
            }
            $preguntas = $this->encuestas->obtenerPreguntas($idEncuesta);
            if (!$preguntas) {
                throw new InvalidArgumentException('enc_error_disponible');
            }
            $respuestas = $this->validarRespuestas($preguntas, $entrada);
            $this->encuestas->registrarParticipacion($idEncuesta, $idPaciente);
            $idEnvio = $this->encuestas->crearEnvio($idEncuesta);
            foreach ($respuestas as $respuesta) {
                $this->encuestas->guardarRespuesta($idEnvio, $respuesta['idPregunta'], $respuesta['valor']);
            }
            $this->conexion->commit();
        } catch (Exception $error) {
            $this->conexion->rollback();
            throw $error;
        }
    }

    public function obtenerEstadisticas($idEncuesta)
    {
        $encuesta = $this->obtenerEncuesta($idEncuesta);
        $encuesta['totalFormularios'] = $this->encuestas->contarEnvios($idEncuesta);
        foreach ($encuesta['preguntas'] as $indice => $pregunta) {
            $filas = $this->encuestas->obtenerRespuestasEstadisticas($pregunta['idPregunta']);
            $encuesta['preguntas'][$indice]['estadisticas'] = $this->resumirPregunta($pregunta, $filas);
        }
        return $encuesta;
    }

    private function resumirPregunta($pregunta, $filas)
    {
        $formularios = [];
        $selecciones = [];
        $cantidades = [];
        $textos = [];
        foreach ($filas as $fila) {
            $valor = (string)$fila['valorRespuesta'];
            if (!in_array($fila['idEnvio'], $formularios, true)) {
                $formularios[] = $fila['idEnvio'];
            }
            $seleccion = $fila['idEnvio'] . '|' . $valor;
            if (!in_array($seleccion, $selecciones, true)) {
                $selecciones[] = $seleccion;
                $cantidades[$valor] = ($cantidades[$valor] ?? 0) + 1;
            }
            if ($pregunta['tipoRespuesta'] === 'Libre') {
                $textos[] = $valor;
            }
        }
        $total = count($formularios);
        $etiquetas = $this->obtenerEtiquetas($pregunta);
        $opciones = $this->calcularPorcentajes($etiquetas, $cantidades, $total);
        return ['total' => $total, 'opciones' => $opciones, 'textos' => $textos];
    }

    private function obtenerEtiquetas($pregunta)
    {
        $etiquetas = [];
        if ($pregunta['tipoRespuesta'] === 'Binaria') {
            $etiquetas = ['SI' => 'SI', 'NO' => 'NO'];
        } elseif ($pregunta['tipoRespuesta'] === 'Estrellas') {
            $etiquetas = ['1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
        } elseif ($pregunta['tipoRespuesta'] !== 'Libre') {
            foreach ($pregunta['opciones'] as $opcion) {
                $etiquetas[$opcion['idOpcion']] = $opcion['textoOpcion'];
            }
        }
        return $etiquetas;
    }

    private function calcularPorcentajes($etiquetas, $cantidades, $total)
    {
        $opciones = [];
        foreach ($etiquetas as $valor => $texto) {
            $cantidad = $cantidades[$valor] ?? 0;
            $porcentaje = 0;
            if ($total > 0) {
                $porcentaje = round($cantidad * 100 / $total, 2);
            }
            $opciones[] = ['texto' => $texto, 'cantidad' => $cantidad, 'porcentaje' => $porcentaje];
        }
        return $opciones;
    }
}
