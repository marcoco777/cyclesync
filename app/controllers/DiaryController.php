<?php
declare(strict_types=1);

final class DiaryController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $entries = DiaryModel::byUser($userId);
        view('diary/index', ['title' => 'Diario emocional', 'entries' => $entries]);
    }

    public static function store(): void {
        Auth::requireAuth();
        require_post();
        $userId = Auth::id();
        $fecha = trim((string)($_POST['fecha'] ?? ''));
        $estado = trim((string)($_POST['estado_animo'] ?? ''));
        $emocion = trim((string)($_POST['emocion'] ?? ''));
        $nota = trim((string)($_POST['nota'] ?? ''));

        $errors = [];
        if (!Validator::date($fecha)) $errors[] = 'La fecha es inválida.';
        if (!Validator::required($estado)) $errors[] = 'El estado de ?nimo es obligatorio.';
        if (!Validator::required($emocion)) $errors[] = 'La emoci?n es obligatoria.';
        if ($errors) { foreach($errors as $e) set_flash('error', $e); redirect(base_url('/index.php?page=diary')); }

        DiaryModel::upsert($userId, [
            'fecha' => $fecha,
            'estado_animo' => $estado,
            'emocion' => $emocion,
            'nota' => $nota,
        ]);
        set_flash('success', 'Entrada de diario guardada.');
        redirect(base_url('/index.php?page=diary'));
    }
}
