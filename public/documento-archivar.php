<?php
// Baja logica de un documento: archivar (panel de administracion).
require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../datos/Recurso.php';
require_once __DIR__ . '/../datos/Gestiona.php';

// La baja solo se acepta por POST (viene del formulario con confirmacion).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: documentos-admin.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$recurso = Recurso::buscarPorId($conexion, $id);

if ($recurso && $recurso['estadoRecurso'] !== 'Archivado') {
    Recurso::archivar($conexion, $id);
    Gestiona::registrar($conexion, $_SESSION['idAdministrativo'], $id, 'Archivado', 'Baja logica desde el panel.');
}

header('Location: documentos-admin.php?ok=archivado');
exit;
