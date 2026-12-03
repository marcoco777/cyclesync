<section class="page-head">
  <p class="eyebrow">Mi cuenta</p>
  <h1>Tu espacio, tus reglas 🔐</h1>
  <p class="muted">Tus datos son sensibles y privados. Aquí decides qué conservar y qué eliminar.</p>
</section>

<section class="card">
  <h2>Mi cuenta y privacidad</h2>
  <p class="muted">Conservamos tus registros mientras tu cuenta esté activa. No hay borrado automático. Puedes eliminar tus datos cuando quieras (SP-04).</p>
  <div class="chip-row">
    <span class="chip chip-lavender">Cuenta: <?= e(Auth::user()['correo'] ?? '') ?></span>
  </div>
</section>

<section class="grid-2">
  <article class="card danger-card">
    <h3>Eliminar solo mis registros</h3>
    <p>Borra ciclos, síntomas, diario emocional, predicciones, recomendaciones personales, notificaciones y formulario inicial. Tu cuenta seguirá activa y podrás volver a registrar datos.</p>
    <form method="post" action="<?= e(base_url('/index.php?action=account.delete-data')) ?>" onsubmit="return confirm('¿Eliminar todos tus registros? Esta acción no se puede deshacer.');">
      <?= csrf_field() ?>
      <button class="btn btn-danger" type="submit">Eliminar mis registros</button>
    </form>
  </article>
  <article class="card danger-card">
    <h3>Eliminar mi cuenta</h3>
    <p>Borra todos tus registros y cierra tu cuenta de forma definitiva. No podrás recuperarla.</p>
    <form method="post" action="<?= e(base_url('/index.php?action=account.delete-account')) ?>" onsubmit="return confirm('¿Eliminar tu cuenta y todos tus datos? Esta acción no se puede deshacer.');">
      <?= csrf_field() ?>
      <button class="btn btn-danger" type="submit">Eliminar mi cuenta</button>
    </form>
  </article>
</section>
