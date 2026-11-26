<?php
declare(strict_types=1);

final class RecommendationController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $latestCycle = CycleModel::latestByUser($userId);
        $phase = null;
        if ($latestCycle) {
            $phase = self::estimatePhase($latestCycle['fecha_inicio']);
        }
        $recommendations = RecommendationModel::forPhase($phase);
        view('recommendations/index', [
            'title' => 'Recomendaciones',
            'phase' => $phase,
            'recommendations' => $recommendations,
        ]);
    }

    private static function estimatePhase(string $fechaInicio): string {
        $start = new DateTime($fechaInicio);
        $today = new DateTime('today');
        $days = (int)$start->diff($today)->days;
        $dayInCycle = ($days % 28) + 1; // Provisional, pendiente SP-02
        if ($dayInCycle <= 5) return 'Menstrual';
        if ($dayInCycle <= 13) return 'Folicular';
        if ($dayInCycle <= 15) return 'Ovulaci?n';
        return 'L?tea';
    }
}
