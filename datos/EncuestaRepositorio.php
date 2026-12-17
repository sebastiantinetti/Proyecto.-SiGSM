<?php

class EncuestaRepositorio
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function listarCategorias()
    {
        return $this->conexion->query(
            'SELECT idCategoria, nombreCategoria FROM categoria ORDER BY nombreCategoria'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function listarAdministracion()
    {
        $sql = 'SELECT e.idEncuesta, r.titulo, r.estadoRecurso, r.idioma,
                       c.nombreCategoria, e.fechaInicio, e.fechaFin
                FROM encuesta e JOIN recursobase r ON r.idRecursoBase = e.idRecursoBase
                LEFT JOIN categoria c ON c.idCategoria = e.idCategoria
                ORDER BY r.fechaCreacion DESC, e.idEncuesta DESC';
        return $this->conexion->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function listarDisponibles($idPaciente, $categoria)
    {
        $sql = 'SELECT e.idEncuesta, e.fechaFin, r.titulo, r.descripcion, r.idioma,
                       c.nombreCategoria,
                       (SELECT COUNT(*) FROM pregunta p WHERE p.idEncuesta = e.idEncuesta) AS cantidadPreguntas
                FROM encuesta e JOIN recursobase r ON r.idRecursoBase = e.idRecursoBase
                LEFT JOIN categoria c ON c.idCategoria = e.idCategoria
                LEFT JOIN participacion pa ON pa.idEncuesta = e.idEncuesta AND pa.idPaciente = ?
                WHERE r.estadoRecurso = "Publicado"
                  AND (e.fechaInicio IS NULL OR e.fechaInicio <= CURRENT_TIMESTAMP)
                  AND (e.fechaFin IS NULL OR e.fechaFin >= CURRENT_TIMESTAMP)
                  AND pa.idEncuesta IS NULL';
        if ($categoria === 'otras') {
            $sql .= ' AND e.idCategoria IS NULL';
        } elseif ($categoria !== 'todas') {
            $sql .= ' AND e.idCategoria = ?';
        }
        $sql .= ' ORDER BY r.titulo, e.idEncuesta';
        $consulta = $this->conexion->prepare($sql);
        if ($categoria !== 'todas' && $categoria !== 'otras') {
            $consulta->bind_param('ii', $idPaciente, $categoria);
        } else {
            $consulta->bind_param('i', $idPaciente);
        }
        $consulta->execute();
        $filas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        $consulta->close();
        return $filas;
    }

    public function buscarPorId($idEncuesta, $bloquear = false)
    {
        $sql = 'SELECT e.*, r.titulo, r.descripcion, r.idioma, r.estadoRecurso,
                       (e.fechaInicio IS NULL OR e.fechaInicio <= CURRENT_TIMESTAMP)
                       AND (e.fechaFin IS NULL OR e.fechaFin >= CURRENT_TIMESTAMP) AS vigente
                FROM encuesta e JOIN recursobase r ON r.idRecursoBase = e.idRecursoBase
                WHERE e.idEncuesta = ?';
        if ($bloquear) {
            $sql .= ' FOR UPDATE';
        }
        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param('i', $idEncuesta);
        $consulta->execute();
        $fila = $consulta->get_result()->fetch_assoc();
        $consulta->close();
        return $fila;
    }

    public function obtenerPreguntas($idEncuesta)
    {
        $consulta = $this->conexion->prepare(
            'SELECT * FROM pregunta WHERE idEncuesta = ? ORDER BY ordenPregunta, idPregunta'
        );
        $consulta->bind_param('i', $idEncuesta);
        $consulta->execute();
        $preguntas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        $consulta->close();
        foreach ($preguntas as $indice => $pregunta) {
            $preguntas[$indice]['opciones'] = $this->obtenerOpciones($pregunta['idPregunta']);
        }
        return $preguntas;
    }

    public function obtenerOpciones($idPregunta)
    {
        $consulta = $this->conexion->prepare(
            'SELECT * FROM opcion WHERE idPregunta = ? ORDER BY ordenOpcion, idOpcion'
        );
        $consulta->bind_param('i', $idPregunta);
        $consulta->execute();
        $opciones = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        $consulta->close();
        return $opciones;
    }

    public function yaRespondio($idEncuesta, $idPaciente)
    {
        $consulta = $this->conexion->prepare(
            'SELECT 1 FROM participacion WHERE idEncuesta = ? AND idPaciente = ?'
        );
        $consulta->bind_param('ii', $idEncuesta, $idPaciente);
        $consulta->execute();
        $existe = $consulta->get_result()->num_rows > 0;
        $consulta->close();
        return $existe;
    }

    public function tieneRespuestas($idEncuesta)
    {
        if ($this->contarEnvios($idEncuesta) > 0) {
            return true;
        }
        $consulta = $this->conexion->prepare(
            'SELECT r.idRespuesta FROM respuesta r
             JOIN pregunta p ON p.idPregunta = r.idPregunta
             WHERE p.idEncuesta = ? LIMIT 1'
        );
        $consulta->bind_param('i', $idEncuesta);
        $consulta->execute();
        $tiene = $consulta->get_result()->num_rows > 0;
        $consulta->close();
        return $tiene;
    }

    public function crear($datos)
    {
        $enlace = 'encuesta.php?nuevo=' . bin2hex(random_bytes(16));
        $consulta = $this->conexion->prepare(
            'INSERT INTO recursobase (titulo, descripcion, idioma, enlaceAcceso, idEspecializacion)
             VALUES (?, ?, ?, ?, NULL)'
        );
        $consulta->bind_param('ssss', $datos['titulo'], $datos['descripcion'], $datos['idioma'], $enlace);
        $consulta->execute();
        $idRecurso = $this->conexion->insert_id;
        $consulta->close();
        $consulta = $this->conexion->prepare(
            'INSERT INTO encuesta (idCategoria, esAnonima, idRecursoBase)
             VALUES (?, 1, ?)'
        );
        $consulta->bind_param('ii', $datos['idCategoria'], $idRecurso);
        $consulta->execute();
        $idEncuesta = $this->conexion->insert_id;
        $consulta->close();
        $enlace = 'encuesta.php?id=' . $idEncuesta;
        $consulta = $this->conexion->prepare('UPDATE recursobase SET enlaceAcceso = ? WHERE idRecursoBase = ?');
        $consulta->bind_param('si', $enlace, $idRecurso);
        $consulta->execute();
        $consulta->close();
        return $idEncuesta;
    }

    public function actualizar($encuesta, $datos)
    {
        $consulta = $this->conexion->prepare(
            'UPDATE recursobase SET titulo = ?, descripcion = ?, idioma = ? WHERE idRecursoBase = ?'
        );
        $consulta->bind_param('sssi', $datos['titulo'], $datos['descripcion'], $datos['idioma'], $encuesta['idRecursoBase']);
        $consulta->execute();
        $consulta->close();
        $consulta = $this->conexion->prepare(
            'UPDATE encuesta SET idCategoria = ?, esAnonima = 1 WHERE idEncuesta = ?'
        );
        $consulta->bind_param('ii', $datos['idCategoria'], $encuesta['idEncuesta']);
        $consulta->execute();
        $consulta->close();
    }

    public function reemplazarPreguntas($idEncuesta, $preguntas)
    {
        $consulta = $this->conexion->prepare('DELETE FROM pregunta WHERE idEncuesta = ?');
        $consulta->bind_param('i', $idEncuesta);
        $consulta->execute();
        $consulta->close();
        foreach ($preguntas as $indice => $pregunta) {
            $orden = $indice + 1;
            $consulta = $this->conexion->prepare(
                'INSERT INTO pregunta (textoPregunta, tipoRespuesta, ordenPregunta, obligatoria, idEncuesta)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $consulta->bind_param('ssiii', $pregunta['texto'], $pregunta['tipo'], $orden, $pregunta['obligatoria'], $idEncuesta);
            $consulta->execute();
            $idPregunta = $this->conexion->insert_id;
            $consulta->close();
            $this->guardarOpciones($idPregunta, $pregunta['opciones']);
        }
    }

    private function guardarOpciones($idPregunta, $opciones)
    {
        foreach ($opciones as $indice => $texto) {
            $orden = $indice + 1;
            $consulta = $this->conexion->prepare(
                'INSERT INTO opcion (textoOpcion, ordenOpcion, idPregunta) VALUES (?, ?, ?)'
            );
            $consulta->bind_param('sii', $texto, $orden, $idPregunta);
            $consulta->execute();
            $consulta->close();
        }
    }

    public function cambiarEstado($idRecurso, $estado)
    {
        $consulta = $this->conexion->prepare(
            'UPDATE recursobase SET estadoRecurso = ? WHERE idRecursoBase = ?'
        );
        $consulta->bind_param('si', $estado, $idRecurso);
        $consulta->execute();
        $consulta->close();
        if ($estado === 'Publicado') {
            $consulta = $this->conexion->prepare(
                'UPDATE recursobase SET fechaPublicacion = CURRENT_TIMESTAMP
                 WHERE idRecursoBase = ? AND fechaPublicacion IS NULL'
            );
            $consulta->bind_param('i', $idRecurso);
            $consulta->execute();
            $consulta->close();
        }
    }

    public function registrarGestion($idEncuesta, $idAdministrativo, $tipo)
    {
        $consulta = $this->conexion->prepare(
            'INSERT INTO gestiona (idAdministrativo, idRecursoBase, tipoGestion)
             SELECT ?, idRecursoBase, ? FROM encuesta WHERE idEncuesta = ?'
        );
        $consulta->bind_param('isi', $idAdministrativo, $tipo, $idEncuesta);
        $consulta->execute();
        $consulta->close();
    }

    public function registrarParticipacion($idEncuesta, $idPaciente)
    {
        $consulta = $this->conexion->prepare('INSERT INTO participacion (idPaciente, idEncuesta) VALUES (?, ?)');
        $consulta->bind_param('ii', $idPaciente, $idEncuesta);
        $consulta->execute();
        $consulta->close();
    }

    public function crearEnvio($idEncuesta)
    {
        $idEnvio = bin2hex(random_bytes(16));
        $consulta = $this->conexion->prepare('INSERT INTO envioanonimo (idEnvio, idEncuesta) VALUES (?, ?)');
        $consulta->bind_param('si', $idEnvio, $idEncuesta);
        $consulta->execute();
        $consulta->close();
        return $idEnvio;
    }

    public function guardarRespuesta($idEnvio, $idPregunta, $valor)
    {
        $consulta = $this->conexion->prepare(
            'INSERT INTO respuesta (idEnvio, idPregunta, valorRespuesta) VALUES (?, ?, ?)'
        );
        $consulta->bind_param('sis', $idEnvio, $idPregunta, $valor);
        $consulta->execute();
        $consulta->close();
    }

    public function contarEnvios($idEncuesta)
    {
        $consulta = $this->conexion->prepare('SELECT COUNT(*) AS cantidad FROM envioanonimo WHERE idEncuesta = ?');
        $consulta->bind_param('i', $idEncuesta);
        $consulta->execute();
        $fila = $consulta->get_result()->fetch_assoc();
        $consulta->close();
        return (int)$fila['cantidad'];
    }

    public function obtenerRespuestasEstadisticas($idPregunta)
    {
        $consulta = $this->conexion->prepare(
            'SELECT idEnvio, valorRespuesta FROM respuesta WHERE idPregunta = ? AND idEnvio IS NOT NULL
             ORDER BY valorRespuesta, idRespuesta'
        );
        $consulta->bind_param('i', $idPregunta);
        $consulta->execute();
        $filas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
        $consulta->close();
        return $filas;
    }
}
