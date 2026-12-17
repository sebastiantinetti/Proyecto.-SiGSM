<?php
// Cerrar sesion y volver al login.
session_start();

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
