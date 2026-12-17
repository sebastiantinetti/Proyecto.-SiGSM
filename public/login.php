<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../datos/Administrativo.php';
require_once __DIR__ . '/../app/idioma.php';

session_start();

$error = '';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['contrasena'] ?? '';

    if ($correo === '' || $clave === '') {
        $error = t('login_error_vacio');
    } else {
        $admin = Administrativo::buscarPorCorreo($conexion, $correo);

        if ($admin && $admin['estadoUsuario'] === 'Activo'
            && password_verify($clave, $admin['contrasenaHash'])) {
            // Login correcto
            session_regenerate_id(true);
            $_SESSION['idAdministrativo'] = $admin['idAdministrativo'];
            $_SESSION['correo'] = $admin['correoElectronico'];
            $_SESSION['cargo'] = $admin['cargo'];
            header('Location: panel.php');
            exit;
        }
        $error = t('login_error_mal');
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Acceso de administración del Espacio para el Paciente del Hospital de Clínicas">
  <title><?php echo tH('login_titulo'); ?> | Hospital de Clínicas</title>
  <link rel="stylesheet" href="assets/vendor/bootstrap-fallback.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/componentes.css">
  <link rel="stylesheet" href="assets/css/paginas.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body class="admin-access-page">
  <div class="site-shell">
    <header class="site-header">
  <div class="hc-topbar">
    <div class="hc-container topbar-inner">
      <nav class="topbar-social" aria-label="<?php echo tH('redes_sociales'); ?>">
        <a class="social-link" href="https://x.com/hcmquintela" target="_blank" rel="noopener noreferrer" aria-label="Hospital de Clínicas en X">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.847h-7.406l-5.8-7.584-6.638 7.584H.474l8.494-9.71L0 1.153h7.594l5.243 6.932 6.064-6.932Zm-1.292 19.458h2.039L6.486 3.24H4.298L17.61 20.611Z"/></svg>
        </a>
        <a class="social-link" href="https://www.youtube.com/user/CETECIHCURUGUAY" target="_blank" rel="noopener noreferrer" aria-label="Hospital de Clínicas en YouTube">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0 3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
        <a class="social-link" href="https://www.instagram.com/clinicas_uy" target="_blank" rel="noopener noreferrer" aria-label="Hospital de Clínicas en Instagram">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.849.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.265.058-1.644.07-4.849.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.948.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069ZM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.981C15.668.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-10.405a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z"/></svg>
        </a>
      </nav>
      <div class="topbar-contact" aria-label="<?php echo tH('datos_contacto'); ?>">
        <span class="topbar-contact-item topbar-idioma">
          <a href="<?php echo h(linkIdioma($idiomaActual)); ?>" aria-label="<?php echo tH('selector_idioma'); ?>">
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
    <nav class="desktop-nav" aria-label="<?php echo tH('nav_principal'); ?>"><a class="nav-link-hc" href="index.php"><?php echo t('nav_inicio'); ?></a><a class="nav-link-hc" href="documentos.php"><?php echo t('nav_documentos'); ?></a><a class="nav-link-hc" href="encuestas.php"><?php echo t('nav_encuestas'); ?></a></nav>
    <details class="mobile-menu">
      <summary aria-label="<?php echo tH('abrir_menu'); ?>"><svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></summary>
      <nav class="mobile-nav" aria-label="<?php echo tH('nav_movil'); ?>"><a class="mobile-nav-link" href="index.php"><?php echo t('nav_inicio'); ?></a><a class="mobile-nav-link" href="documentos.php"><?php echo t('nav_documentos'); ?></a><a class="mobile-nav-link" href="encuestas.php"><?php echo t('nav_encuestas'); ?></a></nav>
    </details>
  </div>
</header>
    <div class="site-main">
      <main class="admin-access-main">
        <section class="admin-access-section" aria-labelledby="admin-access-title">
          <div class="hc-container">
            <header class="admin-access-heading">
              <h1 id="admin-access-title"><?php echo t('login_titulo'); ?></h1>
            </header>

            <div class="admin-login-area">
              <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
              <?php endif; ?>

              <form class="admin-login-form" action="login.php" method="post">
                <div class="admin-form-field">
                  <label class="visually-hidden" for="admin-correo"><?php echo t('login_correo'); ?></label>
                  <div class="admin-input-group">
                    <span class="admin-input-addon" aria-hidden="true">
                      <svg viewBox="0 0 24 24"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <input class="form-control admin-form-control" id="admin-correo" name="correo" type="email" placeholder="<?php echo t('login_correo'); ?>" autocomplete="username" required>
                  </div>
                </div>

                <div class="admin-form-field">
                  <label class="visually-hidden" for="admin-contrasena"><?php echo t('login_contrasena'); ?></label>
                  <div class="admin-input-group">
                    <span class="admin-input-addon" aria-hidden="true">
                      <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="1"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    </span>
                    <input class="form-control admin-form-control" id="admin-contrasena" name="contrasena" type="password" placeholder="<?php echo t('login_contrasena'); ?>" autocomplete="current-password" required>
                  </div>
                </div>

                <button class="btn admin-login-button" type="submit"><?php echo t('login_boton'); ?></button>
              </form>
            </div>
          </div>
        </section>
      </main>
    </div>
    <footer class="site-footer">
  <div class="hc-container footer-grid">
    <section><h2><?php echo tH('footer_navegacion'); ?></h2><div class="footer-links"><a href="index.php"><?php echo t('nav_inicio'); ?></a><a href="documentos.php"><?php echo t('nav_documentos'); ?></a><a href="encuestas.php"><?php echo t('nav_encuestas'); ?></a><a href="preguntas-frecuentes.php"><?php echo t('footer_pf'); ?></a></div></section>
    <section><h2><?php echo tH('footer_contacto'); ?></h2><div class="footer-contact"><a href="tel:1953">(598) 1953</a><a href="tel:08001953">08001953</a><a href="mailto:atencionalusuario@hc.edu.uy">atencionalusuario@hc.edu.uy</a></div></section>
    <section><h2><?php echo tH('footer_legal'); ?></h2><a class="footer-legal" href="https://hc.edu.uy/images/Pol%C3%ADtica_de_privacidad_HC.pdf" target="_blank" rel="noopener noreferrer"><?php echo t('footer_privacidad'); ?></a></section>
  </div>
  <div class="footer-bottom">
    <p class="footer-meta-links">
      <a href="https://www.fmed.edu.uy/" target="_blank" rel="noopener noreferrer"><?php echo t('footer_fmed'); ?></a>
      <span aria-hidden="true">-</span>
      <a href="https://udelar.edu.uy/" target="_blank" rel="noopener noreferrer"><?php echo t('footer_udelar'); ?></a>
      <a href="https://hc.edu.uy/images/Pol%C3%ADtica_de_privacidad_HC.pdf" target="_blank" rel="noopener noreferrer"><?php echo t('footer_privacidad'); ?></a>
      <a href="login.php"><?php echo t('footer_acceso_admin'); ?></a>
    </p>
    <p><?php echo t('footer_derechos'); ?></p>
  </div>
</footer>
  </div>
</body>
</html>
