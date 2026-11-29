<?php
declare(strict_types=1);

final class CycleController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $cycles = CycleModel::allByUser($userId);
        $symptoms = SymptomModel::recentByUser($userId);
        $prediction = PredictionModel::latestByUser($userId);
        view('cycles/index', [
            'title' => 'Ciclos y calendario',
            'cycles' => $cycles,
            'symptoms' => $symptoms,
            'prediction' => $prediction,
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
        if ($duracionCiclo !== '' && !Validator::intRange($duracionCiclo, 15, 60)) $errors[] = 'La duración del ciclo debe estar entre 15 y 60 días.';
        if ($intensidad !== '' && !Validator::intRange($intensidad, 1, 5)) $errors[] = 'La intensidad debe estar entre 1 y 5.';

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

        self::generatePredictionIfPossible($userId, $cycleId);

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

    private static function generatePredictionIfPossible(int $userId, ?int $cycleId): void {
        $count = CycleModel::countCompleteByUser($userId);
        if ($count < 2) return; // SP-01 pendiente: usando 2 como mínimo provisional.
        $avg = CycleModel::averageCycleLength($userId);
        $latest = CycleModel::latestByUser($userId);
        if (!$avg || !$latest) return;
        $avgDays = (int)round($avg);
        if ($avgDays < 15 || $avgDays > 60) return;

        $inicio = new DateTime($latest['fecha_inicio']);
        $next = (clone $inicio)->modify('+' . $avgDays . ' days');
        $ovulation = (clone $next)->modify('-14 days');
        $fertileStart = (clone $ovulation)->modify('-3 days');
        $fertileEnd = (clone $ovulation)->modify('+1 day');

        PredictionModel::create($userId, $cycleId, [
            'fecha_proximo_periodo' => $next->format('Y-m-d'),
            'fecha_ovulacion' => $ovulation->format('Y-m-d'),
            'ventana_fertil_inicio' => $fertileStart->format('Y-m-d'),
            'ventana_fertil_fin' => $fertileEnd->format('Y-m-d'),
            'metodo' => 'promedio_simple_provisional_sp01_sp02',
        ]);
    }
}
