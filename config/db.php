<?php
// Conexion a la base de datos (XAMPP: root sin clave)
$conexion = new mysqli('127.0.0.1', 'root', '', 'hospital');

if ($conexion->connect_error) {
    die('Error de conexion: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
