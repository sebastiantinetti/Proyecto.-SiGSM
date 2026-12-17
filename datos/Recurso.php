<?php
// Clase de acceso a datos de recursos (documentos y encuestas).
class Recurso {

    // Listado de documentos con su especializacion, categoria e idioma.
    public static function listarDocumentos($conexion) {
        $sql = 'SELECT r.idRecursoBase, r.titulo, r.descripcion, r.estadoRecurso,
                       r.idioma, r.enlaceAcceso, r.fechaCreacion,
                       e.nombreEspecializacion, c.nombreCategoria,
                       d.formatoDocumento, d.versionDocumento
                FROM recursobase r
                JOIN especializacion e ON e.idEspecializacion = r.idEspecializacion
                JOIN categoria c ON c.idCategoria = e.idCategoria
                JOIN documentoinformativo d ON d.idRecursoBase = r.idRecursoBase
                ORDER BY r.fechaCreacion DESC';
        $resultado = $conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Busca un recurso por id. Devuelve null si no existe.
    public static function buscarPorId($conexion, $id) {
        $stmt = $conexion->prepare('SELECT * FROM recursobase WHERE idRecursoBase = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $fila ?: null;
    }

    // Crea un recurso nuevo y devuelve su id.
    public static function crear($conexion, $titulo, $descripcion, $idioma,
                                 $idEspecializacion, $enlaceAcceso) {
        $sql = 'INSERT INTO recursobase
                (titulo, descripcion, estadoRecurso, enlaceAcceso, idioma, idEspecializacion)
                VALUES (?, ?, "Borrador", ?, ?, ?)';
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('ssssi', $titulo, $descripcion, $enlaceAcceso, $idioma, $idEspecializacion);
        $stmt->execute();
        $id = $conexion->insert_id;
        $stmt->close();
        return $id;
    }

    // Actualiza los datos editables de un recurso.
    public static function actualizar($conexion, $id, $titulo, $descripcion, $idioma,
                                      $idEspecializacion, $estadoRecurso) {
        $sql = 'UPDATE recursobase
                SET titulo = ?, descripcion = ?, idioma = ?, idEspecializacion = ?, estadoRecurso = ?
                WHERE idRecursoBase = ?';
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('sssisi', $titulo, $descripcion, $idioma, $idEspecializacion, $estadoRecurso, $id);
        return $stmt->execute();
    }

    // Baja logica: archiva el recurso (no lo borra).
    public static function archivar($conexion, $id) {
        $stmt = $conexion->prepare('UPDATE recursobase SET estadoRecurso = "Archivado" WHERE idRecursoBase = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
