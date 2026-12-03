<?php
$userName = trim((string)(Auth::user()['nombre'] ?? ''));
$todayDate = new DateTimeImmutable('today');

// Cálculos solo de presentación para el anillo: usan el ciclo y la fase que ya calcula el sistema.
$cycleLength = 28;
if ($latestCycle && !empty($latestCycle['duracion_ciclo_dias'])) {
    $cycleLength = max(15, min(60, (int)$latestCycle['duracion_ciclo_dias']));
} elseif ($prediction && !empty($prediction['duracion_ciclo_dias'])) {
    $cycleLength = max(15, min(60, (int)$prediction['duracion_ciclo_dias']));
}

$dayInCycle = null;
if ($latestCycle && !empty($latestCycle['fecha_inicio'])) {
    try {
        $startDate = new DateTimeImmutable((string)$latestCycle['fecha_inicio']);
        if ($todayDate >= $startDate) {
            $elapsed = (int)$startDate->diff($todayDate)->days;
            $dayInCycle = ($elapsed % $cycleLength) + 1;
        }
    } catch (Exception $e) {
        $dayInCycle = null;
    }
}

$periodDays = 5;
if ($latestCycle && !empty($latestCycle['fecha_inicio'])) {
    try {
        $periodStart = new DateTimeImmutable((string)$latestCycle['fecha_inicio']);
        if (!empty($latestCycle['fecha_fin'])) {
            $periodEnd = new DateTimeImmutable((string)$latestCycle['fecha_fin']);
            $periodDays = max(1, min(15, (int)$periodStart->diff($periodEnd)->days + 1));
        } elseif (!empty($latestCycle['duracion_dias'])) {
            $periodDays = max(1, min(15, (int)$latestCycle['duracion_dias']));
        }
    } catch (Exception $e) {
        $periodDays = 5;
    }
}

$ovulationDay = min($cycleLength, max($periodDays + 1, $cycleLength - 13));
$ringSegments = [];
$segmentDefinitions = [
    ['class' => 'seg-menstrual', 'days' => $periodDays],
    ['class' => 'seg-folicular', 'days' => max(0, $ovulationDay - $periodDays - 1)],
    ['class' => 'seg-ovulacion', 'days' => 1],
    ['class' => 'seg-lutea', 'days' => max(0, $cycleLength - $ovulationDay)],
];
$cumulative = 0.0;
foreach ($segmentDefinitions as $segment) {
    if ((int)$segment['days'] <= 0) {
        continue;
    }
    $pct = ((int)$segment['days'] / $cycleLength) * 100;
    $ringSegments[] = [
        'class' => $segment['class'],
        'pct' => round($pct, 2),
        'offset' => round($cumulative, 2),
    ];
    $cumulative += $pct;
}

$markerX = 100.0;
$markerY = 100.0;
if ($dayInCycle !== null) {
    $angle = deg2rad(-90 + 360 * (($dayInCycle - 1) / $cycleLength));
    $markerX = 100 + 74 * cos($angle);
    $markerY = 100 + 74 * sin($angle);
}

$daysToPeriod = null;
if ($prediction && !empty($prediction['fecha_proximo_periodo'])) {
    try {
        $nextPeriod = new DateTimeImmutable((string)$prediction['fecha_proximo_periodo']);
        $daysToPeriod = (int)$todayDate->diff($nextPeriod)->days;
        if ($nextPeriod < $todayDate) {
            $daysToPeriod = -$daysToPeriod;
        }
    } catch (Exception $e) {
        $daysToPeriod = null;
    }
}
$countdownText = '';
if ($daysToPeriod !== null) {
    if ($daysToPeriod > 1) {
        $countdownText = 'Faltan ' . $daysToPeriod . ' días';
    } elseif ($daysToPeriod === 1) {
        $countdownText = 'Falta 1 día';
    } elseif ($daysToPeriod === 0) {
        $countdownText = 'Es hoy';
    } else {
        $countdownText = 'Hace ' . abs($daysToPeriod) . ' días';
    }
}

