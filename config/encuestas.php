<?php

$configEncuestas = [
    'entorno' => 'produccion',
    'acceso_prueba' => false,
    'cedula_prueba' => '',
];

$archivoLocalEncuestas = __DIR__ . '/encuestas.local.php';
if (is_file($archivoLocalEncuestas)) {
    $configLocalEncuestas = require $archivoLocalEncuestas;
    if (is_array($configLocalEncuestas)) {
        $configEncuestas = array_merge($configEncuestas, $configLocalEncuestas);
    }
}

$entornoServidorEncuestas = getenv('SIGSM_ENTORNO');
if ($entornoServidorEncuestas !== false) {
    $configEncuestas['entorno'] = $entornoServidorEncuestas;
}

$configEncuestas['acceso_prueba'] =
    $configEncuestas['entorno'] === 'desarrollo'
    && $configEncuestas['acceso_prueba'] === true
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

return $configEncuestas;
