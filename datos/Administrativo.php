<?php
// Clase de acceso a datos de administrativos.
class Administrativo {

    // Busca por correo y devuelve la fila o null.
    public static function buscarPorCorreo($conexion, $correo) {
        $sql = 'SELECT a.idAdministrativo, a.correoElectronico, a.contrasenaHash,
                       a.cargo, u.estadoUsuario
                FROM administrativo a
                JOIN usuario u ON u.idUsuario = a.idUsuario
                WHERE a.correoElectronico = ?';
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $fila ?: null;
    }
}
