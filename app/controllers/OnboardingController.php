<?php
declare(strict_types=1);

final class OnboardingController {
    public static function show(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $existing = OnboardingModel::findByUser($userId);
        $cycles = CycleModel::allByUser($userId);
        // El formulario inicial es un paso único después de crear la cuenta.
        if ($existing || $cycles) {
            redirect(base_url('/index.php?page=dashboard'));
        }
        $initialCycle = null;
        view('onboarding/form', [
            'title' => 'Formulario inicial',
            'existing' => $existing,
            'initialCycle' => $initialCycle,
        ]);
    }

    public static function store(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $fecha = trim((string)($_POST['fecha_ultimo_periodo'] ?? ''));
        $fechaFin = trim((string)($_POST['fecha_fin_periodo'] ?? ''));
        $duracion = trim((string)($_POST['duracion_ciclo_dias'] ?? ''));
        $sintomas = trim((string)($_POST['sintomas_periodo'] ?? ''));
        $medicamento = isset($_POST['toma_medicamento']) ? 1 : 0;
        $anticonceptivo = isset($_POST['usa_anticonceptivo']) ? 1 : 0;
        $trastorno = isset($_POST['padece_trastorno_hormonal']) ? 1 : 0;
        $vidaSexual = isset($_POST['vida_sexual_activa']) ? 1 : 0;
        $activarNotif = isset($_POST['activar_notificaciones']) ? 1 : 0;

        $errors = [];
        if (!Validator::date($fecha)) $errors[] = 'La fecha del Último periodo es inválida.';
        if (Validator::isFutureDate($fecha)) $errors[] = 'La fecha del último periodo no puede ser posterior a hoy.';
        if ($fechaFin === '') $errors[] = 'La fecha de fin del periodo es obligatoria.';
        else {
            if (!Validator::date($fechaFin)) $errors[] = 'La fecha de fin del periodo es inválida.';
            if (Validator::date($fecha) && $fechaFin < $fecha) $errors[] = 'La fecha de fin del periodo no puede ser anterior al inicio.';
            if (Validator::isFutureDate($fechaFin)) $errors[] = 'La fecha de fin del periodo no puede ser posterior a hoy.';
        }
        if (!Validator::intRange($duracion, 15, 60)) $errors[] = 'La duración del ciclo debe estar entre 15 y 60 días.';
        if ($errors) { foreach ($errors as $e) set_flash('error', $e); redirect(base_url('/index.php?page=onboarding')); }

        $duracionInt = (int)$duracion;
        $irregular = ($duracionInt < 18 || $duracionInt > 45);

        $duracionDias = null;
        if ($fechaFin !== '') {
            $inicioPeriodo = new DateTime($fecha);
            $finPeriodo = new DateTime($fechaFin);
            $duracionDias = (int)$inicioPeriodo->diff($finPeriodo)->days + 1;
        }

        OnboardingModel::upsert($userId, [
            'fecha_ultimo_periodo' => $fecha,
            'duracion_ciclo_dias' => $duracionInt,
            'sintomas_periodo' => $sintomas !== '' ? $sintomas : null,
            'toma_medicamento' => $medicamento,
            'usa_anticonceptivo' => $anticonceptivo,
            'padece_trastorno_hormonal' => $trastorno,
            'vida_sexual_activa' => $vidaSexual,
        ]);

        // Crea el ciclo inicial o actualiza el que se creó desde este formulario.
        $cycles = CycleModel::allByUser($userId);
        $initialData = [
            'fecha_inicio' => $fecha,
            'fecha_fin' => $fechaFin !== '' ? $fechaFin : null,
            'duracion_dias' => $duracionDias,
            'duracion_ciclo_dias' => $duracionInt,
            'es_irregular' => $irregular,
            'notas' => 'Creado desde formulario inicial',
        ];
        if (!$cycles) {
            CycleModel::create($userId, $initialData);
        } elseif (count($cycles) === 1 && ($cycles[0]['notas'] ?? '') === 'Creado desde formulario inicial') {
            CycleModel::update((int)$cycles[0]['id'], $userId, $initialData);
        }

        // SP-01: con el ciclo inicial ya es posible mostrar una predicción aproximada.
        CycleController::generatePrediction($userId);

        // Notifications preference (RF-09) and simulated email (diagram note 2)
        $user = UserModel::findById($userId);
        if ($user) {
            UserModel::setReminders($userId, $activarNotif === 1);
            $user = UserModel::findById($userId);
            if ($user) Auth::login($user);
        }
        if ($activarNotif === 1) {
            NotificationModel::create($userId, [
                'tipo' => 'recordatorio_activado',
                'asunto' => 'Recordatorios del ciclo activados',
                'cuerpo' => 'Has activado los recordatorios del ciclo. Te avisaremos antes de tu próximo periodo.',
                'estado' => 'simulado',
            ]);
        }

        $msg = 'Formulario inicial guardado. Se generó tu plan inicial.';
        if ($irregular) $msg .= ' El ciclo fue marcado como irregular (fuera de 18-45 días).';
        if ($activarNotif === 1) $msg .= ' Recordatorios activados.';
        set_flash('success', $msg);
        redirect(base_url('/index.php?page=dashboard'));
    }
}
