<?php
// Gestion de categorias (panel de administracion).
require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/idioma.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../datos/Categoria.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if (mb_strlen($nombre) < 3) {
        $errores[] = t('err_nombre');
    }

    if (!$errores && $accion === 'crear') {
        Categoria::crear($conexion, $nombre);
        header('Location: categorias-admin.php?ok=creado');
        exit;
    }
    if (!$errores && $accion === 'editar') {
        $estado = $_POST['estado'] === 'Inactiva' ? 'Inactiva' : 'Activa';
        Categoria::actualizar($conexion, $id, $nombre, $estado);
        header('Location: categorias-admin.php?ok=actualizado');
        exit;
    }
}

$categorias = Categoria::listar($conexion);
$editando = isset($_GET['editar']) ? Categoria::buscarPorId($conexion, (int)$_GET['editar']) : null;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo tH('catadm_titulo'); ?> - Administración | Hospital de Clínicas</title>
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
            <h1><?php echo t('catadm_titulo'); ?></h1>
          </div>
        </section>

        <div class="hc-container content-home" style="max-width: 860px;">
          <?php if ($errores): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $e): ?><li><?php echo h($e); ?></li><?php endforeach; ?></ul></div>
          <?php endif; ?>
          <?php if (isset($_GET['ok'])): ?>
            <div class="alert alert-success"><?php echo t($_GET['ok'] === 'creado' ? 'catadm_ok_creado' : 'catadm_ok_actualizado'); ?></div>
          <?php endif; ?>

          <form method="post" action="categorias-admin.php" class="bg-white p-4 border rounded mb-4">
            <input type="hidden" name="accion" value="<?php echo $editando ? 'editar' : 'crear'; ?>">
            <?php if ($editando): ?><input type="hidden" name="id" value="<?php echo (int)$editando['idCategoria']; ?>"><?php endif; ?>
            <div class="row g-2 align-items-end">
              <div class="col-md-6">
                <label class="form-label" for="nombre"><?php echo t('catadm_label_nombre'); ?></label>
                <input class="form-control" id="nombre" name="nombre" type="text" maxlength="60" value="<?php echo h($editando['nombreCategoria'] ?? ''); ?>" required>
              </div>
              <?php if ($editando): ?>
              <div class="col-md-3">
                <label class="form-label" for="estado"><?php echo t('label_estado'); ?></label>
                <select class="form-select" id="estado" name="estado">
                  <option value="Activa" <?php echo $editando['estadoCategoria'] === 'Activa' ? 'selected' : ''; ?>><?php echo t('estado_activa'); ?></option>
                  <option value="Inactiva" <?php echo $editando['estadoCategoria'] === 'Inactiva' ? 'selected' : ''; ?>><?php echo t('estado_inactiva'); ?></option>
                </select>
              </div>
              <?php endif; ?>
              <div class="col-md-3">
                <button class="btn-hc-primary w-100" type="submit"><?php echo t($editando ? 'btn_guardar_cambios' : 'btn_crear_categoria'); ?></button>
              </div>
            </div>
            <?php if ($editando): ?><a href="categorias-admin.php" class="d-inline-block mt-2"><?php echo t('btn_cancelar_edicion'); ?></a><?php endif; ?>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white">
              <thead class="table-light"><tr><th><?php echo t('th_nombre'); ?></th><th><?php echo t('label_estado'); ?></th><th><?php echo t('th_especializaciones'); ?></th><th><?php echo t('th_acciones'); ?></th></tr></thead>
              <tbody>
                <?php foreach ($categorias as $cat): ?>
                <tr>
                  <td><?php echo h($cat['nombreCategoria']); ?></td>
                  <td><?php echo h($cat['estadoCategoria']); ?></td>
                  <td><?php echo (int)$cat['totalEspecializaciones']; ?></td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="categorias-admin.php?editar=<?php echo (int)$cat['idCategoria']; ?>"><?php echo t('btn_editar'); ?></a>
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
