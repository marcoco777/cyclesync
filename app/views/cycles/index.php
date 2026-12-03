<?php
$symptomEmoji = static function (string $type): string {
    $text = function_exists('mb_strtolower') ? mb_strtolower($type, 'UTF-8') : strtolower($type);
    $map = [
        'cólico' => '🌊', 'colico' => '🌊', 'cabeza' => '🤕', 'migraña' => '🤕',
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
?>
<section class="page-head">
  <p class="eyebrow">Ciclos y calendario</p>
  <h1>Tu mapa menstrual 🩸</h1>
  <p class="muted">Registra tus periodos, síntomas y momentos especiales. Cada dato ayuda a que tus estimaciones sean más tuyas.</p>
</section>

<section class="grid-2">
  <article class="card">
    <h2>Registrar ciclo</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=cycle.store')) ?>" class="form" data-draft="cycle">
      <?= csrf_field() ?>
      <label>Fecha inicio menstruación<input type="date" name="fecha_inicio" max="<?= e(date('Y-m-d')) ?>" required></label>
      <label>Fecha fin menstruación<input type="date" name="fecha_fin" max="<?= e(date('Y-m-d')) ?>"></label>
      <label>Duración del ciclo (días)<input type="number" name="duracion_ciclo_dias" min="15" max="60" placeholder="Ej. 28"></label>
      <label>Síntoma físico (opcional)<input type="text" name="tipo_sintoma" placeholder="Cólico, dolor de cabeza..."></label>
      <label>Intensidad (1-5)<input type="number" name="intensidad" min="1" max="5"></label>
      <label>Notas<textarea name="notas" rows="2"></textarea></label>
      <button class="btn" type="submit">Guardar ciclo</button>
      <p class="note">No se permiten fechas futuras ni rangos que se superpongan con otro ciclo ya registrado.</p>
    </form>
  </article>
  <article class="card">
    <h2>Registrar síntoma por fecha</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=symptom.store')) ?>" class="form" id="symptom-form" data-draft="symptom">
      <?= csrf_field() ?>
      <label>Fecha<input type="date" name="fecha" max="<?= e(date('Y-m-d')) ?>" required value="<?= e((string)($_GET['date'] ?? date('Y-m-d'))) ?>"></label>
      <label>Tipo de síntoma<input type="text" name="tipo_sintoma" required></label>
      <label>Intensidad (1-5)<input type="number" name="intensidad" min="1" max="5"></label>
      <label>Notas<textarea name="notas" rows="2"></textarea></label>
      <button class="btn" type="submit">Guardar síntoma</button>
    </form>
  </article>
</section>

<section class="card">
  <h2>Historial de ciclos</h2>
  <?php if ($cycles): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Inicio</th><th>Fin</th><th>Duración periodo</th><th>Duración ciclo</th><th>Irregular</th></tr></thead>
    <tbody>
    <?php foreach ($cycles as $c): ?>
      <tr>
        <td><?= e($c['fecha_inicio']) ?></td>
        <td><?= e($c['fecha_fin'] ?? '-') ?></td>
        <td><?= e($c['duracion_dias'] ? $c['duracion_dias'] . ' días' : '-') ?></td>
        <td><?= e($c['duracion_ciclo_dias'] ? $c['duracion_ciclo_dias'] . ' días' : '-') ?></td>
        <td><?= ((int)$c['es_irregular']===1)?'Sí':'No' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php else: ?>
    <div class="empty-state">
      <span class="empty-emoji">🌙</span>
      <p>Aún no hay ciclos registrados. Tu primer registro abre la puerta a tus estimaciones.</p>
    </div>
  <?php endif; ?>
</section>

<section class="card" id="calendar-section">
  <div class="calendar-header">
    <a class="btn btn-secondary btn-sm" href="<?= e(base_url('/index.php?page=cycles&month=' . urlencode($prevMonth) . '#calendar-section')) ?>">&larr; Mes anterior</a>
    <h2 class="calendar-title">Calendario del ciclo (<?= e($calendarLabel) ?>)</h2>
    <a class="btn btn-secondary btn-sm" href="<?= e(base_url('/index.php?page=cycles&month=' . urlencode($nextMonth) . '#calendar-section')) ?>">Mes siguiente &rarr;</a>
  </div>
  <div id="calendar"
       data-phases='<?= e(json_encode($phaseMap, JSON_UNESCAPED_UNICODE)) ?>'
       data-relaciones-sexuales-dates='<?= e(json_encode($relacionesSexualesDates, JSON_UNESCAPED_UNICODE)) ?>'
       data-year="<?= e((string)$calendarYear) ?>"
       data-month="<?= e((string)$calendarMonth) ?>"></div>
  <div class="calendar-legend">
    <span class="legend-item"><span class="legend-dot phase-menstrual"></span>Menstrual</span>
    <span class="legend-item"><span class="legend-dot phase-folicular"></span>Folicular</span>
    <span class="legend-item"><span class="legend-dot phase-ovulacion"></span>Ovulación</span>
    <span class="legend-item"><span class="legend-dot phase-lutea"></span>Lútea</span>
    <span class="legend-item"><span class="legend-dot relaciones-sexuales"></span>Relaciones sexuales</span>
  </div>
  <p class="note">Puedes navegar meses anteriores y posteriores. Además de tus periodos registrados, el calendario estima el ciclo anterior y el siguiente a partir de la duración promedio: sus días de sangrado y fases usan los mismos colores. Es una estimación, no un diagnóstico ni método anticonceptivo.</p>
</section>

<section class="card" id="day-detail">
  <h2>Detalle del día</h2>
  <form method="post" action="<?= e(base_url('/index.php?action=relaciones_sexuales.save')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Fecha<input type="date" id="day-detail-date" name="fecha" max="<?= e(date('Y-m-d')) ?>" required value="<?= e($selectedDate) ?>"></label>
    <label class="check"><input type="checkbox" id="day-detail-relaciones-sexuales" name="hubo_relaciones_sexuales" value="1" <?= $relacionesSexualesSelected ? 'checked' : '' ?>> Hubo relaciones sexuales</label>
    <button class="btn" type="submit">Guardar registro del día</button>
  </form>
  <p class="note">Este registro es privado y solo se muestra en tu cuenta. Haz clic en un día del calendario para cargar la fecha; si marcas la casilla, ese día se mostrará con un punto.</p>
</section>

<section class="card">
  <h2>Síntomas recientes</h2>
  <?php if ($symptoms): ?>
    <ul class="list">
      <?php foreach ($symptoms as $s): ?>
        <li><?= e($s['fecha']) ?> · <?= $symptomEmoji((string)$s['tipo_sintoma']) ?> <?= e($s['tipo_sintoma']) ?> <?= $s['intensidad'] ? '(intensidad ' . e((string)$s['intensidad']) . ')' : '' ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <div class="empty-state">
      <span class="empty-emoji">🌿</span>
      <p>Sin síntomas registrados. Anota cómo te sientes para conocer mejor tus patrones.</p>
    </div>
  <?php endif; ?>
</section>
