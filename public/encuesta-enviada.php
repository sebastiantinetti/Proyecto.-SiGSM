<?php

require_once __DIR__ . '/../app/paciente-encuestas.php';
if (empty($_SESSION['encuestaEnviada'])) {
    header('Location: encuestas.php');
    exit;
}
unset($_SESSION['encuestaEnviada']);
$tituloPagina = t('enc_gracias');
require __DIR__ . '/partes/encuestas-cabecera.php';
?>
<main class="done-page">
  <div class="success-check" aria-hidden="true">✓</div>
  <h1><?php echo t('enc_gracias'); ?></h1><p><?php echo t('enc_guardada'); ?></p>
  <div class="done-actions"><a class="btn-hc-primary" href="encuestas.php"><?php echo t('enc_otra'); ?></a><a class="btn-hc-secondary" href="index.php"><?php echo t('nav_inicio'); ?></a></div>
</main>
<?php require __DIR__ . '/partes/encuestas-pie.php'; ?>
