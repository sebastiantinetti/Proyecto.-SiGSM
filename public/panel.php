<?php
// Panel de administracion (protegido por sesion).
require_once __DIR__ . '/../app/sesion.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/idioma.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo tH('panel_titulo'); ?> | Hospital de Clínicas</title>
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
            <p class="hero-kicker"><?php echo t('panel_kicker'); ?></p>
            <h1><?php echo t('panel_titulo'); ?></h1>
            <p><?php echo t('panel_sesion'); ?> <strong><?php echo h($_SESSION['correo']); ?></strong>
               (<?php echo h($_SESSION['cargo'] ?? ''); ?>)</p>
          </div>
        </section>

        <div class="hc-container content-home">
          <div class="feature-grid">
            <article class="hc-card feature-card">
              <div class="feature-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              </div>
              <div>
                <h2><?php echo t('docadm_titulo'); ?></h2>
                <p><?php echo t('panel_docs_txt'); ?></p>
              </div>
              <div class="feature-action">
                <a class="btn-hc-primary" href="documentos-admin.php"><?php echo t('panel_docs_boton'); ?></a>
              </div>
            </article>

            <article class="hc-card feature-card">
              <div class="feature-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg>
              </div>
              <div>
                <h2><?php echo t('panel_enc_titulo'); ?></h2>
                <p><?php echo t('panel_enc_txt'); ?></p>
              </div>
              <div class="feature-action">
                <a class="btn-hc-primary" href="encuestas-admin.php"><?php echo t('panel_enc_boton'); ?></a>
              </div>
            </article>

            

            <article class="hc-card feature-card">
              <div class="feature-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
              </div>
              <div>
                <h2><?php echo t('panel_cat_titulo'); ?></h2>
                <p><?php echo t('panel_cat_txt'); ?></p>
              </div>
              <div class="feature-action">
                <a class="btn-hc-primary" href="categorias-admin.php"><?php echo t('panel_cat_boton'); ?></a>
              </div>
            </article>

            <article class="hc-card feature-card">
              <div class="feature-icon">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6l9 6 9-6M3 6v12l9 6 9-6V6l-9-6-9 6z"/></svg>
              </div>
              <div>
                <h2><?php echo t('panel_esp_titulo'); ?></h2>
                <p><?php echo t('panel_esp_txt'); ?></p>
              </div>
              <div class="feature-action">
                <a class="btn-hc-primary" href="especializaciones-admin.php"><?php echo t('panel_esp_boton'); ?></a>
              </div>
            </article>
          </div>

          <a class="btn-hc-secondary" href="logout.php"><?php echo t('panel_salir'); ?></a>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
