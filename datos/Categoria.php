<?php
// Clase de acceso a datos de categorias.
class Categoria {

    public static function listar($conexion) {
        $sql = 'SELECT c.*, COUNT(e.idEspecializacion) AS totalEspecializaciones
                FROM categoria c
                LEFT JOIN especializacion e ON e.idCategoria = c.idCategoria
                GROUP BY c.idCategoria
                ORDER BY c.nombreCategoria';
        return $conexion->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public static function buscarPorId($conexion, $id) {
        $stmt = $conexion->prepare('SELECT * FROM categoria WHERE idCategoria = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $fila ?: null;
    }

    public static function crear($conexion, $nombre) {
        $stmt = $conexion->prepare('INSERT INTO categoria (nombreCategoria) VALUES (?)');
        $stmt->bind_param('s', $nombre);
        return $stmt->execute();
    }

    public static function actualizar($conexion, $id, $nombre, $estado) {
        $stmt = $conexion->prepare('UPDATE categoria SET nombreCategoria = ?, estadoCategoria = ? WHERE idCategoria = ?');
        $stmt->bind_param('ssi', $nombre, $estado, $id);
        return $stmt->execute();
    }
}
