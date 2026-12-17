<?php
require_once __DIR__ . '/../app/idioma.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Espacio para el Paciente del Hospital de Clínicas">
  <title>Espacio para el Paciente | Hospital de Clínicas</title>
  <link rel="stylesheet" href="assets/vendor/bootstrap-fallback.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/componentes.css">
  <link rel="stylesheet" href="assets/css/paginas.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body class="">
  <div class="site-shell">
    <header class="site-header">
  <div class="hc-topbar">
    <div class="hc-container topbar-inner">
      <nav class="topbar-social" aria-label="<?php echo t('redes_sociales'); ?>">
        <a class="social-link" href="https://x.com/hcmquintela" target="_blank" rel="noopener noreferrer" aria-label="Hospital de Clínicas en X">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.847h-7.406l-5.8-7.584-6.638 7.584H.474l8.494-9.71L0 1.153h7.594l5.243 6.932 6.064-6.932Zm-1.292 19.458h2.039L6.486 3.24H4.298L17.61 20.611Z"/></svg>
        </a>
        <a class="social-link" href="https://www.youtube.com/user/CETECIHCURUGUAY" target="_blank" rel="noopener noreferrer" aria-label="Hospital de Clínicas en YouTube">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
        <a class="social-link" href="https://www.instagram.com/clinicas_uy" target="_blank" rel="noopener noreferrer" aria-label="Hospital de Clínicas en Instagram">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.849.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.265.058-1.644.07-4.849.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069ZM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.981C15.668.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-10.405a1.44 1.44 0 1 1-2.881 0 1.44 1.44 0 0 1 2.881 0Z"/></svg>
        </a>
      </nav>
      <div class="topbar-contact" aria-label="<?php echo t('datos_contacto'); ?>">
        <span class="topbar-contact-item topbar-idioma">
          <a href="<?php echo linkIdioma($idiomaActual); ?>" aria-label="<?php echo t('selector_idioma'); ?>">
            <?php echo $idiomaActual === 'es' ? 'EN' : 'ES'; ?>
          </a>
        </span>
        <span class="topbar-contact-item topbar-phones">
          <svg class="topbar-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79a15.46 15.46 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2Z"/></svg>
          <a href="tel:1953">1953</a><span aria-hidden="true">/</span><a href="tel:08001953">08001953</a>
        </span>
        <a class="topbar-contact-item topbar-email" href="mailto:atencionalusuario@hc.edu.uy">
          <svg class="topbar-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>
          <span>atencionalusuario@hc.edu.uy</span>
        </a>
      </div>
    </div>
  </div>
  <div class="hc-container header-inner">
    <a class="brand" href="index.php" aria-label="Ir al inicio">
      <img src="assets/img/Logo_HC_700.png" alt="Hospital de Clínicas Dr. Manuel Quintela">
    </a>
    <nav class="desktop-nav" aria-label="<?php echo t('nav_principal'); ?>"><a class="nav-link-hc active" href="index.php"><?php echo t('nav_inicio'); ?></a><a class="nav-link-hc" href="documentos.php"><?php echo t('nav_documentos'); ?></a><a class="nav-link-hc" href="encuestas.php"><?php echo t('nav_encuestas'); ?></a></nav>
    <details class="mobile-menu">
      <summary aria-label="<?php echo t('abrir_menu'); ?>"><svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></summary>
      <nav class="mobile-nav" aria-label="<?php echo t('nav_movil'); ?>"><a class="mobile-nav-link active" href="index.php"><?php echo t('nav_inicio'); ?></a><a class="mobile-nav-link" href="documentos.php"><?php echo t('nav_documentos'); ?></a><a class="mobile-nav-link" href="encuestas.php"><?php echo t('nav_encuestas'); ?></a></nav>
    </details>
  </div>
</header>
    <div class="site-main"><main>
