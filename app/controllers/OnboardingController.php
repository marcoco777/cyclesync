<?php
declare(strict_types=1);

final class OnboardingController {
    public static function show(): void {
        Auth::requireAuth();
        $existing = OnboardingModel::findByUser(Auth::id());
        view('onboarding/form', ['title' => 'Formulario inicial', 'existing' => $existing]);
    }

    public static function store(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $fecha = trim((string)($_POST['fecha_ultimo_periodo'] ?? ''));
        $duracion = trim((string)($_POST['duracion_ciclo_dias'] ?? ''));
        $sintomas = trim((string)($_POST['sintomas_periodo'] ?? ''));
        $medicamento = isset($_POST['toma_medicamento']) ? 1 : 0;
        $anticonceptivo = isset($_POST['usa_anticonceptivo']) ? 1 : 0;
        $trastorno = isset($_POST['padece_trastorno_hormonal']) ? 1 : 0;
        $vidaSexual = isset($_POST['vida_sexual_activa']) ? 1 : 0;
        $activarNotif = isset($_POST['activar_notificaciones']) ? 1 : 0;

        $errors = [];
        if (!Validator::date($fecha)) $errors[] = 'La fecha del ?ltimo periodo es inv?lida.';
        if (!Validator::intRange($duracion, 15, 60)) $errors[] = 'La duraci?n del ciclo debe estar entre 15 y 60 d?as.';
        if ($errors) { foreach ($errors as $e) set_flash('error', $e); redirect(base_url('/index.php?page=onboarding')); }

        $duracionInt = (int)$duracion;
        $irregular = ($duracionInt < 18 || $duracionInt > 45);

        OnboardingModel::upsert($userId, [
            'fecha_ultimo_periodo' => $fecha,
            'duracion_ciclo_dias' => $duracionInt,
            'sintomas_periodo' => $sintomas !== '' ? $sintomas : null,
            'toma_medicamento' => $medicamento,
            'usa_anticonceptivo' => $anticonceptivo,
            'padece_trastorno_hormonal' => $trastorno,
            'vida_sexual_activa' => $vidaSexual,
        ]);

        // Create initial cycle from onboarding (if user has no cycles yet)
        $latest = CycleModel::latestByUser($userId);
        if (!$latest) {
            CycleModel::create($userId, [
                'fecha_inicio' => $fecha,
                'fecha_fin' => null,
                'duracion_dias' => null,
                'duracion_ciclo_dias' => $duracionInt,
                'es_irregular' => $irregular,
                'notas' => 'Creado desde formulario inicial',
            ]);
        }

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
                'cuerpo' => 'Has activado los recordatorios del ciclo. Este env?o es simulado.',
                'estado' => 'simulado',
            ]);
        }

        $msg = 'Formulario inicial guardado. Se gener? tu plan inicial.';
        if ($irregular) $msg .= ' El ciclo fue marcado como irregular (fuera de 18-45 d?as).';
        if ($activarNotif === 1) $msg .= ' Recordatorios activados (simulados).';
        set_flash('success', $msg);
        redirect(base_url('/index.php?page=dashboard'));
    }
}
