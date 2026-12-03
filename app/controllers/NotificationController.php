<?php
declare(strict_types=1);

final class NotificationController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $user = UserModel::findById($userId);
        $notifications = NotificationModel::recentByUser($userId);
        view('notifications/index', [
            'title' => 'Notificaciones',
            'user' => $user,
            'notifications' => $notifications,
        ]);
    }

    public static function toggle(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $active = isset($_POST['recordatorios_activos']) && $_POST['recordatorios_activos'] === '1';
        UserModel::setReminders($userId, $active);
        $user = UserModel::findById($userId);
        if ($user) Auth::login($user);

        if ($active) {
            NotificationModel::create($userId, [
                'tipo' => 'recordatorio_activado',
                'asunto' => 'Recordatorios activados',
                'cuerpo' => 'Has activado los recordatorios de CycleSync+. Te avisaremos antes de tu próximo periodo.',
                'estado' => 'simulado',
            ]);
            set_flash('success', 'Recordatorios activados correctamente.');
        } else {
            set_flash('success', 'Recordatorios desactivados. No se generarán notificaciones.');
        }
        redirect(base_url('/index.php?page=notifications'));
    }
}
