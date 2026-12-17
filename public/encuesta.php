<?php

require_once __DIR__ . '/../app/paciente-encuestas.php';
require_once __DIR__ . '/../negocio/GestorEncuestas.php';

$gestor = new GestorEncuestas($conexion);
$idEncuesta = (int)filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$encuesta = null;
$error = '';
$respuestasEnviadas = is_array($_POST['respuestas'] ?? null) ? $_POST['respuestas'] : [];
try {
    $encuesta = $gestor->obtenerParaResponder($idEncuesta, $idPacienteEncuestas);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $gestor->guardarRespuestas($idEncuesta, $idPacienteEncuestas, $_POST['respuestas'] ?? []);
        $_SESSION['encuestaEnviada'] = true;
        header('Location: encuesta-enviada.php');
        exit;
    }
} catch (InvalidArgumentException $excepcion) {
    $error = t($excepcion->getMessage());
    http_response_code($encuesta ? 422 : 409);
} catch (Exception $excepcion) {
    http_response_code(503);
    $error = t('enc_error_bd');
}

$tituloPagina = $encuesta ? $encuesta['titulo'] : t('enc_responder');
require __DIR__ . '/partes/encuestas-cabecera.php';
?>
<main class="survey-form-page survey-response-page">
  <nav class="breadcrumbs"><a href="encuestas.php"><?php echo t('enc_disponibles'); ?></a><span class="crumb-sep">/</span><span class="current"><?php echo t('enc_responder'); ?></span></nav>
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo h($error); ?></div><?php endif; ?>
  <?php if ($encuesta): ?>
    <div class="survey-form-heading">
      <span class="survey-form-status"><?php echo t('enc_activa'); ?></span>
      <h1><?php echo h($encuesta['titulo']); ?></h1><p><?php echo h($encuesta['descripcion']); ?></p>
    </div>
    <form method="post" action="encuesta.php?id=<?php echo $idEncuesta; ?>" class="survey-response-form" id="responder-encuesta" data-error-multiple="<?php echo tH('enc_multiple_requerida'); ?>">
      <?php foreach ($encuesta['preguntas'] as $indice => $pregunta): ?>
        <?php
        $idPregunta = (int)$pregunta['idPregunta'];
        $nombre = 'respuestas[' . $idPregunta . ']';
        $valorEnviado = $respuestasEnviadas[$idPregunta] ?? '';
        $valorUnico = is_string($valorEnviado) ? $valorEnviado : '';
        $obligatoria = $pregunta['obligatoria'] ? 'required' : '';
        ?>
        <fieldset class="hc-card survey-question-card" <?php echo $pregunta['tipoRespuesta'] === 'Multiple' && $pregunta['obligatoria'] ? 'data-multiple-obligatoria' : ''; ?>>
          <legend><span><?php echo $indice + 1; ?>.</span> <?php echo h($pregunta['textoPregunta']); ?> <small>(<?php echo t($pregunta['obligatoria'] ? 'enc_obligatoria' : 'enc_opcional'); ?>)</small></legend>
          <?php if ($pregunta['tipoRespuesta'] === 'Libre'): ?>
            <textarea class="form-control-hc survey-textarea" name="<?php echo $nombre; ?>" rows="4" maxlength="4000" aria-label="<?php echo h($pregunta['textoPregunta']); ?>" <?php echo $obligatoria; ?>><?php echo h($valorUnico); ?></textarea>
            <p class="small mt-2"><?php echo t('enc_texto_ayuda'); ?></p>
          <?php elseif ($pregunta['tipoRespuesta'] === 'Estrellas'): ?>
            <div class="survey-stars" role="radiogroup" aria-label="<?php echo h($pregunta['textoPregunta']); ?>">
              <?php for ($estrella = 5; $estrella >= 1; $estrella--): ?>
                <input type="radio" id="estrella-<?php echo $idPregunta . '-' . $estrella; ?>" name="<?php echo $nombre; ?>" value="<?php echo $estrella; ?>" <?php echo $valorUnico === (string)$estrella ? 'checked' : ''; ?> <?php echo $obligatoria; ?>>
                <label for="estrella-<?php echo $idPregunta . '-' . $estrella; ?>" title="<?php echo $estrella . ' ' . tH('enc_estrellas'); ?>" aria-label="<?php echo $estrella . ' ' . tH('enc_estrellas'); ?>">★</label>
              <?php endfor; ?>
            </div>
          <?php elseif ($pregunta['tipoRespuesta'] === 'Binaria'): ?>
            <div class="survey-choice-options survey-choice-options-inline">
              <?php foreach (['SI' => 'enc_si', 'NO' => 'enc_no'] as $valor => $clave): ?>
                <label><input type="radio" name="<?php echo $nombre; ?>" value="<?php echo $valor; ?>" <?php echo $valorUnico === $valor ? 'checked' : ''; ?> <?php echo $obligatoria; ?>><span><?php echo t($clave); ?></span></label>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <?php $esMultiple = $pregunta['tipoRespuesta'] === 'Multiple'; ?>
            <?php if ($esMultiple): ?><p class="small"><?php echo t('enc_multiple_ayuda'); ?></p><?php endif; ?>
            <div class="survey-choice-options">
              <?php foreach ($pregunta['opciones'] as $opcion): ?>
                <?php $seleccionada = $esMultiple ? is_array($valorEnviado) && in_array((string)$opcion['idOpcion'], $valorEnviado, true) : $valorUnico === (string)$opcion['idOpcion']; ?>
                <label><input type="<?php echo $esMultiple ? 'checkbox' : 'radio'; ?>" name="<?php echo $nombre . ($esMultiple ? '[]' : ''); ?>" value="<?php echo (int)$opcion['idOpcion']; ?>" <?php echo $seleccionada ? 'checked' : ''; ?> <?php echo $esMultiple ? '' : $obligatoria; ?>><span><?php echo h($opcion['textoOpcion']); ?></span></label>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </fieldset>
      <?php endforeach; ?>
      <div class="survey-form-actions"><a class="btn-hc-secondary" href="encuestas.php"><?php echo t('btn_cancelar'); ?></a><button class="btn-hc-primary" type="submit"><?php echo t('enc_enviar'); ?></button></div>
    </form>
    <script src="assets/js/encuesta-responder.js" defer></script>
  <?php else: ?>
    <a class="btn-hc-secondary" href="encuestas.php"><?php echo t('enc_disponibles'); ?></a>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partes/encuestas-pie.php'; ?>