$symptomEmoji = static function (string $type): string {
    $text = function_exists('mb_strtolower') ? mb_strtolower($type, 'UTF-8') : strtolower($type);
    $map = [
        'cólico' => '🌊', 'colico' => '🌊', 'cabeza' => '🤕', 'migraña' => '🤕', 'migrana' => '🤕',
        'hinchazón' => '🎈', 'hinchazon' => '🎈', 'seno' => '🌸', 'pecho' => '🌸',
        'cansancio' => '😴', 'fatiga' => '😴', 'acné' => '✨', 'acne' => '✨',
        'náusea' => '🍃', 'nausea' => '🍃', 'antojo' => '🍫', 'insomnio' => '🌙',
        'irritabilidad' => '🔥', 'flujo' => '💧', 'espalda' => '🫧', 'dolor' => '💗',
    ];
    foreach ($map as $needle => $emoji) {
        if (str_contains($text, $needle)) {
            return $emoji;
        }
    }
    return '🌿';
};
$moodEmoji = static function (string $mood): string {
    $map = [
        'Agradecida' => '🙏', 'Alegre' => '😊', 'Ansiosa' => '😟', 'Cansada' => '😴',
        'Con niebla mental' => '🌫️', 'Enojada' => '😠', 'Irritable' => '🌶️', 'Motivada' => '✨',
        'Neutral' => '😐', 'Sensible' => '🥺', 'Tranquila' => '🌿', 'Triste' => '💧',
    ];
    return $map[$mood] ?? '🌸';
};
$shortDate = static function (string $date): string {
    $ts = strtotime($date);
    return $ts ? date('d/m', $ts) : $date;
};
?>
<section class="dashboard-head">
  <div>
    <p class="eyebrow">Tu espacio de bienestar</p>
    <h1>Hola, <?= e($userName) ?> 🌸</h1>
  </div>
  <p class="muted">Un rincón cálido para escucharte, entender tu ciclo y cuidar de ti.</p>
</section>

