<?php
declare(strict_types=1);

final class AuthController {
    public static function showRegister(): void {
        view('auth/register', ['title' => 'Crear cuenta']);
    }

    public static function showLogin(): void {
        view('auth/login', ['title' => 'Iniciar sesión']);
    }

    public static function register(): void {
        require_post();
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $correo = strtolower(trim((string)($_POST['correo'] ?? '')));
        $edad = trim((string)($_POST['edad'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $password2 = (string)($_POST['password_confirmation'] ?? '');

        $errors = [];
        if (!Validator::required($nombre)) $errors[] = 'El nombre es obligatorio.';
        if (!Validator::email($correo)) $errors[] = 'El correo no tiene un formato válido.';
        if ($edad !== '' && !Validator::intRange($edad, 10, 99)) $errors[] = 'La edad debe ser válida.';
        if (strlen($password) < 8) $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
        if ($password !== $password2) $errors[] = 'Las contraseñas no coinciden.';
        if (!$errors && UserModel::findByEmail($correo)) $errors[] = 'La dirección de correo ya está registrada.';

        if ($errors) {
            foreach ($errors as $e) set_flash('error', $e);
            redirect(base_url('/index.php?page=register'));
        }

        $token = bin2hex(random_bytes(32));
        $id = UserModel::create([
            'nombre' => $nombre,
            'correo' => $correo,
            'contrasena_hash' => password_hash($password, PASSWORD_DEFAULT),
            'edad' => $edad === '' ? null : (int)$edad,
            'token_confirmacion' => $token,
        ]);

        NotificationModel::create($id, [
            'tipo' => 'confirmacion_cuenta',
            'asunto' => 'Confirma tu cuenta CycleSync+',
            'cuerpo' => 'Simulación de correo. Usa este enlace para confirmar: ' . base_url('/index.php?page=confirm&token=' . $token),
            'estado' => 'simulado',
        ]);

        set_flash('success', 'Cuenta creada. Inicia sesión para completar tu formulario inicial. Se simuló el envío de confirmación por correo.');
        redirect(base_url('/index.php?page=login'));
    }

    public static function login(): void {
        require_post();
        $correo = strtolower(trim((string)($_POST['correo'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $user = UserModel::findByEmail($correo);
        if (!$user || !password_verify($password, $user['contrasena_hash'])) {
            set_flash('error', 'Credenciales inválidas.');
            redirect(base_url('/index.php?page=login'));
        }
        Auth::login($user);
        set_flash('success', 'Sesión iniciada correctamente.');
        $onboarding = OnboardingModel::findByUser((int)$user['id']);
        $hasCycles = CycleModel::latestByUser((int)$user['id']) !== null;
        redirect(base_url(($onboarding || $hasCycles) ? '/index.php?page=dashboard' : '/index.php?page=onboarding'));
    }

    public static function logout(): void {
        require_post();
        Auth::logout();
        set_flash('success', 'Sesión cerrada.');
        redirect(base_url('/index.php?page=login'));
    }

    public static function confirm(): void {
        $token = trim((string)($_GET['token'] ?? ''));
        if ($token === '' || !UserModel::confirmByToken($token)) {
            set_flash('error', 'Token de confirmación inválido o ya utilizado.');
            redirect(base_url('/index.php?page=login'));
        }
        set_flash('success', 'Correo confirmado correctamente.');
        redirect(base_url('/index.php?page=login'));
    }
}
