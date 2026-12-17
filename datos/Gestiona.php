<?php
// Clase de acceso a datos del historial de gestiones.
class Gestiona {

    // Registra una accion de un administrativo sobre un recurso.
    public static function registrar($conexion, $idAdministrativo, $idRecursoBase,
                                     $tipoGestion, $observacion) {
        $sql = 'INSERT INTO gestiona (idAdministrativo, idRecursoBase, tipoGestion, observacionGestion)
                VALUES (?, ?, ?, ?)';
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('iiss', $idAdministrativo, $idRecursoBase, $tipoGestion, $observacion);
        return $stmt->execute();
    }

    // Historial de un recurso, mas reciente primero.
    public static function historial($conexion, $idRecursoBase) {
        $sql = 'SELECT g.tipoGestion, g.observacionGestion, g.fechaGestion,
                       a.correoElectronico
                FROM gestiona g
                JOIN administrativo a ON a.idAdministrativo = g.idAdministrativo
                WHERE g.idRecursoBase = ?
                ORDER BY g.fechaGestion DESC';
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('i', $idRecursoBase);
        $stmt->execute();
        $filas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $filas;
    }
}
