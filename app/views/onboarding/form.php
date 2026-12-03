<?php
$existing = $existing ?? [];
$initialCycle = $initialCycle ?? null;
$fechaFinInicial = '';
if ($initialCycle && ($initialCycle['notas'] ?? '') === 'Creado desde formulario inicial') {
    $fechaFinInicial = (string)($initialCycle['fecha_fin'] ?? '');
}
$formValue = static function (string $key, string $default = '') use ($existing): string {
    return (string) old($key, $existing[$key] ?? $default);
};
$formChecked = static function (string $key) use ($existing): bool {
    return (bool) old($key, $existing[$key] ?? 0);
};
?>
<section class="card narrow auth-card onboarding-card">
  <p class="eyebrow">Tu primer paso</p>
  <h2>Formulario inicial</h2>
  <p class="muted">Completa esta información para generar tu plan inicial. Si la duración del ciclo está fuera de 18 a 45 días, se marcará como irregular. La fecha de fin del periodo es obligatoria y ninguna fecha puede ser futura.</p>
  <form method="post" action="<?= e(base_url('/index.php?action=onboarding.store')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Fecha de inicio del último periodo
      <input type="date" name="fecha_ultimo_periodo" max="<?= e(date('Y-m-d')) ?>" required value="<?= e($formValue('fecha_ultimo_periodo')) ?>">
    </label>
    <label>Fecha de fin del último periodo
      <input type="date" name="fecha_fin_periodo" max="<?= e(date('Y-m-d')) ?>" required value="<?= e((string)old('fecha_fin_periodo', $fechaFinInicial)) ?>">
    </label>
    <label>Duración del ciclo en días (18 a 45 = normal)
      <input type="number" name="duracion_ciclo_dias" min="15" max="60" required value="<?= e($formValue('duracion_ciclo_dias')) ?>">
    </label>
    <label>Síntomas del periodo
      <textarea name="sintomas_periodo" rows="2" placeholder="Ej. cólicos, dolor de cabeza"><?= e($formValue('sintomas_periodo')) ?></textarea>
    </label>
    <label class="check"><input type="checkbox" name="toma_medicamento" value="1" <?= $formChecked('toma_medicamento')?'checked':'' ?>> ¿Tomas algún medicamento?</label>
    <label class="check"><input type="checkbox" name="usa_anticonceptivo" value="1" <?= $formChecked('usa_anticonceptivo')?'checked':'' ?>> ¿Usas algún método anticonceptivo?</label>
    <label class="check"><input type="checkbox" name="padece_trastorno_hormonal" value="1" <?= $formChecked('padece_trastorno_hormonal')?'checked':'' ?>> ¿Padeces algún trastorno hormonal?</label>
    <label class="check"><input type="checkbox" name="vida_sexual_activa" value="1" <?= $formChecked('vida_sexual_activa')?'checked':'' ?>> ¿Tienes vida sexual activa?</label>
    <label class="check"><input type="checkbox" name="activar_notificaciones" value="1" <?= $formChecked('activar_notificaciones')?'checked':'' ?>> Activar recordatorios del ciclo por correo (simulados)</label>
    <button class="btn btn-block" type="submit">Crear mi plan</button>
  </form>
</section>
