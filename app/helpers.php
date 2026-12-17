<?php
// Escapar texto antes de imprimirlo en HTML.
function h($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Mostrar el idioma como lo ve el usuario.
function idiomaLabel($valor) {
    return $valor === 'Ingles' ? 'Inglés' : 'Español';
}

// Mostrar el estado del recurso como lo ve el usuario.
function estadoLabel($valor) {
    $mapa = [
        'Borrador' => 'Borrador',
        'Publicado' => 'Publicado',
        'Archivado' => 'Archivado',
    ];
    return $mapa[$valor] ?? $valor;
}
