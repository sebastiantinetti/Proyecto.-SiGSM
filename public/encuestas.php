<?php

require_once __DIR__ . '/../app/encuestas.php';

$error = isset($_SESSION['errorAccesoEncuestas']) ? t($_SESSION['errorAccesoEncuestas']) : '';
unset($_SESSION['errorAccesoEncuestas']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $accion = textoEncuesta($_POST, 'accion');
        if ($accion === 'cerrar') {
            cerrarAccesoEncuestas();
            header('Location: encuestas.php');
            exit;
        }
        if (!in_array($accion, ['escanear', 'prueba'], true)) {
            throw new InvalidArgumentException('enc_error_formato');
        }
        if ($accion === 'prueba' && !$configuracionEncuestas['acceso_prueba']) {
            http_response_code(403);
            throw new InvalidArgumentException('enc_error_prueba');
        }
        $intentos = $_SESSION['intentosEncuestas'] ?? ['inicio' => time(), 'cantidad' => 0];
        if (time() - $intentos['inicio'] >= 60) {
            $intentos = ['inicio' => time(), 'cantidad' => 0];
        }
        if ($intentos['cantidad'] >= 5) {
            http_response_code(429);
            throw new InvalidArgumentException('enc_error_intentos');
        }
        $intentos['cantidad']++;
        $_SESSION['intentosEncuestas'] = $intentos;
        require_once __DIR__ . '/../config/db.php';
        require_once __DIR__ . '/../negocio/AccesoEncuestas.php';
        $acceso = new AccesoEncuestas($conexion, $configuracionEncuestas);
        $idPaciente = $accion === 'prueba'
            ? $acceso->accederPrueba()
            : $acceso->identificar(textoEncuesta($_POST, 'cedula'));
        iniciarAccesoEncuestas($idPaciente, $accion === 'prueba');
        header('Location: encuestas.php');
        exit;
    } catch (InvalidArgumentException $excepcion) {
        $error = t($excepcion->getMessage());
    } catch (Exception $excepcion) {
        http_response_code(503);
        $error = t('enc_error_bd');
    }
}

$identificado = !empty($_SESSION['pacienteEncuestas']);
$encuestas = $categorias = [];
$filtro = textoEncuesta($_GET, 'categoria', 'todas');
if ($identificado) {
    require_once __DIR__ . '/../app/paciente-encuestas.php';
    require_once __DIR__ . '/../negocio/GestorEncuestas.php';
    try {
        $gestor = new GestorEncuestas($conexion);
        $categorias = $gestor->listarCategorias();
        $encuestas = $gestor->listarDisponibles($idPacienteEncuestas, $filtro);
    } catch (InvalidArgumentException $excepcion) {
        $error = t($excepcion->getMessage());
    } catch (Exception $excepcion) {
        http_response_code(503);
        $error = t('enc_error_bd');
    }
}

