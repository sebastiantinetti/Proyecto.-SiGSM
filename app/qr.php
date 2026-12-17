<?php
// Generacion del codigo QR del documento.
// La imagen del QR se pide a un servicio online gratuito (api.qrserver.com):
// devuelve la imagen del codigo de la URL que se le envie.

// Devuelve la URL de la imagen QR que codifica $texto.
function qr_url($texto) {
    return 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($texto);
}
