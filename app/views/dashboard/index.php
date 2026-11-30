<section class="grid-2">
  <article class="card">
    <h2>Resumen</h2>
    <p><strong>Usuaria:</strong> <?= e(Auth::user()['nombre'] ?? '') ?></p>
    <p><strong>Fase estimada:</strong> <?= e($phase ?? 'Sin datos suficientes') ?></p>
    <?php if ($phaseInfo): ?>
      <p class="muted"><?= e($phaseInfo['explicacion']) ?></p>
      <p><small><a href="<?= e($phaseInfo['url']) ?>" target="_blank" rel="noopener noreferrer">Fuente: <?= e($phaseInfo['fuente']) ?></a></small></p>
    <?php endif; ?>
    <?php if ($latestCycle): ?>
      <p><strong>Último ciclo:</strong> <?= e($latestCycle['fecha_inicio']) ?> <?= $latestCycle['fecha_fin'] ? 'a ' . e($latestCycle['fecha_fin']) : '(sin fin registrado)' ?></p>
      <p><strong>Irregular:</strong> <?= ((int)$latestCycle['es_irregular'] === 1) ? 'Sí' : 'No' ?></p>
    <?php else: ?>
      <p>Aún no has registrado ciclos.</p>
    <?php endif; ?>
  </article>
  <article class="card">
    <h2>Predicción</h2>
    <?php if ($prediction): ?>
      <p><strong>Próximo periodo (aprox.):</strong> <?= e($prediction['fecha_proximo_periodo']) ?></p>
      <p><strong>Ovulación estimada:</strong> <?= e($prediction['fecha_ovulacion'] ?? 'N/D') ?></p>
      <p><strong>Ventana fértil:</strong> <?= e($prediction['ventana_fertil_inicio'] ?? 'N/D') ?> - <?= e($prediction['ventana_fertil_fin'] ?? 'N/D') ?></p>
      <p class="muted">Estimación aproximada; no constituye diagnóstico médico ni método anticonceptivo. Método: promedio de ciclos registrados y ovulación 14 días antes del próximo periodo.</p>
      <?php if (($predictionSource ?? null) === 'calculada'): ?><p><small class="muted">Predicción calculada en tiempo real; se guardará con tu próximo registro.</small></p><?php endif; ?>
    <?php else: ?>
      <p>Necesitamos la duración de tu ciclo. Regístrala al crear un ciclo o completa el formulario inicial para ver la predicción aproximada.</p>
    <?php endif; ?>
  </article>
</section>
<section class="grid-2">
  <article class="card">
    <h3>Síntomas recientes</h3>
    <?php if ($recentSymptoms): ?>
      <ul class="list">
        <?php foreach ($recentSymptoms as $s): ?>
          <li><?= e($s['fecha']) ?> - <?= e($s['tipo_sintoma']) ?> <?= $s['intensidad'] ? '(intensidad ' . e((string)$s['intensidad']) . ')' : '' ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">Sin síntomas registrados.</p><?php endif; ?>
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
