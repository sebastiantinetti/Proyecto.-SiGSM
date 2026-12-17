<?php
// Carga del idioma actual (GET ?lang= se guarda en cookie por 30 dias).
require_once __DIR__ . '/helpers.php';

$idiomasDisponibles = ['es', 'en'];

$idioma = 'es';
if (isset($_GET['lang']) && in_array($_GET['lang'], $idiomasDisponibles, true)) {
    $idioma = $_GET['lang'];
    setcookie('idioma', $idioma, time() + 30 * 86400, '/');
    $_COOKIE['idioma'] = $idioma; // disponible en esta misma respuesta
} elseif (isset($_COOKIE['idioma']) && in_array($_COOKIE['idioma'], $idiomasDisponibles, true)) {
    $idioma = $_COOKIE['idioma'];
}

$TEXTOS = require __DIR__ . '/../lang/' . $idioma . '.php';

// Devuelve el texto del idioma actual (sin escapar: los textos son propios).
function t($clave) {
    global $TEXTOS;
    return $TEXTOS[$clave] ?? $clave;
}

// Texto escapado, para los datos que vienen de la DB o del usuario.
function tH($clave) {
    return h(t($clave));
}

// Link para cambiar de idioma manteniendo la pagina y filtros actuales.
function linkIdioma($idiomaActual) {
    $nuevo = $idiomaActual === 'es' ? 'en' : 'es';
    $params = $_GET;
    $params['lang'] = $nuevo;
    $url = basename($_SERVER['SCRIPT_NAME']) . '?' . http_build_query($params);
    return $url;
}

$idiomaActual = $idioma;
