<section class="card narrow">
  <h2>Iniciar sesi?n</h2>
  <form method="post" action="<?= e(base_url('/index.php?action=login')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Correo
      <input type="email" name="correo" required>
    </label>
    <label>Contrase?a
      <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Ingresar</button>
  </form>
</section>
