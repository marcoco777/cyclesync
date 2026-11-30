<?php
declare(strict_types=1);

final class AccountController {
    public static function show(): void {
        Auth::requireAuth();
        view('account/index', ['title' => 'Mi cuenta']);
    }

    /** SP-04: borrar registros sin cerrar la cuenta. */
    public static function deleteData(): void {
        Auth::requireAuth();
        require_post();

        $userId = Auth::id();
        if ($userId === null) {
            redirect(base_url('/index.php'));
        }

        AccountModel::deleteData($userId);
        set_flash('success', 'Tus registros fueron eliminados. Tu cuenta sigue activa.');
        redirect(base_url('/index.php?page=dashboard'));
    }

    /** SP-04: borrar registros y la cuenta de forma definitiva. */
    public static function deleteAccount(): void {
        Auth::requireAuth();
        require_post();

        $userId = Auth::id();
        if ($userId === null) {
            redirect(base_url('/index.php'));
        }

        AccountModel::deleteAccount($userId);
        Auth::logout();
        session_start();
        set_flash('success', 'Tu cuenta y todos sus datos fueron eliminados.');
        redirect(base_url('/index.php'));
    }
}