$tituloPagina = t($identificado ? 'enc_disponibles' : 'enc_titulo');
require __DIR__ . '/partes/encuestas-cabecera.php';
?>
<main class="hc-container page-content <?php echo $identificado ? 'surveys-dashboard' : ''; ?>">
  <nav class="breadcrumbs" aria-label="<?php echo tH('nav_encuestas'); ?>">
    <a href="index.php"><?php echo t('nav_inicio'); ?></a><span class="crumb-sep">/</span><span class="current"><?php echo h($tituloPagina); ?></span>
  </nav>
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo h($error); ?></div><?php endif; ?>
  <?php if (!$identificado): ?>
    <h1 class="page-title"><?php echo t('enc_titulo'); ?></h1>
    <p class="page-lead narrow"><?php echo t('enc_intro'); ?></p>
    <section class="survey-entry-wrap" aria-labelledby="pulsera-title">
      <article class="hc-card survey-choice survey-choice-single">
            <div class="survey-entry-illustration"><svg class="wristband" viewBox="0 0 260 84" role="img" aria-label="Pulsera de hospitalización ilustrativa">
  <rect x="4" y="12" width="252" height="60" rx="4" class="band-bg"/>
  <path d="M12 12h40v60H12a8 8 0 0 1-8-8V20a8 8 0 0 1 8-8Z" class="band-blue"/>
  <path d="M208 12h40a8 8 0 0 1 8 8v44a8 8 0 0 1-8 8h-40Z" class="band-blue"/>
  <text x="28" y="48">HC</text>
  <text x="232" y="48">2026</text>
  <g class="barcode">
    <rect x="60" y="16" width="3" height="52"/><rect x="64" y="20" width="1.5" height="44"/>
    <rect x="68" y="20" width="3" height="44"/><rect x="73" y="16" width="1.5" height="52"/>
    <rect x="77" y="20" width="3" height="44"/><rect x="82" y="20" width="1.5" height="44"/>
    <rect x="86" y="16" width="3" height="52"/><rect x="91" y="20" width="1.5" height="44"/>
    <rect x="95" y="20" width="3" height="44"/><rect x="100" y="16" width="1.5" height="52"/>
    <rect x="104" y="20" width="3" height="44"/><rect x="109" y="20" width="1.5" height="44"/>
    <rect x="113" y="16" width="3" height="52"/><rect x="118" y="20" width="1.5" height="44"/>
    <rect x="122" y="20" width="3" height="44"/><rect x="127" y="16" width="1.5" height="52"/>
    <rect x="131" y="20" width="3" height="44"/><rect x="136" y="20" width="1.5" height="44"/>
    <rect x="140" y="16" width="3" height="52"/><rect x="145" y="20" width="1.5" height="44"/>
    <rect x="149" y="20" width="3" height="44"/><rect x="154" y="16" width="1.5" height="52"/>
    <rect x="158" y="20" width="3" height="44"/><rect x="163" y="20" width="1.5" height="44"/>
    <rect x="167" y="16" width="3" height="52"/><rect x="172" y="20" width="1.5" height="44"/>
    <rect x="176" y="20" width="3" height="44"/><rect x="181" y="16" width="1.5" height="52"/>
    <rect x="185" y="20" width="3" height="44"/><rect x="190" y="20" width="1.5" height="44"/>
    <rect x="194" y="16" width="3" height="52"/><rect x="199" y="20" width="1.5" height="44"/>
  </g>
  <text x="130" y="81" class="band-code">HCU-2026-004872-A</text>
