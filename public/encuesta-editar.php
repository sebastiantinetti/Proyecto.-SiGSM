<?php

require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/encuestas.php';
require_once __DIR__ . '/../negocio/GestorEncuestas.php';

$idEncuesta = (int)filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$esEdicion = $idEncuesta > 0;
$error = '';
$disponible = true;
$bloqueada = false;
$categorias = [];
$formulario = ['titulo' => '', 'descripcion' => '', 'idioma' => 'Espanol', 'idCategoria' => ''];
$preguntasFormulario = [['texto' => '', 'tipo' => 'Binaria', 'obligatoria' => '1', 'opciones' => '']];

try {
    require_once __DIR__ . '/../config/db.php';
    $gestor = new GestorEncuestas($conexion);
    $categorias = $gestor->listarCategorias();
    if ($esEdicion) {
        $encuesta = $gestor->obtenerEncuesta($idEncuesta);
        $bloqueada = $encuesta['bloqueada'];
        foreach (array_keys($formulario) as $clave) {
            $formulario[$clave] = (string)($encuesta[$clave] ?? '');
        }
        $preguntasFormulario = [];
        foreach ($encuesta['preguntas'] as $pregunta) {
            $preguntasFormulario[] = [
                'texto' => $pregunta['textoPregunta'], 'tipo' => $pregunta['tipoRespuesta'],
                'obligatoria' => $pregunta['obligatoria'] ? '1' : '',
                'opciones' => implode("\n", array_column($pregunta['opciones'], 'textoOpcion')),
            ];
        }
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $gestor->guardarEncuesta($idEncuesta, $_POST, (int)$_SESSION['idAdministrativo']);
        $_SESSION['mensajeEncuestas'] = 'enc_guardado';
        header('Location: encuestas-admin.php');
        exit;
    }
} catch (InvalidArgumentException $excepcion) {
    http_response_code(422);
    $error = t($excepcion->getMessage());
    if ($excepcion->getMessage() === 'enc_error_inexistente') {
        $disponible = false;
        http_response_code(404);
    }
} catch (Exception $excepcion) {
    http_response_code(503);
    $error = t('enc_error_bd');
    $disponible = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($formulario) as $clave) {
        $formulario[$clave] = textoEncuesta($_POST, $clave);
    }
    if (!$bloqueada && is_array($_POST['preguntas'] ?? null)) {
        $preguntasFormulario = [];
        foreach (array_slice($_POST['preguntas'], 0, 30) as $pregunta) {
            if (is_array($pregunta)) {
                $preguntasFormulario[] = $pregunta;
            }
        }
    }
}

