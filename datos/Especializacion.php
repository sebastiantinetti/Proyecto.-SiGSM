<?php
// Clase de acceso a datos de especializaciones.
class Especializacion {

    public static function listar($conexion) {
        $sql = 'SELECT e.*, c.nombreCategoria, COUNT(r.idRecursoBase) AS totalRecursos
                FROM especializacion e
                JOIN categoria c ON c.idCategoria = e.idCategoria
                LEFT JOIN recursobase r ON r.idEspecializacion = e.idEspecializacion
                GROUP BY e.idEspecializacion
                ORDER BY c.nombreCategoria, e.nombreEspecializacion';
        return $conexion->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public static function buscarPorId($conexion, $id) {
        $stmt = $conexion->prepare('SELECT * FROM especializacion WHERE idEspecializacion = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $fila ?: null;
    }

    public static function crear($conexion, $nombre, $idCategoria) {
        $stmt = $conexion->prepare('INSERT INTO especializacion (nombreEspecializacion, idCategoria) VALUES (?, ?)');
        $stmt->bind_param('si', $nombre, $idCategoria);
        return $stmt->execute();
    }

    public static function actualizar($conexion, $id, $nombre, $estado, $idCategoria) {
        $stmt = $conexion->prepare('UPDATE especializacion SET nombreEspecializacion = ?, estadoEspecializacion = ?, idCategoria = ? WHERE idEspecializacion = ?');
        $stmt->bind_param('ssii', $nombre, $estado, $idCategoria, $id);
        return $stmt->execute();
    }
}
