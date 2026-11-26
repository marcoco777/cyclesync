<section class="grid-2">
  <article class="card">
    <h2>Configuraci?n de recordatorios</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=notifications.toggle')) ?>" class="form">
      <?= csrf_field() ?>
      <label class="check">
        <input type="checkbox" name="recordatorios_activos" value="1" <?= ((int)($user['recordatorios_activos'] ?? 0)===1)?'checked':'' ?>>
        Activar recordatorios por correo (simulados)
      </label>
      <button class="btn" type="submit">Guardar configuraci?n</button>
    </form>
    <p class="muted">Si est?n desactivados, no se generan notificaciones.</p>
  </article>
  <article class="card">
    <h2>Historial de notificaciones simuladas</h2>
    <?php if ($notifications): ?>
      <ul class="list">
        <?php foreach ($notifications as $n): ?>
          <li><strong><?= e($n['tipo']) ?></strong> - <?= e($n['estado']) ?><br><?= e($n['asunto']) ?><br><small class="muted"><?= e($n['creado_en']) ?></small></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">Sin notificaciones.</p><?php endif; ?>
  </article>
</section>