</svg></div>
        <div><h2 id="pulsera-title"><?php echo t('enc_escanear'); ?></h2><p><?php echo t('enc_ayuda'); ?></p></div>
        <button class="btn-hc-primary survey-entry-button" id="iniciar-escaner" type="button"><?php echo t('enc_escanear'); ?></button>
        <div id="selector-camara" hidden>
          <label for="camara-elegida"><?php echo t('enc_camara'); ?></label>
          <select class="form-select" id="camara-elegida"><option value=""><?php echo t('enc_camara_auto'); ?></option></select>
        </div>
        <div class="encuestas-camara" id="camara-pulsera" hidden></div>
        <p id="mensaje-escaner" role="status" aria-live="polite"></p>
        <button class="btn-hc-secondary" id="detener-escaner" type="button" hidden><?php echo t('enc_detener'); ?></button>
        <form method="post" action="encuestas.php" id="formulario-escaner">
          <input type="hidden" name="accion" value="escanear">
          <input type="hidden" name="cedula" id="cedula-escaneada" value="">
        </form>
        <?php if ($configuracionEncuestas['acceso_prueba']): ?>
          <form method="post" action="encuestas.php">
            <input type="hidden" name="accion" value="prueba">
            <button class="btn-hc-secondary" type="submit"><?php echo t('enc_prueba'); ?></button>
          </form>
          <p><?php echo t('enc_prueba_nota'); ?></p>
        <?php endif; ?>
        <noscript><p><?php echo t('enc_camara_segura'); ?></p></noscript>
      </article>
    </section>
    <aside class="privacy-note">
      <svg class="icon icon-shield" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
      <div><h2><?php echo t('enc_anonima'); ?></h2><p><?php echo t('enc_anonima_txt'); ?></p></div>
    </aside>
    <script type="application/json" id="textos-escaner"><?php echo json_encode([
        'preparando' => t('enc_camara_preparando'), 'lista' => t('enc_camara_lista'),
        'leyendo' => t('enc_camara_leyendo'), 'permiso' => t('enc_camara_permiso'),
        'ausente' => t('enc_camara_ausente'), 'segura' => t('enc_camara_segura'),
        'biblioteca' => t('enc_camara_biblioteca'), 'camara' => t('enc_camara'),
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
    <script src="assets/vendor/quagga.min.js" defer></script>
    <script src="assets/js/encuestas-escaner.js" defer></script>
  <?php else: ?>
    <div class="surveys-dashboard-heading">
      <div class="surveys-title-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4"/><path d="m9 13 2 2 4-5"/></svg></div>
      <div><h1 class="page-title"><?php echo t('enc_disponibles'); ?></h1><p><?php echo t('enc_disponibles_intro'); ?></p></div>
    </div>
    <aside class="surveys-info-banner"><p><?php echo t('enc_disponibles_info'); ?></p></aside>
    <form method="get" action="encuestas.php" class="mb-4">
      <label class="form-label" for="categoria"><?php echo t('enc_categoria'); ?></label>
      <div class="encuestas-acciones">
        <select class="form-select w-auto" id="categoria" name="categoria">
          <option value="todas" <?php echo $filtro === 'todas' ? 'selected' : ''; ?>><?php echo t('enc_todas'); ?></option>
          <?php foreach ($categorias as $categoria): ?>
            <option value="<?php echo (int)$categoria['idCategoria']; ?>" <?php echo $filtro === (string)$categoria['idCategoria'] ? 'selected' : ''; ?>><?php echo h($categoria['nombreCategoria']); ?></option>
          <?php endforeach; ?>
          <option value="otras" <?php echo $filtro === 'otras' ? 'selected' : ''; ?>><?php echo t('enc_otras'); ?></option>
        </select>
        <button class="btn-hc-secondary" type="submit"><?php echo t('enc_filtrar'); ?></button>
      </div>
    </form>
    <section class="available-surveys-list" aria-label="<?php echo tH('enc_disponibles'); ?>">
      <?php foreach ($encuestas as $encuesta): ?>
        <article class="hc-card available-survey-card">
          <div class="available-survey-content">
            <div class="survey-card-topline">
              <span class="survey-status"><span aria-hidden="true">●</span> <?php echo t('enc_activa'); ?></span>
              <span class="survey-due"><?php echo $encuesta['fechaFin'] ? t('enc_vence') . ': ' . h($encuesta['fechaFin']) : t('enc_sin_vencimiento'); ?></span>
            </div>
            <h2><?php echo h($encuesta['titulo']); ?></h2><p><?php echo h($encuesta['descripcion']); ?></p>
            <div class="survey-metadata">
              <span><?php echo h($encuesta['nombreCategoria'] ?? t('enc_otras')); ?></span>
              <span><?php echo (int)$encuesta['cantidadPreguntas']; ?> <?php echo t('enc_preguntas'); ?></span>
              <span><?php echo t($encuesta['idioma'] === 'Ingles' ? 'opt_ingles' : 'opt_espanol'); ?></span>
            </div>
          </div>
          <a class="btn-hc-primary survey-answer-button" href="encuesta.php?id=<?php echo (int)$encuesta['idEncuesta']; ?>"><?php echo t('enc_responder'); ?></a>
        </article>
      <?php endforeach; ?>
      <?php if (!$encuestas && !$error): ?><p class="alert alert-info"><?php echo t('enc_sin_disponibles'); ?></p><?php endif; ?>
    </section>
    <form method="post" action="encuestas.php" class="surveys-session-actions">
      <input type="hidden" name="accion" value="cerrar">
      <button class="btn-hc-secondary" type="submit"><?php echo t('enc_cerrar'); ?></button>
    </form>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partes/encuestas-pie.php'; ?>
