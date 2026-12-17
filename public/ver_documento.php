<?php
// Vista publica del documento: la pagina que abre el QR del paciente.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/idioma.php';
require_once __DIR__ . '/../app/qr.php';
require_once __DIR__ . '/../datos/Recurso.php';

session_start();
$esAdmin = !empty($_SESSION['idAdministrativo']);

$id = (int)($_GET['id'] ?? 0);
$recurso = Recurso::buscarPorId($conexion, $id);

$archivoPdf = '';
if ($recurso) {
    $consulta = $conexion->prepare('SELECT nombreDocumento FROM documentoinformativo WHERE idRecursoBase = ?');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $documento = $consulta->get_result()->fetch_assoc();
    $consulta->close();
    if ($documento) {
        $nombre = basename($documento['nombreDocumento']);
        if ($nombre !== '' && is_file(__DIR__ . '/assets/documentos/' . $nombre)) {
            $archivoPdf = 'assets/documentos/' . rawurlencode($nombre);
        }
    }
}

// QR del enlace de este documento (la imagen la genera el servicio online)
$qrUrl = null;
if ($recurso) {
    $qrUrl = qr_url(((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/sigsm/public/ver_documento.php?id=' . $id);
}

// El paciente solo ve publicados. El admin logueado puede previsualizar todo.
$visible = $recurso && ($recurso['estadoRecurso'] === 'Publicado' || $esAdmin);
?>
<!doctype html>
<html lang="<?php echo $idiomaActual; ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $visible ? h($recurso['titulo']) : t('verdoc_no_titulo'); ?> | Hospital de Clínicas</title>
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
        <?php if ($visible): ?>
        <section class="hero">
          <div class="hc-container">
            <p class="hero-kicker"><?php echo t('verdoc_kicker'); ?></p>
            <h1><?php echo h($recurso['titulo']); ?></h1>
          </div>
        </section>

        <div class="hc-container content-home">
          <div class="hc-card" style="padding: 24px;">
            <p style="color:#5a6a7a; margin-bottom: 8px;">
              <?php echo h($recurso['descripcion']); ?>
            </p>
            <ul class="list-group list-group-flush mb-3">
              <li class="list-group-item"><strong><?php echo t('verdoc_idioma'); ?>:</strong> <?php echo idiomaLabel($recurso['idioma']); ?></li>
              <li class="list-group-item"><strong><?php echo t('th_estado'); ?>:</strong> <?php echo estadoLabel($recurso['estadoRecurso']); ?></li>
              <li class="list-group-item"><strong><?php echo t('verdoc_actualizado'); ?>:</strong> <?php echo h(date('d/m/Y', strtotime($recurso['fechaCreacion']))); ?></li>
            </ul>
            <div style="text-align:center; margin: 16px 0;">
              <img src="<?php echo h($qrUrl); ?>" alt="<?php echo t('verdoc_qr_alt'); ?>" width="160" height="160">
              <p style="font-size: 0.9em; color:#5a6a7a;"><?php echo t('verdoc_qr_txt'); ?></p>
            </div>
            <?php if ($archivoPdf): ?>
              <div class="mb-3">
                <a class="btn-hc-primary" href="<?php echo h($archivoPdf); ?>" target="_blank" rel="noopener"><?php echo t('doc_pdf_abrir'); ?></a>
              </div>
              <iframe src="<?php echo h($archivoPdf); ?>" title="<?php echo h($recurso['titulo']); ?>" style="width:100%; height:680px; max-height:78vh; border:1px solid #d5e2eb; border-radius:10px;"></iframe>
              <p class="small text-muted mt-2"><?php echo t('doc_pdf_demo'); ?></p>
            <?php else: ?>
              <div class="alert alert-info"><?php echo t('doc_pdf_falta'); ?></div>
            <?php endif; ?>
            <?php if ($esAdmin): ?>
              <a class="btn-hc-secondary" href="documentos-admin.php"><?php echo t('verdoc_volver_panel'); ?></a>
            <?php else: ?>
              <a class="btn-hc-secondary" href="index.php"><?php echo t('verdoc_volver_inicio'); ?></a>
            <?php endif; ?>
          </div>
        </div>
        <?php else: ?>
        <section class="hero">
          <div class="hc-container">
            <p class="hero-kicker">Hospital de Clínicas</p>
            <h1><?php echo t('verdoc_no_titulo'); ?></h1>
            <p><?php echo t('verdoc_no_txt'); ?></p>
            <a class="btn-hc-primary" href="index.php"><?php echo t('verdoc_ir_inicio'); ?></a>
          </div>
        </section>
        <?php endif; ?>
      </main>
    </div>
  </div>
</body>
</html>
