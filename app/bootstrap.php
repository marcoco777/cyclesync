<?php
declare(strict_types=1);

ini_set('default_charset', 'UTF-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}
if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}

session_start();

$configApp = require __DIR__ . '/config/app.php';
date_default_timezone_set($configApp['timezone'] ?? 'UTC');

require_once __DIR__ . '/helpers/helpers.php';
require_once __DIR__ . '/helpers/Database.php';
require_once __DIR__ . '/helpers/Auth.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/helpers/MoodOptions.php';
require_once __DIR__ . '/helpers/CycleCalculator.php';
require_once __DIR__ . '/helpers/PhaseInfo.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/CycleModel.php';
require_once __DIR__ . '/models/SymptomModel.php';
require_once __DIR__ . '/models/DiaryModel.php';
require_once __DIR__ . '/models/RelacionesSexualesModel.php';
require_once __DIR__ . '/models/PredictionModel.php';
require_once __DIR__ . '/models/RecommendationModel.php';
require_once __DIR__ . '/models/NotificationModel.php';
require_once __DIR__ . '/models/OnboardingModel.php';
require_once __DIR__ . '/models/AccountModel.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/CycleController.php';
require_once __DIR__ . '/controllers/DiaryController.php';
require_once __DIR__ . '/controllers/RecommendationController.php';
require_once __DIR__ . '/controllers/NotificationController.php';
require_once __DIR__ . '/controllers/OnboardingController.php';
require_once __DIR__ . '/controllers/AccountController.php';
