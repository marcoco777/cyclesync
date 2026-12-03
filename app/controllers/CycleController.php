<?php
declare(strict_types=1);

final class CycleController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $context = CycleCalculator::forUser($userId);
        $cycles = $context['cycles'];
        $onboarding = $context['onboarding'];
        $symptoms = SymptomModel::recentByUser($userId);
        $prediction = PredictionModel::latestByUser($userId);

        $today = new DateTimeImmutable('today');
        $monthParam = trim((string)($_GET['month'] ?? ''));
        $calendarDate = $today->modify('first day of this month');
        if (preg_match('/^\d{4}-\d{2}$/', $monthParam) === 1) {
            $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $monthParam . '-01');
            $errors = DateTimeImmutable::getLastErrors();
            $warningCount = is_array($errors) ? ($errors['warning_count'] ?? 0) : 0;
            $errorCount = is_array($errors) ? ($errors['error_count'] ?? 0) : 0;
            if ($parsed !== false && $warningCount === 0 && $errorCount === 0) {
                $calendarDate = $parsed->modify('first day of this month');
            }
        }

        $year = (int)$calendarDate->format('Y');
        $month = (int)$calendarDate->format('n');
        $phaseMap = CycleCalculator::phaseMap($cycles, $onboarding, $year, $month);
        $monthNames = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        $monthStart = $calendarDate->format('Y-m-d');
        $monthEnd = $calendarDate->modify('last day of this month')->format('Y-m-d');
        $relacionesSexualesDates = RelacionesSexualesModel::datesByUser($userId, $monthStart, $monthEnd);

        $selectedDate = trim((string)($_GET['date'] ?? ''));
        if (!Validator::date($selectedDate) || Validator::isFutureDate($selectedDate)) {
            $selectedDate = date('Y-m-d');
        }
        $relacionesSexualesSelected = RelacionesSexualesModel::has($userId, $selectedDate);

        view('cycles/index', [
            'title' => 'Ciclos y calendario',
            'cycles' => $cycles,
            'symptoms' => $symptoms,
            'prediction' => $prediction,
            'phaseMap' => $phaseMap,
            'relacionesSexualesDates' => $relacionesSexualesDates,
            'selectedDate' => $selectedDate,
            'relacionesSexualesSelected' => $relacionesSexualesSelected,
            'calendarYear' => $year,
            'calendarMonth' => $month,
            'calendarLabel' => $monthNames[$month] . ' ' . $year,
            'prevMonth' => $calendarDate->modify('-1 month')->format('Y-m'),
            'nextMonth' => $calendarDate->modify('+1 month')->format('Y-m'),
        ]);
    }

    public static function store(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $inicio = trim((string)($_POST['fecha_inicio'] ?? ''));
        $fin = trim((string)($_POST['fecha_fin'] ?? ''));
        $duracionCiclo = trim((string)($_POST['duracion_ciclo_dias'] ?? ''));
        $tipoSintoma = trim((string)($_POST['tipo_sintoma'] ?? ''));
        $intensidad = trim((string)($_POST['intensidad'] ?? ''));
        $notas = trim((string)($_POST['notas'] ?? ''));

        $errors = [];
        if (!Validator::date($inicio)) $errors[] = 'La fecha de inicio es inválida.';
        if ($fin !== '' && !Validator::date($fin)) $errors[] = 'La fecha de fin es inválida.';
        if ($inicio && $fin && $fin < $inicio) $errors[] = 'La fecha de fin no puede ser anterior al inicio.';
        if (Validator::isFutureDate($inicio)) $errors[] = 'La fecha de inicio no puede ser posterior a hoy.';
        if ($fin !== '' && Validator::isFutureDate($fin)) $errors[] = 'La fecha de fin no puede ser posterior a hoy.';
        if ($duracionCiclo !== '' && !Validator::intRange($duracionCiclo, 15, 60)) $errors[] = 'La duración del ciclo debe estar entre 15 y 60 días.';
        if ($intensidad !== '' && !Validator::intRange($intensidad, 1, 5)) $errors[] = 'La intensidad debe estar entre 1 y 5.';

        if (!$errors) {
            $overlap = CycleModel::findOverlap($userId, $inicio, $fin !== '' ? $fin : null);
            if ($overlap) {
                $overlapInicio = (string)$overlap['fecha_inicio'];
                $overlapFin = !empty($overlap['fecha_fin']) ? (string)$overlap['fecha_fin'] : $overlapInicio;
                $rango = $overlapInicio === $overlapFin ? $overlapInicio : $overlapInicio . ' a ' . $overlapFin;
                $errors[] = 'El rango se superpone con un ciclo ya registrado (' . $rango . '). Ajusta las fechas.';
            }
        }

        if ($errors) {
            foreach ($errors as $e) set_flash('error', $e);
            redirect(base_url('/index.php?page=cycles'));
        }

        $duracionDias = null;
        if ($fin !== '') {
            $d1 = new DateTime($inicio);
            $d2 = new DateTime($fin);
            $duracionDias = (int)$d1->diff($d2)->days + 1;
        }

        $duracionCicloVal = $duracionCiclo !== '' ? (int)$duracionCiclo : null;
        $esIrregular = $duracionCicloVal !== null ? ($duracionCicloVal < 18 || $duracionCicloVal > 45) : false;

        $cycleId = CycleModel::create($userId, [
            'fecha_inicio' => $inicio,
            'fecha_fin' => $fin !== '' ? $fin : null,
            'duracion_dias' => $duracionDias,
            'duracion_ciclo_dias' => $duracionCicloVal,
            'es_irregular' => $esIrregular,
            'notas' => $notas,
        ]);

        if ($tipoSintoma !== '') {
            SymptomModel::create($userId, [
                'ciclo_id' => $cycleId,
                'fecha' => $inicio,
                'tipo_sintoma' => $tipoSintoma,
                'intensidad' => $intensidad !== '' ? (int)$intensidad : null,
                'notas' => $notas,
            ]);
        }

        self::generatePrediction($userId);

        set_flash('success', 'Ciclo registrado correctamente.' . ($esIrregular ? ' Se marcó como irregular por duración fuera de 18-45 días.' : ''));
        redirect(base_url('/index.php?page=cycles'));
    }

    public static function storeSymptom(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $fecha = trim((string)($_POST['fecha'] ?? ''));
        $tipo = trim((string)($_POST['tipo_sintoma'] ?? ''));
        $intensidad = trim((string)($_POST['intensidad'] ?? ''));
        $notas = trim((string)($_POST['notas'] ?? ''));

        $errors = [];
        if (!Validator::date($fecha)) $errors[] = 'Fecha de síntoma inválida.';
        if (Validator::isFutureDate($fecha)) $errors[] = 'La fecha del síntoma no puede ser posterior a hoy.';
        if (!Validator::required($tipo)) $errors[] = 'El tipo de síntoma es obligatorio.';
        if ($intensidad !== '' && !Validator::intRange($intensidad, 1, 5)) $errors[] = 'Intensidad debe estar entre 1 y 5.';
        if ($errors) { foreach ($errors as $e) set_flash('error', $e); redirect(base_url('/index.php?page=cycles')); }

        SymptomModel::create($userId, [
            'ciclo_id' => null,
            'fecha' => $fecha,
            'tipo_sintoma' => $tipo,
            'intensidad' => $intensidad !== '' ? (int)$intensidad : null,
            'notas' => $notas,
        ]);
        set_flash('success', 'Síntoma registrado.');
        redirect(base_url('/index.php?page=cycles&date=' . urlencode($fecha)));
    }

    public static function saveRelacionesSexuales(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $fecha = trim((string)($_POST['fecha'] ?? ''));
        $hubo = isset($_POST['hubo_relaciones_sexuales']) && $_POST['hubo_relaciones_sexuales'] === '1';

        if (!Validator::date($fecha)) {
            set_flash('error', 'Fecha inválida para el registro del día.');
            redirect(base_url('/index.php?page=cycles'));
        }
        if (Validator::isFutureDate($fecha)) {
            set_flash('error', 'La fecha del registro no puede ser posterior a hoy.');
            redirect(base_url('/index.php?page=cycles'));
        }

        $teniaRegistro = RelacionesSexualesModel::has($userId, $fecha);
        if ($hubo) {
            RelacionesSexualesModel::set($userId, $fecha);
            set_flash('success', 'Registro de relaciones sexuales guardado.');
        } elseif ($teniaRegistro) {
            RelacionesSexualesModel::delete($userId, $fecha);
            set_flash('success', 'Registro de relaciones sexuales eliminado.');
        } else {
            set_flash('success', 'El día quedó sin registro de relaciones sexuales.');
        }

        $month = substr($fecha, 0, 7);
        $url = '/index.php?page=cycles&date=' . urlencode($fecha) . '&month=' . urlencode($month);
        redirect(base_url($url . '#day-detail'));
    }

    /** SP-01 = 1 ciclo; SP-02 = promedio + ovulación 14 días antes del próximo periodo. */
    public static function generatePrediction(int $userId): ?array {
        $context = CycleCalculator::forUser($userId);
        $prediction = CycleCalculator::prediction($context['cycles'], $context['onboarding']);
        if (!$prediction) {
            return null;
        }

        $latest = CycleCalculator::latestStart($context['cycles']);
        PredictionModel::create($userId, $latest['id'] ?? null, $prediction);
        return $prediction;
    }
}
