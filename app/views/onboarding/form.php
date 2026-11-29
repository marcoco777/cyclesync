<section class="card narrow">
  <h2>Formulario inicial</h2>
  <p class="muted">Completa esta información para generar tu plan inicial. Si la duración del ciclo está fuera de 18 a 45 días, se marcará como irregular.</p>
  <form method="post" action="<?= e(base_url('/index.php?action=onboarding.store')) ?>" class="form">
    <?= csrf_field() ?>
    <label>Fecha del Último periodo
      <input type="date" name="fecha_ultimo_periodo" required value="<?= e((string)old('fecha_ultimo_periodo')) ?>">
    </label>
    <label>Duración del ciclo en días (18 a 45 = normal)
      <input type="number" name="duracion_ciclo_dias" min="15" max="60" required value="<?= e((string)old('duracion_ciclo_dias')) ?>">
    </label>
    <label>Síntomas del periodo
      <textarea name="sintomas_periodo" rows="2" placeholder="Ej. c?licos, dolor de cabeza"><?= e((string)old('sintomas_periodo')) ?></textarea>
    </label>
    <label class="check"><input type="checkbox" name="toma_medicamento" value="1" <?= old('toma_medicamento')?'checked':'' ?>> ?Tomas alg?n medicamento?</label>
    <label class="check"><input type="checkbox" name="usa_anticonceptivo" value="1" <?= old('usa_anticonceptivo')?'checked':'' ?>> ?Usas alg?n método anticonceptivo?</label>
    <label class="check"><input type="checkbox" name="padece_trastorno_hormonal" value="1" <?= old('padece_trastorno_hormonal')?'checked':'' ?>> ?Padeces alg?n trastorno hormonal?</label>
    <label class="check"><input type="checkbox" name="vida_sexual_activa" value="1" <?= old('vida_sexual_activa')?'checked':'' ?>> ?Tienes vida sexual activa?</label>
    <label class="check"><input type="checkbox" name="activar_notificaciones" value="1" <?= old('activar_notificaciones')?'checked':'' ?>> Activar recordatorios del ciclo por correo (simulados)</label>
    <button class="btn" type="submit">Crear mi plan</button>
  </form>
</section>
