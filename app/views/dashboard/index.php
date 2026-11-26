<section class="grid-2">
  <article class="card">
    <h2>Resumen</h2>
    <p><strong>Usuaria:</strong> <?= e(Auth::user()['nombre'] ?? '') ?></p>
    <p><strong>Fase estimada:</strong> <?= e($phase ?? 'Sin datos suficientes') ?></p>
    <?php if ($latestCycle): ?>
      <p><strong>?ltimo ciclo:</strong> <?= e($latestCycle['fecha_inicio']) ?> <?= $latestCycle['fecha_fin'] ? 'a ' . e($latestCycle['fecha_fin']) : '(sin fin registrado)' ?></p>
      <p><strong>Irregular:</strong> <?= ((int)$latestCycle['es_irregular'] === 1) ? 'S?' : 'No' ?></p>
    <?php else: ?>
      <p>A?n no has registrado ciclos.</p>
    <?php endif; ?>
  </article>
  <article class="card">
    <h2>Predicci?n</h2>
    <?php if ($prediction): ?>
      <p><strong>Pr?ximo periodo (aprox.):</strong> <?= e($prediction['fecha_proximo_periodo']) ?></p>
      <p><strong>Ovulaci?n estimada:</strong> <?= e($prediction['fecha_ovulacion'] ?? 'N/D') ?></p>
      <p><strong>Ventana f?rtil:</strong> <?= e($prediction['ventana_fertil_inicio'] ?? 'N/D') ?> - <?= e($prediction['ventana_fertil_fin'] ?? 'N/D') ?></p>
      <p class="muted">Estimaci?n aproximada; no constituye diagn?stico m?dico.</p>
    <?php else: ?>
      <p>Se requiere al menos 2 ciclos completos para mostrar una predicci?n (provisional SP-01).</p>
    <?php endif; ?>
  </article>
</section>
<section class="grid-2">
  <article class="card">
    <h3>S?ntomas recientes</h3>
    <?php if ($recentSymptoms): ?>
      <ul class="list">
        <?php foreach ($recentSymptoms as $s): ?>
          <li><?= e($s['fecha']) ?> - <?= e($s['tipo_sintoma']) ?> <?= $s['intensidad'] ? '(intensidad ' . e((string)$s['intensidad']) . ')' : '' ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">Sin s?ntomas registrados.</p><?php endif; ?>
  </article>
  <article class="card">
    <h3>Diario reciente</h3>
    <?php if ($recentDiary): ?>
      <ul class="list">
        <?php foreach ($recentDiary as $d): ?>
          <li><?= e($d['fecha']) ?> - <?= e($d['estado_animo']) ?> / <?= e($d['emocion']) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">Sin entradas de diario.</p><?php endif; ?>
  </article>
</section>
