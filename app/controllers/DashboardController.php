<?php
declare(strict_types=1);

final class DashboardController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $latestCycle = CycleModel::latestByUser($userId);
        $prediction = PredictionModel::latestByUser($userId);
        $recentSymptoms = SymptomModel::recentByUser($userId, 5);
        $recentDiary = DiaryModel::byUser($userId, 5);
        $phase = $latestCycle ? RecommendationControllerPhase::estimate($latestCycle['fecha_inicio']) : null;
        view('dashboard/index', [
            'title' => 'Dashboard',
            'latestCycle' => $latestCycle,
            'prediction' => $prediction,
            'recentSymptoms' => $recentSymptoms,
            'recentDiary' => $recentDiary,
            'phase' => $phase,
        ]);
    }
}

final class RecommendationControllerPhase {
    public static function estimate(string $fechaInicio): string {
        $start = new DateTime($fechaInicio);
        $today = new DateTime('today');
        $days = (int)$start->diff($today)->days;
        $dayInCycle = ($days % 28) + 1;
        if ($dayInCycle <= 5) return 'Menstrual';
        if ($dayInCycle <= 13) return 'Folicular';
        if ($dayInCycle <= 15) return 'Ovulación';
        return 'L?tea';
    }
}
