<section class="page-head">
  <p class="eyebrow">Bienestar</p>
  <h1>Recomendaciones para ti 🌿</h1>
  <p class="muted">Pequeños gestos de autocuidado, pensados para acompañar tu fase y tus registros.</p>
</section>

<section class="card">
  <h2>Tu fase estimada</h2>
  <div class="chip-row">
    <span class="chip chip-lavender"><?= e($phase ?? 'Sin datos suficientes') ?></span>
  </div>
  <?php if ($phaseInfo): ?>
    <p class="muted"><?= e($phaseInfo['explicacion']) ?></p>
    <p><small><a href="<?= e($phaseInfo['url']) ?>" target="_blank" rel="noopener noreferrer">Fuente: <?= e($phaseInfo['fuente']) ?></a></small></p>
  <?php endif; ?>
  <p class="note">Recomendaciones orientativas de autocuidado basadas en fuentes oficiales. No sustituyen valoración médica y no son un método anticonceptivo.</p>
</section>

<section class="grid-2">
  <?php foreach ($recommendations as $r): ?>
    <article class="card reco-card">
      <span class="reco-category"><?= e($r['categoria']) ?></span>
      <h3><?= e($r['fase_objetivo']) ?></h3>
      <p><?= e($r['contenido']) ?></p>
      <?= source_link($r['fuente'] ?? null) ?>
    </article>
  <?php endforeach; ?>
  <?php if (!$recommendations): ?>
    <article class="card">
      <div class="empty-state">
        <span class="empty-emoji">🌱</span>
        <p>No hay recomendaciones cargadas. Ejecuta el seed de base de datos.</p>
      </div>
    </article>
  <?php endif; ?>
</section>