<section class="hero"><div class="hc-container"><p class="hero-kicker">Hospital de Clínicas · Universidad de la República</p><h1><?php echo t('home_titulo'); ?></h1><p><?php echo t('home_intro'); ?></p></div></section>
<div class="hc-container content-home">
  <section class="feature-grid" aria-label="Servicios disponibles">
    <article class="hc-card feature-card"><div class="feature-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><div><h2><?php echo t('home_docs_titulo'); ?></h2><p><?php echo t('home_docs_texto'); ?></p></div><ul><li><?php echo t('home_docs_li1'); ?></li><li><?php echo t('home_docs_li2'); ?></li><li><?php echo t('home_docs_li3'); ?></li></ul><div class="feature-action"><a class="btn-hc-primary" href="documentos.php"><?php echo t('home_docs_boton'); ?> <svg class="icon icon-arrow" viewBox="0 0 24 24" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a></div></article>
    <article class="hc-card feature-card"><div class="feature-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg></div><div><h2><?php echo t('home_enc_titulo'); ?></h2><p><?php echo t('home_enc_texto'); ?></p></div><ul><li><?php echo t('home_enc_li1'); ?></li><li><?php echo t('home_enc_li2'); ?></li><li><?php echo t('home_enc_li3'); ?></li></ul><div class="feature-action"><a class="btn-hc-primary" href="encuestas.php"><?php echo t('home_enc_boton'); ?> <svg class="icon icon-arrow" viewBox="0 0 24 24" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a></div></article>
  </section>
  <hr class="section-divider">
  <section class="faq-preview"><div class="section-heading"><h2><?php echo t('home_faq_titulo'); ?></h2><a class="btn-hc-secondary btn-small" href="preguntas-frecuentes.php"><?php echo t('home_faq_ver'); ?></a></div><div class="faq-list"><details class="faq-item"><summary><span><?php echo t('faq_home_p1'); ?></span><span class="chevron" aria-hidden="true"></span></summary><div class="faq-answer"><p><?php echo t('faq_home_r1'); ?></p></div></details><details class="faq-item"><summary><span><?php echo t('faq_home_p2'); ?></span><span class="chevron" aria-hidden="true"></span></summary><div class="faq-answer"><p><?php echo t('faq_home_r2'); ?></p></div></details><details class="faq-item"><summary><span><?php echo t('faq_home_p3'); ?></span><span class="chevron" aria-hidden="true"></span></summary><div class="faq-answer"><p><?php echo t('faq_home_r3'); ?></p></div></details></div></section>
</div></main></div>
    <footer class="site-footer">
  <div class="hc-container footer-grid">
    <section><h2><?php echo t('footer_navegacion'); ?></h2><div class="footer-links"><a href="index.php"><?php echo t('nav_inicio'); ?></a><a href="documentos.php"><?php echo t('nav_documentos'); ?></a><a href="encuestas.php"><?php echo t('nav_encuestas'); ?></a><a href="preguntas-frecuentes.php">Preguntas frecuentes</a></div></section>
    <section><h2><?php echo t('footer_contacto'); ?></h2><div class="footer-contact"><a href="tel:1953"><svg class="icon icon-contact" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.68 12 19.79 19.79 0 0 1 1.61 3.5 2 2 0 0 1 3.59 1.34h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.87a16 16 0 0 0 6.08 6.08l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.72 16.92z"/></svg> (598) 1953</a><a href="tel:08001953"><svg class="icon icon-contact" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.68 12 19.79 19.79 0 0 1 1.61 3.5 2 2 0 0 1 3.59 1.34h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.87a16 16 0 0 0 6.08 6.08l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.72 16.92z"/></svg> 08001953</a><a href="mailto:atencionalusuario@hc.edu.uy"><svg class="icon icon-contact" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg> atencionalusuario@hc.edu.uy</a></div></section>
    <section><h2><?php echo t('footer_legal'); ?></h2><a class="footer-legal" href="https://hc.edu.uy/images/Pol%C3%ADtica_de_privacidad_HC.pdf" target="_blank" rel="noopener noreferrer"><?php echo t('footer_privacidad'); ?></a></section>
  </div>
  <div class="footer-bottom">
    <p class="footer-meta-links">
      <a href="https://www.fmed.edu.uy/" target="_blank" rel="noopener noreferrer"><?php echo t('footer_fmed'); ?></a>
      <span aria-hidden="true">-</span>
      <a href="https://udelar.edu.uy/" target="_blank" rel="noopener noreferrer"><?php echo t('footer_udelar'); ?></a>
      <a href="https://hc.edu.uy/images/Pol%C3%ADtica_de_privacidad_HC.pdf" target="_blank" rel="noopener noreferrer"><?php echo t('footer_privacidad'); ?></a>
      <a href="login.php"><?php echo t('footer_acceso_admin'); ?></a>
    </p>
    <p>© 2026 Hospital de Clínicas Todos los derechos registrados. Desarrollado por Ton Software Team</p>
  </div>
</footer>
  </div>
</body>
</html>
