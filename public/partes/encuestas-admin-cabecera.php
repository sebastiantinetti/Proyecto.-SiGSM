<!doctype html>
<html lang="<?php echo h($idiomaActual); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <div class="site-main">
      <main>
        <section class="hero">
          <div class="hc-container">
            <p class="hero-kicker"><?php echo t('admin_kicker'); ?></p>
            <h1><?php echo h($tituloPagina); ?></h1>
          </div>
        </section>
        <div class="hc-container content-home">
