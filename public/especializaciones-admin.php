<?php
// Gestion de especializaciones (panel de administracion).
require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/idioma.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../datos/Especializacion.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $idCategoria = (int)($_POST['idCategoria'] ?? 0);
    $id = (int)($_POST['id'] ?? 0);

    if (mb_strlen($nombre) < 3) {
        $errores[] = t('err_nombre');
    }
    $stmt = $conexion->prepare('SELECT COUNT(*) AS n FROM categoria WHERE idCategoria = ? AND estadoCategoria = "Activa"');
    $stmt->bind_param('i', $idCategoria);
    $stmt->execute();
    if ((int)$stmt->get_result()->fetch_assoc()['n'] === 0) {
        $errores[] = t('err_categoria');
    }
    $stmt->close();

    if (!$errores && $accion === 'crear') {
        Especializacion::crear($conexion, $nombre, $idCategoria);
        header('Location: especializaciones-admin.php?ok=creado');
        exit;
    }
    if (!$errores && $accion === 'editar') {
        $estado = $_POST['estado'] === 'Inactiva' ? 'Inactiva' : 'Activa';
        Especializacion::actualizar($conexion, $id, $nombre, $estado, $idCategoria);
        header('Location: especializaciones-admin.php?ok=actualizado');
        exit;
    }
}

// Categorias activas para el selector
$categorias = $conexion->query(
    'SELECT idCategoria, nombreCategoria FROM categoria WHERE estadoCategoria = "Activa" ORDER BY nombreCategoria'
)->fetch_all(MYSQLI_ASSOC);

$especializaciones = Especializacion::listar($conexion);
$editando = isset($_GET['editar']) ? Especializacion::buscarPorId($conexion, (int)$_GET['editar']) : null;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo tH('espadm_titulo'); ?> - Administración | Hospital de Clínicas</title>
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
            <h1><?php echo t('espadm_titulo'); ?></h1>
          </div>
        </section>

        <div class="hc-container content-home" style="max-width: 960px;">
          <?php if ($errores): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $e): ?><li><?php echo h($e); ?></li><?php endforeach; ?></ul></div>
          <?php endif; ?>
          <?php if (isset($_GET['ok'])): ?>
            <div class="alert alert-success"><?php echo t($_GET['ok'] === 'creado' ? 'espadm_ok_creado' : 'espadm_ok_actualizado'); ?></div>
          <?php endif; ?>

          <form method="post" action="especializaciones-admin.php" class="bg-white p-4 border rounded mb-4">
            <input type="hidden" name="accion" value="<?php echo $editando ? 'editar' : 'crear'; ?>">
            <?php if ($editando): ?><input type="hidden" name="id" value="<?php echo (int)$editando['idEspecializacion']; ?>"><?php endif; ?>
            <div class="row g-2 align-items-end">
              <div class="col-md-4">
                <label class="form-label" for="nombre"><?php echo t('espadm_label_nombre'); ?></label>
                <input class="form-control" id="nombre" name="nombre" type="text" maxlength="60" value="<?php echo h($editando['nombreEspecializacion'] ?? ''); ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="idCategoria"><?php echo t('label_categoria'); ?></label>
                <select class="form-select" id="idCategoria" name="idCategoria" required>
                  <?php foreach ($categorias as $cat): ?>
                  <option value="<?php echo (int)$cat['idCategoria']; ?>" <?php echo ($editando && (int)$editando['idCategoria'] === (int)$cat['idCategoria']) ? 'selected' : ''; ?>><?php echo h($cat['nombreCategoria']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <?php if ($editando): ?>
              <div class="col-md-2">
                <label class="form-label" for="estado"><?php echo t('label_estado'); ?></label>
                <select class="form-select" id="estado" name="estado">
                  <option value="Activa" <?php echo $editando['estadoEspecializacion'] === 'Activa' ? 'selected' : ''; ?>><?php echo t('estado_activa'); ?></option>
                  <option value="Inactiva" <?php echo $editando['estadoEspecializacion'] === 'Inactiva' ? 'selected' : ''; ?>><?php echo t('estado_inactiva'); ?></option>
                </select>
              </div>
              <?php endif; ?>
              <div class="col-md-<?php echo $editando ? '2' : '4'; ?>">
                <button class="btn-hc-primary w-100" type="submit"><?php echo t($editando ? 'btn_guardar' : 'btn_crear'); ?></button>
              </div>
            </div>
            <?php if ($editando): ?><a href="especializaciones-admin.php" class="d-inline-block mt-2"><?php echo t('btn_cancelar_edicion'); ?></a><?php endif; ?>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white">
              <thead class="table-light"><tr><th><?php echo t('th_nombre'); ?></th><th><?php echo t('label_categoria'); ?></th><th><?php echo t('label_estado'); ?></th><th><?php echo t('th_recursos'); ?></th><th><?php echo t('th_acciones'); ?></th></tr></thead>
              <tbody>
                <?php foreach ($especializaciones as $esp): ?>
                <tr>
                  <td><?php echo h($esp['nombreEspecializacion']); ?></td>
                  <td><?php echo h($esp['nombreCategoria']); ?></td>
                  <td><?php echo h($esp['estadoEspecializacion']); ?></td>
                  <td><?php echo (int)$esp['totalRecursos']; ?></td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="especializaciones-admin.php?editar=<?php echo (int)$esp['idEspecializacion']; ?>"><?php echo t('btn_editar'); ?></a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <a class="btn-hc-secondary" href="panel.php"><?php echo t('btn_volver_panel'); ?></a>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
