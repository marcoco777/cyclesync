<section class="card">
  <h2>Recomendaciones de bienestar</h2>
  <p><strong>Fase estimada:</strong> <?= e($phase ?? 'Sin datos suficientes') ?></p>
  <p class="muted">Recomendaciones orientativas de autocuidado. No sustituyen valoración médica. Contenido pendiente de validación (SP-03).</p>
</section>
<section class="grid-2">
  <?php foreach ($recommendations as $r): ?>
    <article class="card">
      <h3><?= e($r['fase_objetivo']) ?> — <?= e($r['categoria']) ?></h3>
      <p><?= e($r['contenido']) ?></p>
      <?php if (!empty($r['fuente'])): ?><small class="muted"><?= e($r['fuente']) ?></small><?php endif; ?>
    </article>
  <?php endforeach; ?>
  <?php if (!$recommendations): ?><article class="card"><p>No hay recomendaciones cargadas. Ejecuta el seed de base de datos.</p></article><?php endif; ?>
</section>
