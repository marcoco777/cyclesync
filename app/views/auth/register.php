<section class="card narrow auth-card">
  <p class="eyebrow">Empieza tu camino</p>
  <h2>Crear cuenta</h2>
  <p class="muted">Un espacio privado para conocer tu ciclo y acompañar tus emociones.</p>
  <form method="post" action="<?= e(base_url('/index.php?action=register')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Nombre
      <input type="text" name="nombre" required value="<?= e((string)old('nombre')) ?>" autocomplete="name">
    </label>
    <label>Correo
      <input type="email" name="correo" required value="<?= e((string)old('correo')) ?>" autocomplete="email">
    </label>
    <label>Edad (opcional)
      <input type="number" name="edad" min="10" max="99" value="<?= e((string)old('edad')) ?>">
    </label>
    <label>Contraseña
      <input type="password" name="password" required minlength="8" autocomplete="new-password">
    </label>
    <label>Confirmar contraseña
      <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
    </label>
    <button class="btn btn-block" type="submit">Registrarme</button>
  </form>
</section>
