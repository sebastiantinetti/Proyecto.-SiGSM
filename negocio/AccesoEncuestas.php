<?php

require_once __DIR__ . '/../datos/PacienteEncuestaRepositorio.php';

class AccesoEncuestas
{
    private $pacientes;
    private $configuracion;

    public function __construct($conexion, $configuracion)
    {
        $this->pacientes = new PacienteEncuestaRepositorio($conexion);
        $this->configuracion = $configuracion;
    }

    public function identificar($cedula)
    {
        if (!is_string($cedula) || strlen($cedula) > 20) {
            throw new InvalidArgumentException('enc_error_codigo');
        }
        $cedula = str_replace(['.', '-', ' '], '', trim($cedula));
        if (!preg_match('/^[0-9]{7,8}$/', $cedula)) {
            throw new InvalidArgumentException('enc_error_codigo');
        }
        $paciente = $this->pacientes->buscarPorCedula($cedula);
        if (!$paciente) {
            throw new InvalidArgumentException('enc_error_paciente');
        }
        if ($paciente['estadoUsuario'] !== 'Activo') {
            throw new InvalidArgumentException('enc_error_bloqueado');
        }
        return (int)$paciente['idPaciente'];
    }

    public function accederPrueba()
    {
        if (!$this->configuracion['acceso_prueba']) {
            throw new InvalidArgumentException('enc_error_prueba');
        }
        return $this->identificar($this->configuracion['cedula_prueba']);
    }

    public function comprobarPaciente($idPaciente)
    {
        $paciente = $this->pacientes->buscarPorId($idPaciente);
        if (!$paciente || $paciente['estadoUsuario'] !== 'Activo') {
            throw new InvalidArgumentException('enc_error_sesion');
        }
    }
}
