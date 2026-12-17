<!doctype html>
<html lang="<?php echo h($idiomaActual); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Acceso a encuestas de satisfacción del Hospital de Clínicas">
  <title><?php echo h($tituloPagina); ?> | Hospital de Clínicas</title>
  <link rel="stylesheet" href="assets/vendor/bootstrap-fallback.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/componentes.css">
  <link rel="stylesheet" href="assets/css/paginas.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/encuestas.css">
</head>
<body>
  <div class="site-shell">
<header class="site-header">
<div class="hc-topbar">
<div class="hc-container topbar-inner">
<nav aria-label="Redes sociales del Hospital de Clínicas" class="topbar-social">
<a aria-label="Hospital de Clínicas en X" class="social-link" href="https://x.com/hcmquintela" rel="noopener noreferrer" target="_blank">
<svg aria-hidden="true" viewbox="0 0 24 24"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.847h-7.406l-5.8-7.584-6.638 7.584H.474l8.494-9.71L0 1.153h7.594l5.243 6.932 6.064-6.932Zm-1.292 19.458h2.039L6.486 3.24H4.298L17.61 20.611Z"></path></svg>
</a>
<a aria-label="Hospital de Clínicas en YouTube" class="social-link" href="https://www.youtube.com/user/CETECIHCURUGUAY" rel="noopener noreferrer" target="_blank">
<svg aria-hidden="true" viewbox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"></path></svg>
</a>
<a aria-label="Hospital de Clínicas en Instagram" class="social-link" href="https://www.instagram.com/clinicas_uy" rel="noopener noreferrer" target="_blank">
<svg aria-hidden="true" viewbox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.849.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.265.058-1.644.07-4.849.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069ZM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.981C15.668.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-10.405a1.44 1.44 0 1 1-2.881 0 1.44 1.44 0 0 1 2.881 0Z"></path></svg>
</a>
</nav>
<div aria-label="Datos de contacto del Hospital de Clínicas" class="topbar-contact">
<span class="topbar-contact-item topbar-idioma">
          <a href="<?php echo linkIdioma($idiomaActual); ?>" aria-label="<?php echo t('selector_idioma'); ?>">
            <?php echo $idiomaActual === 'es' ? 'EN' : 'ES'; ?>
          </a>
        </span>
        <span class="topbar-contact-item topbar-phones">
<svg aria-hidden="true" class="topbar-icon" viewbox="0 0 24 24"><path d="M6.62 10.79a15.46 15.46 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2Z"></path></svg>
<a href="tel:1953">1953</a><span aria-hidden="true">/</span><a href="tel:08001953">08001953</a>
</span>
<a class="topbar-contact-item topbar-email" href="mailto:atencionalusuario@hc.edu.uy">
<svg aria-hidden="true" class="topbar-icon" viewbox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"></path></svg>
<span>atencionalusuario@hc.edu.uy</span>
</a>
</div>
</div>
</div>
<div class="hc-container header-inner">
<a aria-label="Ir al inicio" class="brand" href="index.php">
<img alt="Hospital de Clínicas Dr. Manuel Quintela" src="assets/img/Logo_HC_700.png"/>
</a>
<nav aria-label="Navegación principal" class="desktop-nav"><a class="nav-link-hc" href="index.php"><?php echo t('nav_inicio'); ?></a><a class="nav-link-hc" href="documentos.php"><?php echo t('nav_documentos'); ?></a><a class="nav-link-hc active" href="encuestas.php"><?php echo t('nav_encuestas'); ?></a></nav>
<details class="mobile-menu">
<summary aria-label="<?php echo t('abrir_menu'); ?>"><svg aria-hidden="true" class="menu-icon" viewbox="0 0 24 24"><line x1="3" x2="21" y1="6" y2="6"></line><line x1="3" x2="21" y1="12" y2="12"></line><line x1="3" x2="21" y1="18" y2="18"></line></svg></summary>
<nav aria-label="Navegación móvil" class="mobile-nav"><a class="mobile-nav-link" href="index.php"><?php echo t('nav_inicio'); ?></a><a class="mobile-nav-link" href="documentos.php"><?php echo t('nav_documentos'); ?></a><a class="mobile-nav-link active" href="encuestas.php"><?php echo t('nav_encuestas'); ?></a></nav>
</details>
</div>
</header>
<div class="site-main">
