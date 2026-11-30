<?php
declare(strict_types=1);

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

function base_url(string $path = ''): string {
    $config = require __DIR__ . '/../config/app.php';
    $base = rtrim($config['base_url'] ?? '', '/');
    $path = '/' . ltrim($path, '/');
    return $base . ($path === '/' ? '' : $path);
}

function view(string $name, array $data = []): void {
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/../views/' . $name . '.php';
    require __DIR__ . '/../views/layout.php';
}

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function old(string $key, mixed $default = ''): mixed {
    return $_POST[$key] ?? $default;
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array {
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Muestra una fuente oficial como enlace cuando es una URL; si no, como texto. */
function source_link(?string $source): string {
    $source = trim((string)$source);
    if ($source === '') {
        return '';
    }
    if (filter_var($source, FILTER_VALIDATE_URL)) {
        return '<p><small><a href="' . e($source) . '" target="_blank" rel="noopener noreferrer">Fuente oficial</a></small></p>';
    }
    return '<p><small class="muted">' . e($source) . '</small></p>';
}

function verify_csrf(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('CSRF token inválido.');
    }
}

function method_is(string $method): bool {
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === strtoupper($method);
}

function require_post(): void {
    if (!method_is('POST')) {
        http_response_code(405);
        exit('Método no permitido.');
    }
    verify_csrf();
}
