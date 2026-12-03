<?php
$moodEmoji = static function (string $mood): string {
    $map = [
        'Agradecida' => '🙏', 'Alegre' => '😊', 'Ansiosa' => '😟', 'Cansada' => '😴',
        'Con niebla mental' => '🌫️', 'Enojada' => '😠', 'Irritable' => '🌶️', 'Motivada' => '✨',
        'Neutral' => '😐', 'Sensible' => '🥺', 'Tranquila' => '🌿', 'Triste' => '💧',
    ];
    return $map[$mood] ?? '🌸';
};
?>
<section class="page-head">
  <p class="eyebrow">Diario emocional</p>
  <h1>Un refugio para tus emociones 📖</h1>
  <p class="muted">Escribe sin filtros. Tus entradas son privadas y solo tú puedes verlas.</p>
</section>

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
      <label>Nota<textarea name="nota" rows="4" placeholder="¿Qué quieres recordar de este día?"></textarea></label>
      <button class="btn" type="submit">Guardar entrada</button>
    </form>
  </article>
  <article class="card">
    <h2>Mis entradas</h2>
    <?php if ($entries): ?>
      <p class="note">Haz clic en la fecha para abrir tu entrada.</p>
      <ul class="list diary-list">
      <?php foreach ($entries as $eRow): ?>
        <li class="diary-entry">
          <details>
            <summary class="diary-summary">
              <span class="diary-mood" aria-hidden="true"><?= $moodEmoji((string)$eRow['estado_animo']) ?></span>
              <strong><?= e($eRow['fecha']) ?></strong>
              <span class="muted">— <?= e($eRow['estado_animo']) ?> / <?= e($eRow['emocion']) ?></span>
            </summary>
            <div class="diary-note"><?= e(trim((string)($eRow['nota'] ?? '')) !== '' ? (string)$eRow['nota'] : 'Sin nota.') ?></div>
          </details>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <div class="empty-state">
        <span class="empty-emoji">🌷</span>
        <p>Sin entradas de diario. Tu primer recuerdo empieza con una palabra.</p>
      </div>
    <?php endif; ?>
  </article>
</section>
