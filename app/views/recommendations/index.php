<section class="card">
  <h2>Recomendaciones de bienestar</h2>
  <p><strong>Fase estimada:</strong> <?= e($phase ?? 'Sin datos suficientes') ?></p>
  <?php if ($phaseInfo): ?>
    <p class="muted"><?= e($phaseInfo['explicacion']) ?></p>
    <p><small><a href="<?= e($phaseInfo['url']) ?>" target="_blank" rel="noopener noreferrer">Fuente: <?= e($phaseInfo['fuente']) ?></a></small></p>
  <?php endif; ?>
  <p class="muted">Recomendaciones orientativas de autocuidado basadas en fuentes oficiales. No sustituyen valoración médica y no son un método anticonceptivo.</p>
</section>
<section class="grid-2">
  <?php foreach ($recommendations as $r): ?>
    <article class="card">
      <h3><?= e($r['fase_objetivo']) ?> — <?= e($r['categoria']) ?></h3>
      <p><?= e($r['contenido']) ?></p>
      <?= source_link($r['fuente'] ?? null) ?>
    </article>
  <?php endforeach; ?>
  <?php if (!$recommendations): ?><article class="card"><p>No hay recomendaciones cargadas. Ejecuta el seed de base de datos.</p></article><?php endif; ?>
</section>
