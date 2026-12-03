<section class="grid-2">
  <article class="card">
    <h2>Nueva entrada</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=diary.store')) ?>" class="form">
      <?= csrf_field() ?>
      <label>Fecha<input type="date" name="fecha" max="<?= e(date('Y-m-d')) ?>" required value="<?= e(date('Y-m-d')) ?>"></label>
      <label>Estado de ánimo
        <select name="estado_animo" required>
          <option value="">Selecciona un estado</option>
          <?php foreach (MoodOptions::all() as $mood): ?>
            <option value="<?= e($mood) ?>"><?= e($mood) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Emoción<input type="text" name="emocion" required placeholder="Ej. calma, preocupación, entusiasmo"></label>
      <label>Nota<textarea name="nota" rows="4"></textarea></label>
      <button class="btn" type="submit">Guardar entrada</button>
    </form>
  </article>
  <article class="card">
    <h2>Mis entradas</h2>
    <?php if ($entries): ?>
      <p class="muted">Haz clic en la fecha para ver la entrada.</p>
      <ul class="list diary-list">
      <?php foreach ($entries as $eRow): ?>
        <li class="diary-entry">
          <details>
            <summary class="diary-summary">
              <strong><?= e($eRow['fecha']) ?></strong>
              <span class="muted">— <?= e($eRow['estado_animo']) ?> / <?= e($eRow['emocion']) ?></span>
            </summary>
            <div class="diary-note"><?= e(trim((string)($eRow['nota'] ?? '')) !== '' ? (string)$eRow['nota'] : 'Sin nota.') ?></div>
          </details>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">No hay entradas. Tu diario es privado por cuenta.</p><?php endif; ?>
  </article>
</section>
