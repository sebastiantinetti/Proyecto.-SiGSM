<?php

require_once __DIR__ . '/encuestas.php';
require_once __DIR__ . '/../negocio/AccesoEncuestas.php';

if (empty($_SESSION['pacienteEncuestas'])) {
    header('Location: encuestas.php');
    exit;
}

try {
    require_once __DIR__ . '/../config/db.php';
    $accesoEncuestas = new AccesoEncuestas($conexion, $configuracionEncuestas);
    $accesoEncuestas->comprobarPaciente((int)$_SESSION['pacienteEncuestas']);
} catch (InvalidArgumentException $errorSesionEncuestas) {
    cerrarAccesoEncuestas();
    $_SESSION['errorAccesoEncuestas'] = $errorSesionEncuestas->getMessage();
    header('Location: encuestas.php');
    exit;
} catch (Exception $errorSesionEncuestas) {
    http_response_code(503);
    exit(tH('enc_error_bd'));
}

$idPacienteEncuestas = (int)$_SESSION['pacienteEncuestas'];
$_SESSION['actividadEncuestas'] = time();