<section class="bento">
  <article class="card bento-summary">
    <p class="eyebrow">Resumen</p>
    <h2>Tu ciclo, a tu ritmo</h2>
    <?php if ($phaseInfo): ?>
      <p class="summary-text"><?= e($phaseInfo['explicacion']) ?></p>
    <?php else: ?>
      <p class="summary-text">Registra tu ciclo para ver aquí una explicación cercana de cada fase y lo que tu cuerpo puede estar sintiendo.</p>
    <?php endif; ?>
    <div class="chip-row">
      <?php if ($latestCycle): ?>
        <span class="chip chip-soft">Último ciclo: <?= e($latestCycle['fecha_inicio']) ?><?= $latestCycle['fecha_fin'] ? ' a ' . e($latestCycle['fecha_fin']) : ' (sin fin)' ?></span>
        <span class="chip chip-soft"><?= ((int)$latestCycle['es_irregular'] === 1) ? 'Ciclo irregular' : 'Ciclo regular' ?></span>
      <?php else: ?>
        <span class="chip chip-soft">Aún sin ciclos registrados</span>
      <?php endif; ?>
    </div>
    <?php if ($phaseInfo): ?>
      <p class="summary-source"><a href="<?= e($phaseInfo['url']) ?>" target="_blank" rel="noopener noreferrer">Fuente: <?= e($phaseInfo['fuente']) ?></a></p>
    <?php endif; ?>
  </article>

  <article class="card bento-ring">
    <p class="eyebrow">Tu ciclo hoy</p>
    <?php if ($dayInCycle !== null): ?>
      <div class="ring-wrap">
        <svg class="cycle-ring" viewBox="0 0 200 200" role="img" aria-label="Día <?= (int)$dayInCycle ?> de <?= (int)$cycleLength ?><?= $phase ? ', fase ' . e($phase) : '' ?>">
          <circle class="ring-track" cx="100" cy="100" r="74"></circle>
          <g transform="rotate(-90 100 100)">
            <?php foreach ($ringSegments as $segment): ?>
              <circle class="ring-seg <?= e($segment['class']) ?>" cx="100" cy="100" r="74" pathLength="100" stroke-dasharray="<?= e((string)$segment['pct']) ?> 100" stroke-dashoffset="<?= e((string)(-$segment['offset'])) ?>" style="--seg:<?= e((string)$segment['pct']) ?>"></circle>
            <?php endforeach; ?>
          </g>
          <circle class="ring-marker-halo" cx="<?= e((string)round($markerX, 2)) ?>" cy="<?= e((string)round($markerY, 2)) ?>" r="7"></circle>
          <circle class="ring-marker" cx="<?= e((string)round($markerX, 2)) ?>" cy="<?= e((string)round($markerY, 2)) ?>" r="6"></circle>
        </svg>
        <div class="ring-center">
          <span class="ring-day">Día <?= (int)$dayInCycle ?></span>
          <span class="ring-phase"><?= e($phase ?? 'Sin fase') ?></span>
        </div>
      </div>
      <div class="ring-legend">
        <span><span class="legend-dot phase-menstrual"></span>Menstrual</span>
        <span><span class="legend-dot phase-folicular"></span>Folicular</span>
        <span><span class="legend-dot phase-ovulacion"></span>Ovulación</span>
        <span><span class="legend-dot phase-lutea"></span>Lútea</span>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <span class="empty-emoji">🌱</span>
        <p>Cuando registres tu primer ciclo, aquí verás en qué día estás.</p>
        <a class="btn btn-secondary btn-sm" href="<?= e(base_url('/index.php?page=cycles')) ?>">Registrar mi ciclo</a>
      </div>
    <?php endif; ?>
  </article>

  <article class="card bento-prediction">
    <p class="eyebrow">Próximo periodo</p>
    <?php if ($prediction): ?>
      <p class="countdown"><?= e($countdownText) ?></p>
      <p class="countdown-date"><?= e($prediction['fecha_proximo_periodo']) ?></p>
      <div class="chip-row">
        <span class="chip chip-gold">Ovulación · <?= e($prediction['fecha_ovulacion'] ?? 'N/D') ?></span>
        <span class="chip chip-lavender">Ventana fértil · <?= e(($prediction['ventana_fertil_inicio'] ?? 'N/D') . ' – ' . ($prediction['ventana_fertil_fin'] ?? 'N/D')) ?></span>
      </div>
      <p class="note">Estimación aproximada; no constituye diagnóstico médico ni método anticonceptivo. Método: promedio de ciclos registrados y ovulación 14 días antes del próximo periodo.</p>
      <?php if (($predictionSource ?? null) === 'calculada'): ?><p class="note">Predicción calculada en tiempo real; se guardará con tu próximo registro.</p><?php endif; ?>
    <?php else: ?>
      <div class="empty-state">
        <span class="empty-emoji">🌙</span>
        <p>Necesitamos la duración de tu ciclo para estimar tu próximo periodo.</p>
        <a class="btn btn-secondary btn-sm" href="<?= e(base_url('/index.php?page=cycles')) ?>">Completar mi ciclo</a>
      </div>
    <?php endif; ?>
  </article>

  <article class="card bento-symptoms">
    <p class="eyebrow">Síntomas recientes</p>
    <?php if ($recentSymptoms): ?>
      <div class="chip-row">
        <?php foreach ($recentSymptoms as $s): ?>
          <?php $intensity = max(0, min(5, (int)($s['intensidad'] ?? 0))); ?>
          <span class="symptom-chip">
            <span class="symptom-emoji" aria-hidden="true"><?= $symptomEmoji((string)$s['tipo_sintoma']) ?></span>
            <span class="symptom-body">
              <strong><?= e($s['tipo_sintoma']) ?></strong>
              <span class="symptom-meta"><?= e($shortDate((string)$s['fecha'])) ?><?php if ($intensity > 0): ?> · <span class="dots" aria-label="Intensidad <?= $intensity ?> de 5"><?= str_repeat('●', $intensity) . str_repeat('○', 5 - $intensity) ?></span><?php endif; ?></span>
            </span>
          </span>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <span class="empty-emoji">🌿</span>
        <p>Sin síntomas registrados. Escucha a tu cuerpo y anota lo que sientas.</p>
      </div>
    <?php endif; ?>
  </article>

  <article class="card bento-diary">
    <p class="eyebrow">Diario reciente</p>
    <?php if ($recentDiary): ?>
      <ul class="mini-list">
        <?php foreach ($recentDiary as $d): ?>
          <li class="mini-entry">
            <span class="mini-emoji" aria-hidden="true"><?= $moodEmoji((string)$d['estado_animo']) ?></span>
            <div>
              <strong><?= e($d['estado_animo']) ?></strong>
              <span class="mini-meta"><?= e($shortDate((string)$d['fecha'])) ?> · <?= e($d['emocion']) ?></span>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <div class="empty-state">
        <span class="empty-emoji">📖</span>
        <p>Sin entradas de diario. Tu diario es un refugio solo tuyo; empieza con una palabra.</p>
        <a class="btn btn-secondary btn-sm" href="<?= e(base_url('/index.php?page=diary')) ?>">Escribir una entrada</a>
      </div>
    <?php endif; ?>
  </article>
</section>