$tituloPagina = t($esEdicion ? 'enc_admin_editar' : 'enc_admin_nueva');
require __DIR__ . '/partes/encuestas-admin-cabecera.php';
?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo h($error); ?></div><?php endif; ?>
<?php if ($disponible): ?>
  <form method="post" action="encuesta-editar.php<?php echo $esEdicion ? '?id=' . $idEncuesta : ''; ?>" class="bg-white p-4 border rounded encuestas-editor" id="editor-encuesta" data-limite="<?php echo tH('enc_editor_limite'); ?>">
    <div class="mb-3"><label class="form-label" for="titulo"><?php echo t('label_titulo'); ?></label><input class="form-control" id="titulo" name="titulo" minlength="5" maxlength="150" value="<?php echo h($formulario['titulo']); ?>" required></div>
    <div class="mb-3"><label class="form-label" for="descripcion"><?php echo t('label_descripcion'); ?></label><textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="255"><?php echo h($formulario['descripcion']); ?></textarea></div>
    <div class="mb-3">
      <label class="form-label" for="idioma"><?php echo t('label_idioma'); ?></label>
      <select class="form-select" id="idioma" name="idioma">
        <option value="Espanol" <?php echo $formulario['idioma'] === 'Espanol' ? 'selected' : ''; ?>><?php echo t('opt_espanol'); ?></option>
        <option value="Ingles" <?php echo $formulario['idioma'] === 'Ingles' ? 'selected' : ''; ?>><?php echo t('opt_ingles'); ?></option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label" for="idCategoria"><?php echo t('enc_categoria'); ?> (<?php echo t('enc_opcional'); ?>)</label>
      <select class="form-select" id="idCategoria" name="idCategoria">
        <option value=""><?php echo t('enc_sin_categoria'); ?></option>
        <?php foreach ($categorias as $categoria): ?><option value="<?php echo (int)$categoria['idCategoria']; ?>" <?php echo $formulario['idCategoria'] === (string)$categoria['idCategoria'] ? 'selected' : ''; ?>><?php echo h($categoria['nombreCategoria']); ?></option><?php endforeach; ?>
      </select>
    </div>
    <?php if ($bloqueada): ?><p class="alert alert-info"><?php echo t('enc_editor_bloqueada'); ?></p><?php endif; ?>
    <?php if (!$esEdicion): ?><p class="alert alert-info"><?php echo t('enc_editor_borrador'); ?></p><?php endif; ?>
    <h2 class="h5"><?php echo t('enc_editor_preguntas'); ?></h2>
    <div id="preguntas-editor">
      <?php foreach ($preguntasFormulario as $indice => $pregunta): ?>
        <fieldset class="border rounded p-3 mb-3 pregunta-editor" <?php echo $bloqueada ? 'disabled' : ''; ?>>
          <legend class="float-none w-auto h6"><?php echo t('enc_editor_pregunta'); ?> <span class="numero-pregunta"><?php echo $indice + 1; ?></span></legend>
          <label class="form-label w-100"><?php echo t('enc_editor_texto'); ?><input class="form-control" name="preguntas[<?php echo $indice; ?>][texto]" maxlength="255" value="<?php echo h(textoEncuesta($pregunta, 'texto')); ?>" required></label>
          <label class="form-label w-100"><?php echo t('enc_editor_tipo'); ?>
            <select class="form-select tipo-pregunta" name="preguntas[<?php echo $indice; ?>][tipo]">
              <?php foreach (['Binaria', 'Multiple', 'Unica', 'Estrellas', 'Libre'] as $tipo): ?><option value="<?php echo $tipo; ?>" <?php echo textoEncuesta($pregunta, 'tipo') === $tipo ? 'selected' : ''; ?>><?php echo t('enc_tipo_' . $tipo); ?></option><?php endforeach; ?>
            </select>
          </label>
          <div class="opciones-pregunta" <?php echo in_array(textoEncuesta($pregunta, 'tipo'), ['Multiple', 'Unica'], true) ? '' : 'hidden'; ?>>
            <label class="form-label w-100"><?php echo t('enc_editor_opciones'); ?><textarea class="form-control" name="preguntas[<?php echo $indice; ?>][opciones]" rows="4" maxlength="2040"><?php echo h(textoEncuesta($pregunta, 'opciones')); ?></textarea></label>
            <p class="small"><?php echo t('enc_editor_opciones_ayuda'); ?></p>
          </div>
          <label class="d-block mb-2"><input type="checkbox" name="preguntas[<?php echo $indice; ?>][obligatoria]" value="1" <?php echo textoEncuesta($pregunta, 'obligatoria') === '1' ? 'checked' : ''; ?>> <?php echo t('enc_obligatoria'); ?></label>
          <?php if (!$bloqueada): ?><button class="btn btn-sm btn-outline-danger quitar-pregunta" type="button"><?php echo t('enc_editor_quitar'); ?></button><?php endif; ?>
        </fieldset>
      <?php endforeach; ?>
    </div>
    <?php if (!$bloqueada): ?>
      <button class="btn-hc-secondary mb-3" id="agregar-pregunta" type="button"><?php echo t('enc_editor_agregar'); ?></button>
      <template id="plantilla-pregunta">
        <fieldset class="border rounded p-3 mb-3 pregunta-editor">
          <legend class="float-none w-auto h6"><?php echo t('enc_editor_pregunta'); ?> <span class="numero-pregunta"></span></legend>
          <label class="form-label w-100"><?php echo t('enc_editor_texto'); ?><input class="form-control" name="preguntas[__INDICE__][texto]" maxlength="255" required></label>
          <label class="form-label w-100"><?php echo t('enc_editor_tipo'); ?><select class="form-select tipo-pregunta" name="preguntas[__INDICE__][tipo]">
            <?php foreach (['Binaria', 'Multiple', 'Unica', 'Estrellas', 'Libre'] as $tipo): ?><option value="<?php echo $tipo; ?>"><?php echo t('enc_tipo_' . $tipo); ?></option><?php endforeach; ?>
          </select></label>
          <div class="opciones-pregunta" hidden><label class="form-label w-100"><?php echo t('enc_editor_opciones'); ?><textarea class="form-control" name="preguntas[__INDICE__][opciones]" rows="4" maxlength="2040"></textarea></label><p class="small"><?php echo t('enc_editor_opciones_ayuda'); ?></p></div>
          <label class="d-block mb-2"><input type="checkbox" name="preguntas[__INDICE__][obligatoria]" value="1" checked> <?php echo t('enc_obligatoria'); ?></label>
          <button class="btn btn-sm btn-outline-danger quitar-pregunta" type="button"><?php echo t('enc_editor_quitar'); ?></button>
        </fieldset>
      </template>
    <?php endif; ?>
    <div class="encuestas-acciones"><button class="btn-hc-primary" type="submit"><?php echo t('btn_guardar'); ?></button><a class="btn-hc-secondary" href="encuestas-admin.php"><?php echo t('btn_cancelar'); ?></a></div>
  </form>
  <?php if (!$bloqueada): ?><script src="assets/js/encuestas-editor.js" defer></script><?php endif; ?>
<?php endif; ?>
<p class="mt-4"><a class="btn-hc-secondary" href="encuestas-admin.php"><?php echo t('enc_volver_admin'); ?></a></p>
<?php require __DIR__ . '/partes/encuestas-admin-pie.php'; ?>
