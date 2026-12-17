<?php

require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/encuestas.php';
require_once __DIR__ . '/../negocio/GestorEncuestas.php';

$error = '';
$encuestas = [];
$mensaje = isset($_SESSION['mensajeEncuestas']) ? t($_SESSION['mensajeEncuestas']) : '';
unset($_SESSION['mensajeEncuestas']);
try {
    require_once __DIR__ . '/../config/db.php';
    $gestor = new GestorEncuestas($conexion);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idEncuesta = (int)filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        $gestor->cambiarEstado($idEncuesta, textoEncuesta($_POST, 'estado'), (int)$_SESSION['idAdministrativo']);
        $_SESSION['mensajeEncuestas'] = 'enc_guardado';
        header('Location: encuestas-admin.php');
        exit;
    }
    $encuestas = $gestor->listarAdministracion();
} catch (InvalidArgumentException $excepcion) {
    http_response_code(422);
    $error = t($excepcion->getMessage());
} catch (Exception $excepcion) {
    http_response_code(503);
    $error = t('enc_error_bd');
}

$tituloPagina = t('panel_enc_titulo');
require __DIR__ . '/partes/encuestas-admin-cabecera.php';
?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo h($error); ?></div><?php endif; ?>
<?php if ($mensaje): ?><div class="alert alert-success"><?php echo h($mensaje); ?></div><?php endif; ?>
<p><a class="btn-hc-primary" href="encuesta-editar.php"><?php echo t('enc_admin_nueva'); ?></a></p>
<div class="table-responsive">
  <table class="table table-bordered align-middle bg-white">
    <thead class="table-light"><tr>
      <th><?php echo t('th_titulo'); ?></th><th><?php echo t('enc_categoria'); ?></th><th><?php echo t('th_idioma'); ?></th><th><?php echo t('th_estado'); ?></th><th><?php echo t('th_acciones'); ?></th>
    </tr></thead>
    <tbody>
      <?php foreach ($encuestas as $encuesta): ?>
        <tr>
          <td><?php echo h($encuesta['titulo']); ?></td>
          <td><?php echo h($encuesta['nombreCategoria'] ?? t('enc_sin_categoria')); ?></td>
          <td><?php echo t($encuesta['idioma'] === 'Ingles' ? 'opt_ingles' : 'opt_espanol'); ?></td>
          <td><?php echo t(['Borrador' => 'enc_borrador', 'Publicado' => 'enc_publicado', 'Archivado' => 'enc_archivado'][$encuesta['estadoRecurso']]); ?></td>
          <td><div class="encuestas-acciones">
            <a class="btn btn-sm btn-outline-primary" href="encuesta-editar.php?id=<?php echo (int)$encuesta['idEncuesta']; ?>"><?php echo t('btn_editar'); ?></a>
            <a class="btn btn-sm btn-outline-secondary" href="encuesta-estadisticas.php?id=<?php echo (int)$encuesta['idEncuesta']; ?>"><?php echo t('enc_estadisticas'); ?></a>
            <?php foreach (['Publicado' => 'enc_publicar', 'Archivado' => 'btn_archivar'] as $estado => $clave): ?>
              <?php if ($encuesta['estadoRecurso'] !== $estado): ?>
                <form method="post" action="encuestas-admin.php">
                  <input type="hidden" name="id" value="<?php echo (int)$encuesta['idEncuesta']; ?>">
                  <input type="hidden" name="estado" value="<?php echo $estado; ?>">
                  <button class="btn btn-sm btn-outline-secondary" type="submit"><?php echo t($clave); ?></button>
                </form>
              <?php endif; ?>
            <?php endforeach; ?>
          </div></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$encuestas && !$error): ?><tr><td colspan="5"><?php echo t('enc_vacio_admin'); ?></td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/partes/encuestas-admin-pie.php'; ?>
