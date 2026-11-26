<section class="grid-2">
  <article class="card">
    <h2>Registrar ciclo</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=cycle.store')) ?>" class="form">
      <?= csrf_field() ?>
      <label>Fecha inicio menstruaci?n<input type="date" name="fecha_inicio" required></label>
      <label>Fecha fin menstruaci?n<input type="date" name="fecha_fin"></label>
      <label>Duraci?n del ciclo (d?as)<input type="number" name="duracion_ciclo_dias" min="15" max="60" placeholder="Ej. 28"></label>
      <label>S?ntoma f?sico (opcional)<input type="text" name="tipo_sintoma" placeholder="C?lico, dolor de cabeza..."></label>
      <label>Intensidad (1-5)<input type="number" name="intensidad" min="1" max="5"></label>
      <label>Notas<textarea name="notas" rows="2"></textarea></label>
      <button class="btn" type="submit">Guardar ciclo</button>
    </form>
  </article>
  <article class="card">
    <h2>Registrar s?ntoma por fecha</h2>
    <form method="post" action="<?= e(base_url('/index.php?action=symptom.store')) ?>" class="form">
      <?= csrf_field() ?>
      <label>Fecha<input type="date" name="fecha" required value="<?= e((string)($_GET['date'] ?? date('Y-m-d'))) ?>"></label>
      <label>Tipo de s?ntoma<input type="text" name="tipo_sintoma" required></label>
      <label>Intensidad (1-5)<input type="number" name="intensidad" min="1" max="5"></label>
      <label>Notas<textarea name="notas" rows="2"></textarea></label>
      <button class="btn" type="submit">Guardar s?ntoma</button>
    </form>
  </article>
</section>
<section class="card">
  <h2>Historial de ciclos</h2>
  <?php if ($cycles): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Inicio</th><th>Fin</th><th>Duraci?n periodo</th><th>Duraci?n ciclo</th><th>Irregular</th></tr></thead>
    <tbody>
    <?php foreach ($cycles as $c): ?>
      <tr>
        <td><?= e($c['fecha_inicio']) ?></td>
        <td><?= e($c['fecha_fin'] ?? '-') ?></td>
        <td><?= e($c['duracion_dias'] ? $c['duracion_dias'] . ' d?as' : '-') ?></td>
        <td><?= e($c['duracion_ciclo_dias'] ? $c['duracion_ciclo_dias'] . ' d?as' : '-') ?></td>
        <td><?= ((int)$c['es_irregular']===1)?'S?':'No' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php else: ?><p class="muted">No hay ciclos registrados.</p><?php endif; ?>
</section>
<section class="card">
  <h2>Calendario simple (mes actual)</h2>
  <div id="calendar" data-cycles='<?= e(json_encode($cycles, JSON_UNESCAPED_UNICODE)) ?>'></div>
  <p class="muted">Los d?as marcados corresponden a rangos de menstruaci?n registrados.</p>
</section>
<section class="card">
  <h2>S?ntomas recientes</h2>
  <?php if ($symptoms): ?>
    <ul class="list"><?php foreach ($symptoms as $s): ?><li><?= e($s['fecha']) ?> - <?= e($s['tipo_sintoma']) ?> <?= $s['intensidad']? '(intensidad '.e((string)$s['intensidad']).')':'' ?></li><?php endforeach; ?></ul>
  <?php else: ?><p class="muted">Sin s?ntomas.</p><?php endif; ?>
</section>
