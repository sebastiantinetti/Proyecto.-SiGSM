<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/idioma.php';
$TEXTOS = array_merge($TEXTOS, require __DIR__ . '/../lang/encuestas-' . $idiomaActual . '.php');
$configuracionEncuestas = require __DIR__ . '/../config/encuestas.php';

header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');

function textoEncuesta($entrada, $clave, $predeterminado = '')
{
    return isset($entrada[$clave]) && is_string($entrada[$clave]) ? $entrada[$clave] : $predeterminado;
}

function cerrarAccesoEncuestas()
{
    unset($_SESSION['pacienteEncuestas'], $_SESSION['pacienteEncuestasPrueba'],
          $_SESSION['actividadEncuestas'], $_SESSION['encuestaEnviada']);
    session_regenerate_id(true);
}

$sesionPruebaDeshabilitada = !empty($_SESSION['pacienteEncuestasPrueba']) && !$configuracionEncuestas['acceso_prueba'];
$sesionPacienteVencida = !empty($_SESSION['pacienteEncuestas'])
    && time() - ($_SESSION['actividadEncuestas'] ?? 0) > 1800;
if ($sesionPruebaDeshabilitada || $sesionPacienteVencida) {
    cerrarAccesoEncuestas();
}

function iniciarAccesoEncuestas($idPaciente, $esPrueba)
{
    session_regenerate_id(true);
    $_SESSION['pacienteEncuestas'] = $idPaciente;
    $_SESSION['pacienteEncuestasPrueba'] = $esPrueba;
    $_SESSION['actividadEncuestas'] = time();
    unset($_SESSION['intentosEncuestas'], $_SESSION['encuestaEnviada']);
}
