<?php
$user = Auth::user();
$flashes = get_flash();
$currentPage = $_GET['page'] ?? 'home';
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="CycleSync+ te acompaña a registrar y comprender tu ciclo menstrual, síntomas y emociones en un espacio privado y cálido.">
  <title><?= e(($title ?? 'CycleSync+') . ' | CycleSync+') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,900&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('/assets/css/app.css')) ?>">
</head>
<body class="page-<?= e($currentPage) ?>">
  <a class="skip-link" href="#main-content">Saltar al contenido</a>
  <header class="topbar">
    <div class="container nav-wrap">
      <a class="brand" href="<?= e(base_url('/index.php')) ?>"><span class="brand-mark" aria-hidden="true">✿</span>CycleSync+</a>
      <nav class="nav">
        <?php if ($user): ?>
          <a href="<?= e(base_url('/index.php?page=dashboard')) ?>"<?= $currentPage === 'dashboard' ? ' class="active" aria-current="page"' : '' ?>>Dashboard</a>
          <a href="<?= e(base_url('/index.php?page=cycles')) ?>"<?= $currentPage === 'cycles' ? ' class="active" aria-current="page"' : '' ?>>Ciclos</a>
          <a href="<?= e(base_url('/index.php?page=diary')) ?>"<?= $currentPage === 'diary' ? ' class="active" aria-current="page"' : '' ?>>Diario</a>
          <a href="<?= e(base_url('/index.php?page=recommendations')) ?>"<?= $currentPage === 'recommendations' ? ' class="active" aria-current="page"' : '' ?>>Recomendaciones</a>
          <a href="<?= e(base_url('/index.php?page=notifications')) ?>"<?= $currentPage === 'notifications' ? ' class="active" aria-current="page"' : '' ?>>Notificaciones</a>
          <a href="<?= e(base_url('/index.php?page=account')) ?>"<?= $currentPage === 'account' ? ' class="active" aria-current="page"' : '' ?>>Mi cuenta</a>
          <form method="post" action="<?= e(base_url('/index.php?action=logout')) ?>" class="inline-form" id="logout-form">
            <?= csrf_field() ?>
            <button type="submit" class="link-btn">Salir</button>
          </form>
        <?php else: ?>
          <a href="<?= e(base_url('/index.php?page=login')) ?>"<?= $currentPage === 'login' ? ' class="active" aria-current="page"' : '' ?>>Iniciar sesión</a>
          <a href="<?= e(base_url('/index.php?page=register')) ?>"<?= $currentPage === 'register' ? ' class="active" aria-current="page"' : '' ?>>Crear cuenta</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container" id="main-content">
    <?php if (Database::isDemo()): ?>
      <div class="alert alert-error">Modo demo activo: no se usa MySQL y los datos no se guardan de forma permanente.</div>
    <?php endif; ?>
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?php require $viewFile; ?>
  </main>
  <footer class="footer container">
    <small>CycleSync+ no sustituye valoración médica. Predicciones aproximadas.</small>
  </footer>
  <?php if ($user): ?>
  <dialog id="logout-dialog" class="confirm-dialog" aria-labelledby="logout-dialog-title">
    <h2 id="logout-dialog-title">¿Cerrar sesión?</h2>
    <p>¿Seguro que quieres salir de tu cuenta?</p>
    <div class="actions">
      <button type="button" class="btn btn-secondary" data-close-dialog>Cancelar</button>
      <button type="button" class="btn btn-danger" id="logout-confirm">Salir</button>
    </div>
  </dialog>
  <?php endif; ?>
  <script src="<?= e(base_url('/assets/js/app.js')) ?>"></script>
</body>
</html>
