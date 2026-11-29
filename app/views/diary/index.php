<section class="grid-2">
  <article class="card">
    <h2>Nueva entrada</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=diary.store')) ?>" class="form">
      <?= csrf_field() ?>
      <label>Fecha<input type="date" name="fecha" required value="<?= e(date('Y-m-d')) ?>"></label>
      <label>Estado de ánimo<input type="text" name="estado_animo" required placeholder="Ej. estable, sensible"></label>
      <label>Emoción<input type="text" name="emocion" required placeholder="Ej. calma, ansiedad"></label>
      <label>Nota<textarea name="nota" rows="4"></textarea></label>
      <button class="btn" type="submit">Guardar entrada</button>
    </form>
  </article>
  <article class="card">
    <h2>Mis entradas</h2>
    <?php if ($entries): ?>
      <ul class="list">
      <?php foreach ($entries as $eRow): ?>
        <li><strong><?= e($eRow['fecha']) ?></strong> — <?= e($eRow['estado_animo']) ?> / <?= e($eRow['emocion']) ?><br><span class="muted"><?= e($eRow['nota'] ?? '') ?></span></li>
      <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">No hay entradas. Tu diario es privado por cuenta.</p><?php endif; ?>
  </article>
</section>
