<?php
// Alta y edicion de documentos (panel de administracion).
require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/idioma.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../datos/Recurso.php';
require_once __DIR__ . '/../datos/Gestiona.php';

$errores = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$esEdicion = $id > 0;

// Valores iniciales (vacios en alta, de la DB en edicion)
$titulo = $descripcion = $idioma = $enlaceAcceso = '';
$idEspecializacion = 0;
$estadoRecurso = 'Borrador';

if ($esEdicion) {
    $recurso = Recurso::buscarPorId($conexion, $id);
    if (!$recurso) {
        die(t('doc_inexistente'));
    }
    $titulo = $recurso['titulo'];
    $descripcion = $recurso['descripcion'];
    $idioma = $recurso['idioma'];
    $enlaceAcceso = $recurso['enlaceAcceso'];
    $idEspecializacion = (int)$recurso['idEspecializacion'];
    $estadoRecurso = $recurso['estadoRecurso'];
}

// Especializaciones para el selector
$especializaciones = $conexion->query(
    'SELECT e.idEspecializacion, e.nombreEspecializacion, c.nombreCategoria
     FROM especializacion e JOIN categoria c ON c.idCategoria = e.idCategoria
     WHERE e.estadoEspecializacion = "Activa" ORDER BY c.nombreCategoria, e.nombreEspecializacion'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validacion en el servidor
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $idioma = $_POST['idioma'] ?? '';
    $idEspecializacion = (int)($_POST['idEspecializacion'] ?? 0);
    $estadoRecurso = $_POST['estadoRecurso'] ?? 'Borrador';

    if (mb_strlen($titulo) < 5) {
        $errores[] = t('err_titulo_corto');
    }
    if (mb_strlen($titulo) > 150) {
        $errores[] = t('err_titulo_largo');
    }
    if (!in_array($idioma, ['Espanol', 'Ingles'], true)) {
        $errores[] = t('err_idioma');
    }
    $idsValidos = array_column($especializaciones, 'idEspecializacion');
    if (!in_array($idEspecializacion, $idsValidos)) {
        $errores[] = t('err_especializacion');
    }
    if (!in_array($estadoRecurso, ['Borrador', 'Publicado', 'Archivado'], true)) {
        $errores[] = t('err_estado');
    }

    $archivoPdf = $_FILES['archivoPdf'] ?? null;
    $nombrePdf = null;
    if ($archivoPdf && $archivoPdf['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($archivoPdf['error'] !== UPLOAD_ERR_OK || $archivoPdf['size'] > 10 * 1024 * 1024) {
            $errores[] = t('doc_pdf_err_subida');
        } elseif (strtolower(pathinfo($archivoPdf['name'], PATHINFO_EXTENSION)) !== 'pdf'
            || file_get_contents($archivoPdf['tmp_name'], false, null, 0, 5) !== '%PDF-') {
            $errores[] = t('doc_pdf_err_formato');
        } else {
            $nombrePdf = 'documento-' . bin2hex(random_bytes(8)) . '.pdf';
        }
    } elseif (!$esEdicion) {
        $errores[] = t('doc_pdf_err_falta');
    }

    if (!$errores && $nombrePdf !== null) {
        $destinoPdf = __DIR__ . '/assets/documentos/' . $nombrePdf;
        if (!move_uploaded_file($archivoPdf['tmp_name'], $destinoPdf)) {
            $errores[] = t('doc_pdf_err_guardado');
        }
    }

    if (!$errores) {
        if ($esEdicion) {
            Recurso::actualizar($conexion, $id, $titulo, $descripcion, $idioma, $idEspecializacion, $estadoRecurso);
            if ($nombrePdf !== null) {
                $consultaPdf = $conexion->prepare('UPDATE documentoinformativo SET nombreDocumento = ? WHERE idRecursoBase = ?');
                $consultaPdf->bind_param('si', $nombrePdf, $id);
                $consultaPdf->execute();
                $consultaPdf->close();
            }
            // Si pasa a Publicado y no tenia fecha, registrarla
            if ($estadoRecurso === 'Publicado') {
                $conexion->query("UPDATE recursobase SET fechaPublicacion = NOW() WHERE idRecursoBase = $id AND fechaPublicacion IS NULL");
            }
            Gestiona::registrar($conexion, $_SESSION['idAdministrativo'], $id, 'Modificacion', 'Edicion desde el panel.');
            header('Location: documentos-admin.php?ok=actualizado');
            exit;
        } else {
            // El enlace de acceso se genera a partir del titulo
            $enlaceAcceso = '/sigsm/public/ver_documento.php?tmp=' . time();
            $nuevoId = Recurso::crear($conexion, $titulo, $descripcion, $idioma, $idEspecializacion, $enlaceAcceso);
            // Enlace final con el id real
            $enlaceAcceso = '/sigsm/public/ver_documento.php?id=' . $nuevoId;
            $conexion->query("UPDATE recursobase SET enlaceAcceso = '" . $conexion->real_escape_string($enlaceAcceso) . "' WHERE idRecursoBase = " . $nuevoId);
            // Fila en documentoinformativo (PDF placeholder por ahora)
            $stmtDoc = $conexion->prepare('INSERT INTO documentoinformativo (formatoDocumento, versionDocumento, nombreDocumento, idRecursoBase) VALUES ("PDF", "1.0", ?, ?)');
            $nombreDoc = $nombrePdf;
            $stmtDoc->bind_param('si', $nombreDoc, $nuevoId);
            $stmtDoc->execute();
            $stmtDoc->close();
            Gestiona::registrar($conexion, $_SESSION['idAdministrativo'], $nuevoId, 'Creacion', 'Alta desde el panel.');
            header('Location: documentos-admin.php?ok=creado');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo t($esEdicion ? 'formdoc_editar' : 'formdoc_nuevo'); ?> | Hospital de Clínicas</title>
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
            <h1><?php echo t($esEdicion ? 'formdoc_editar' : 'formdoc_nuevo'); ?></h1>
          </div>
        </section>

        <div class="hc-container content-home" style="max-width: 720px;">
          <?php if ($errores): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errores as $e): ?><li><?php echo h($e); ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" enctype="multipart/form-data" action="documento-formulario.php<?php echo $esEdicion ? '?id=' . $id : ''; ?>" class="bg-white p-4 border rounded" onsubmit="return validarDocumento(this);">
            <div class="mb-3">
              <label class="form-label" for="titulo"><?php echo t('label_titulo'); ?></label>
              <input class="form-control" id="titulo" name="titulo" type="text" maxlength="150" value="<?php echo h($titulo); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label" for="descripcion"><?php echo t('label_descripcion'); ?></label>
              <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="255"><?php echo h($descripcion); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label" for="idioma"><?php echo t('label_idioma'); ?></label>
              <select class="form-select" id="idioma" name="idioma" required>
                <option value="Espanol" <?php echo $idioma === 'Espanol' ? 'selected' : ''; ?>><?php echo t('opt_espanol'); ?></option>
                <option value="Ingles" <?php echo $idioma === 'Ingles' ? 'selected' : ''; ?>><?php echo t('opt_ingles'); ?></option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label" for="idEspecializacion"><?php echo t('label_especializacion'); ?></label>
              <select class="form-select" id="idEspecializacion" name="idEspecializacion" required>
                <?php foreach ($especializaciones as $esp): ?>
                <option value="<?php echo (int)$esp['idEspecializacion']; ?>" <?php echo $idEspecializacion === (int)$esp['idEspecializacion'] ? 'selected' : ''; ?>>
                  <?php echo h($esp['nombreCategoria'] . ' - ' . $esp['nombreEspecializacion']); ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <?php if ($esEdicion): ?>
            <div class="mb-3">
              <label class="form-label" for="estadoRecurso"><?php echo t('label_estado'); ?></label>
              <select class="form-select" id="estadoRecurso" name="estadoRecurso">
                <?php foreach (['Borrador', 'Publicado', 'Archivado'] as $est): ?>
                <option value="<?php echo $est; ?>" <?php echo $estadoRecurso === $est ? 'selected' : ''; ?>><?php echo $est; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label" for="archivoPdf"><?php echo t('doc_pdf_archivo'); ?> <?php echo t($esEdicion ? 'doc_pdf_opcional' : 'doc_pdf_obligatorio'); ?></label>
              <input class="form-control" id="archivoPdf" name="archivoPdf" type="file" accept="application/pdf,.pdf" <?php echo $esEdicion ? '' : 'required'; ?>>
              <div class="form-text"><?php echo t('doc_pdf_limite'); ?></div>
            </div>
            <button class="btn-hc-primary" type="submit"><?php echo t('btn_guardar'); ?></button>
            <a class="btn-hc-secondary" href="documentos-admin.php"><?php echo t('btn_cancelar'); ?></a>
          </form>
        </div>
      </main>
    </div>
  </div>
  <script>
    // Validacion basica en el navegador (el servidor valida de nuevo).
    function validarDocumento(f) {
      if (f.titulo.value.trim().length < 5) {
        alert('<?php echo t('err_titulo_corto'); ?>');
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
