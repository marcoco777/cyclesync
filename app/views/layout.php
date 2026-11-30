<?php
$user = Auth::user();
$flashes = get_flash();
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(($title ?? 'CycleSync+') . ' | CycleSync+') ?></title>
  <link rel="stylesheet" href="<?= e(base_url('/assets/css/app.css')) ?>">
</head>
<body>
  <header class="topbar">
    <div class="container nav-wrap">
      <a class="brand" href="<?= e(base_url('/index.php')) ?>">CycleSync+</a>
      <nav class="nav">
        <?php if ($user): ?>
          <a href="<?= e(base_url('/index.php?page=dashboard')) ?>">Dashboard</a>
          <a href="<?= e(base_url('/index.php?page=onboarding')) ?>">Formulario inicial</a>
          <a href="<?= e(base_url('/index.php?page=cycles')) ?>">Ciclos</a>
          <a href="<?= e(base_url('/index.php?page=diary')) ?>">Diario</a>
          <a href="<?= e(base_url('/index.php?page=recommendations')) ?>">Recomendaciones</a>
          <a href="<?= e(base_url('/index.php?page=notifications')) ?>">Notificaciones</a>
          <a href="<?= e(base_url('/index.php?page=account')) ?>">Mi cuenta</a>
          <form method="post" action="<?= e(base_url('/index.php?action=logout')) ?>" class="inline-form">
            <?= csrf_field() ?>
            <button type="submit" class="link-btn">Salir</button>
          </form>
        <?php else: ?>
          <a href="<?= e(base_url('/index.php?page=login')) ?>">Iniciar sesión</a>
          <a href="<?= e(base_url('/index.php?page=register')) ?>">Crear cuenta</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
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
  <script src="<?= e(base_url('/assets/js/app.js')) ?>"></script>
</body>
</html>
