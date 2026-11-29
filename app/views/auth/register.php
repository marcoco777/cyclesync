<section class="card narrow">
  <h2>Crear cuenta</h2>
  <form method="post" action="<?= e(base_url('/index.php?action=register')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Nombre
      <input type="text" name="nombre" required value="<?= e((string)old('nombre')) ?>">
    </label>
    <label>Correo
      <input type="email" name="correo" required value="<?= e((string)old('correo')) ?>">
    </label>
    <label>Edad (opcional)
      <input type="number" name="edad" min="10" max="99" value="<?= e((string)old('edad')) ?>">
    </label>
    <label>Contraseña
      <input type="password" name="password" required minlength="8">
    </label>
    <label>Confirmar contraseña
      <input type="password" name="password_confirmation" required minlength="8">
    </label>
    <button class="btn" type="submit">Registrarme</button>
  </form>
</section>
