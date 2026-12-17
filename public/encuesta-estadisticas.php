<?php

require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/encuestas.php';
require_once __DIR__ . '/../negocio/GestorEncuestas.php';

$encuesta = null;
$error = '';
try {
    require_once __DIR__ . '/../config/db.php';
    $gestor = new GestorEncuestas($conexion);
    $idEncuesta = (int)filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
    $encuesta = $gestor->obtenerEstadisticas($idEncuesta);
} catch (InvalidArgumentException $excepcion) {
    http_response_code(404);
    $error = t($excepcion->getMessage());
} catch (Exception $excepcion) {
    http_response_code(503);
    $error = t('enc_error_bd');
}

$tituloPagina = t('enc_estadisticas');
require __DIR__ . '/partes/encuestas-admin-cabecera.php';
?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo h($error); ?></div><?php endif; ?>
<?php if ($encuesta): ?>
  <h2><?php echo h($encuesta['titulo']); ?></h2>
  <p><strong><?php echo t('enc_formularios'); ?>: <?php echo (int)$encuesta['totalFormularios']; ?></strong></p>
  <p><?php echo t('enc_estadisticas_base'); ?></p><p><?php echo t('enc_estadisticas_multiple'); ?></p>
  <?php foreach ($encuesta['preguntas'] as $indice => $pregunta): ?>
    <?php $estadisticas = $pregunta['estadisticas']; ?>
    <section class="hc-card p-4 mb-4">
      <h3 class="h5"><?php echo $indice + 1; ?>. <?php echo h($pregunta['textoPregunta']); ?></h3>
      <p><?php echo t('enc_tipo_' . $pregunta['tipoRespuesta']); ?></p>
      <p><?php echo t('enc_contestaron'); ?>: <strong><?php echo $estadisticas['total']; ?></strong></p>
      <?php if ($pregunta['tipoRespuesta'] === 'Libre'): ?>
        <?php foreach ($estadisticas['textos'] as $texto): ?><p class="border rounded p-3 encuestas-texto-resultado"><?php echo h($texto); ?></p><?php endforeach; ?>
        <?php if (!$estadisticas['textos']): ?><p><?php echo t('enc_sin_respuestas'); ?></p><?php endif; ?>
      <?php else: ?>
        <div class="table-responsive"><table class="table table-bordered">
          <thead><tr><th><?php echo t('enc_opcion'); ?></th><th><?php echo t('enc_personas'); ?></th><th><?php echo t('enc_porcentaje'); ?></th></tr></thead>
          <tbody><?php foreach ($estadisticas['opciones'] as $opcion): ?>
            <tr><td><?php echo h($pregunta['tipoRespuesta'] === 'Binaria' && in_array($opcion['texto'], ['SI', 'NO'], true) ? t($opcion['texto'] === 'SI' ? 'enc_si' : 'enc_no') : $opcion['texto']); ?></td><td><?php echo $opcion['cantidad']; ?></td><td><?php echo number_format($opcion['porcentaje'], 2, $idiomaActual === 'es' ? ',' : '.', ''); ?>%</td></tr>
          <?php endforeach; ?></tbody>
        </table></div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
<?php endif; ?>
<a class="btn-hc-secondary" href="encuestas-admin.php"><?php echo t('enc_volver_admin'); ?></a>
<?php require __DIR__ . '/partes/encuestas-admin-pie.php'; ?>
