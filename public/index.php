<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? null;

try {
    if ($action) {
        switch ($action) {
            case 'register': AuthController::register(); break;
            case 'login': AuthController::login(); break;
            case 'logout': AuthController::logout(); break;
            case 'cycle.store': CycleController::store(); break;
            case 'symptom.store': CycleController::storeSymptom(); break;
            case 'relaciones_sexuales.save': CycleController::saveRelacionesSexuales(); break;
            case 'diary.store': DiaryController::store(); break;
            case 'notifications.toggle': NotificationController::toggle(); break;
            case 'onboarding.store': OnboardingController::store(); break;
            case 'account.delete-data': AccountController::deleteData(); break;
            case 'account.delete-account': AccountController::deleteAccount(); break;
            default:
                http_response_code(404);
                echo 'Acción no encontrada';
                exit;
        }
    }

    switch ($page) {
        case 'home':
            if (Auth::check()) redirect(base_url('/index.php?page=dashboard'));
            view('home', ['title' => 'Inicio']);
            break;
        case 'register':
            if (Auth::check()) redirect(base_url('/index.php?page=dashboard'));
            AuthController::showRegister();
            break;
        case 'login':
            if (Auth::check()) redirect(base_url('/index.php?page=dashboard'));
            AuthController::showLogin();
            break;
        case 'confirm':
            AuthController::confirm();
            break;
        case 'dashboard':
            DashboardController::index();
            break;
        case 'cycles':
            CycleController::index();
            break;
        case 'diary':
            DiaryController::index();
            break;
        case 'recommendations':
            RecommendationController::index();
            break;
        case 'notifications':
            NotificationController::index();
            break;
        case 'onboarding':
            OnboardingController::show();
            break;
        case 'account':
            AccountController::show();
            break;
        default:
            http_response_code(404);
            view('home', ['title' => 'Inicio']);
    }
} catch (Throwable $e) {
    error_log('[CycleSync] ' . $e->getMessage());
    http_response_code(500);
    $msg = 'Ocurrió un error interno.';
    if (ini_get('display_errors')) { $msg .= ' ' . $e->getMessage(); }
    if (!headers_sent()) {
        echo '<h1>Error</h1><p>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}
