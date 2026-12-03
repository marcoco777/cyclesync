<section class="card narrow auth-card">
  <p class="eyebrow">Bienvenida de nuevo</p>
  <h2>Iniciar sesión</h2>
  <p class="muted">Tu espacio de calma te está esperando.</p>
  <form method="post" action="<?= e(base_url('/index.php?action=login')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Correo
      <input type="email" name="correo" required autocomplete="email">
    </label>
    <label>Contraseña
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn btn-block" type="submit">Ingresar</button>
  </form>
</section>
