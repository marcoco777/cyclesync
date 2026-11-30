<?php
declare(strict_types=1);

final class DashboardController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $context = CycleCalculator::forUser($userId);
        $cycles = $context['cycles'];
        $onboarding = $context['onboarding'];

        $latestCycle = CycleModel::latestByUser($userId);
        $today = date('Y-m-d');
        $phase = CycleCalculator::phaseAt($today, $cycles, $onboarding);
        $phaseInfo = PhaseInfo::get($phase);

        $prediction = PredictionModel::latestByUser($userId);
        $predictionSource = $prediction ? 'guardada' : null;
        if (!$prediction) {
            // Usuarias ya registradas antes del cambio: calculamos en lectura sin duplicar filas.
            $live = CycleCalculator::prediction($cycles, $onboarding);
            if ($live) {
                $prediction = $live;
                $predictionSource = 'calculada';
            }
        }

        view('dashboard/index', [
            'title' => 'Dashboard',
            'latestCycle' => $latestCycle,
            'prediction' => $prediction,
            'predictionSource' => $predictionSource,
            'recentSymptoms' => SymptomModel::recentByUser($userId, 5),
            'recentDiary' => DiaryModel::byUser($userId, 5),
            'phase' => $phase,
            'phaseInfo' => $phaseInfo,
        ]);
    }
}
