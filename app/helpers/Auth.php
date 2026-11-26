<?php
declare(strict_types=1);

final class Auth {
    public static function user(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int {
        $user = self::user();
        return $user ? (int)$user['id'] : null;
    }

    public static function check(): bool {
        return self::id() !== null;
    }

    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'nombre' => $user['nombre'],
            'correo' => $user['correo'],
            'recordatorios_activos' => (int)($user['recordatorios_activos'] ?? 0),
        ];
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function requireAuth(): void {
        if (!self::check()) {
            set_flash('error', 'Debes iniciar sesi?n.');
            redirect(base_url('/index.php?page=login'));
        }
    }
}
