<?php

class PacienteEncuestaRepositorio
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function buscarPorCedula($cedula)
    {
        $sql = 'SELECT p.idPaciente, u.estadoUsuario
                FROM paciente p JOIN usuario u ON u.idUsuario = p.idUsuario
                WHERE u.cedulaIdentidad = ?';
        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param('s', $cedula);
        $consulta->execute();
        $paciente = $consulta->get_result()->fetch_assoc();
        $consulta->close();
        return $paciente;
    }

    public function buscarPorId($idPaciente)
    {
        $sql = 'SELECT p.idPaciente, u.estadoUsuario
                FROM paciente p JOIN usuario u ON u.idUsuario = p.idUsuario
                WHERE p.idPaciente = ?';
        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param('i', $idPaciente);
        $consulta->execute();
        $paciente = $consulta->get_result()->fetch_assoc();
        $consulta->close();
        return $paciente;
    }
}
