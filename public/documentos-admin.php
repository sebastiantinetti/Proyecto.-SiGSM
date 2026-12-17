<?php
// Listado de documentos (panel de administracion).
require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/idioma.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../datos/Recurso.php';
require_once __DIR__ . '/../app/qr.php';

$documentos = Recurso::listarDocumentos($conexion);

// El QR apunta a la URL completa del enlace de acceso
$host = 'http://' . $_SERVER['HTTP_HOST'];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo tH('docadm_titulo'); ?> - Administración | Hospital de Clínicas</title>
  <link rel="stylesheet" href="assets/vendor/bootstrap-fallback.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/componentes.css">
  <link rel="stylesheet" href="assets/css/paginas.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
  <div class="site-shell">
    <div class="site-main">
      <main>
        <section class="hero">
          <div class="hc-container">
            <p class="hero-kicker"><?php echo t('admin_kicker'); ?></p>
            <h1><?php echo t('docadm_titulo'); ?></h1>
          </div>
        </section>

        <div class="hc-container content-home">
          <?php if (isset($_GET['ok'])): ?>
            <div class="alert alert-success">
              <?php echo t(['creado' => 'ok_creado', 'actualizado' => 'ok_actualizado', 'archivado' => 'ok_archivado'][$_GET['ok']] ?? 'ok_generico'); ?>
            </div>
          <?php endif; ?>

          <a class="btn-hc-primary" href="documento-formulario.php" style="margin-bottom:16px; display:inline-block;"><?php echo t('docadm_nuevo'); ?></a>

          <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white">
              <thead class="table-light">
                <tr>
                  <th><?php echo t('th_titulo'); ?></th><th><?php echo t('th_categoria'); ?></th><th><?php echo t('th_especializacion'); ?></th><th><?php echo t('th_idioma'); ?></th>
                  <th><?php echo t('th_version'); ?></th><th><?php echo t('th_estado'); ?></th><th><?php echo t('th_acciones'); ?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($documentos as $doc): ?>
                <tr>
                  <td><?php echo h($doc['titulo']); ?></td>
                  <td><?php echo h($doc['nombreCategoria']); ?></td>
                  <td><?php echo h($doc['nombreEspecializacion']); ?></td>
                  <td><?php echo idiomaLabel($doc['idioma']); ?></td>
                  <td><?php echo h($doc['versionDocumento']); ?></td>
                  <td><?php echo h($doc['estadoRecurso']); ?></td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="documento-formulario.php?id=<?php echo (int)$doc['idRecursoBase']; ?>"><?php echo t('btn_editar'); ?></a>
                    <a class="btn btn-sm btn-outline-secondary" href="ver_documento.php?id=<?php echo (int)$doc['idRecursoBase']; ?>&preview=1"><?php echo t('btn_ver'); ?></a>
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo h(qr_url($host . $doc['enlaceAcceso'])); ?>" target="_blank"><?php echo t('btn_qr'); ?></a>
                    <?php if ($doc['estadoRecurso'] !== 'Archivado'): ?>
                    <form method="post" action="documento-archivar.php" style="display:inline;"
                      onsubmit="return confirm('<?php echo t('confirmar_archivar'); ?>');">
                      <input type="hidden" name="id" value="<?php echo (int)$doc['idRecursoBase']; ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger"><?php echo t('btn_archivar'); ?></button>
                    </form>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$documentos): ?>
                <tr><td colspan="7"><?php echo t('docadm_vacio'); ?></td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <a class="btn-hc-secondary" href="panel.php"><?php echo t('btn_volver_panel'); ?></a>
          <a class="btn-hc-secondary" href="categorias-admin.php"><?php echo t('ir_categorias'); ?></a>
          <a class="btn-hc-secondary" href="especializaciones-admin.php"><?php echo t('ir_especializaciones'); ?></a>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
