<section class="page-head">
  <p class="eyebrow">Recordatorios</p>
  <h1>Tu ciclo, a tiempo ⏰</h1>
  <p class="muted">Elige si quieres recibir recordatorios por correo. Tú tienes el control.</p>
</section>

<section class="grid-2">
  <article class="card">
    <h2>Configuración de recordatorios</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=notifications.toggle')) ?>" class="form">
      <?= csrf_field() ?>
      <label class="switch">
        <input type="checkbox" name="recordatorios_activos" value="1" <?= ((int)($user['recordatorios_activos'] ?? 0)===1)?'checked':'' ?>>
        <span class="switch-track" aria-hidden="true"></span>
        <span>Activar recordatorios por correo (simulados)</span>
      </label>
      <button class="btn" type="submit">Guardar configuración</button>
    </form>
    <p class="note">Si están desactivados, no se generan notificaciones.</p>
  </article>
  <article class="card">
    <h2>Historial de notificaciones simuladas</h2>
    <?php if ($notifications): ?>
      <ul class="list">
        <?php foreach ($notifications as $n): ?>
          <li class="notification-item">
            <strong><?= e($n['tipo']) ?></strong>
            <span class="notification-meta"><?= e($n['estado']) ?> · <?= e($n['creado_en']) ?></span>
            <span><?= e($n['asunto']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <div class="empty-state">
        <span class="empty-emoji">🔔</span>
        <p>Sin notificaciones por ahora. Cuando actives tus recordatorios, aparecerán aquí.</p>
      </div>
    <?php endif; ?>
  </article>
</section>
