<?php
// Guardian de sesiones para rutas protegidas.
// Incluir al inicio de toda pagina que requiera login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['idAdministrativo'])) {
    header('Location: login.php');
    exit;
}
