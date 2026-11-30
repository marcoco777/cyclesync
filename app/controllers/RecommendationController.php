<?php
declare(strict_types=1);

final class RecommendationController {
    public static function index(): void {
        Auth::requireAuth();
        $userId = Auth::id();
        $context = CycleCalculator::forUser($userId);
        $phase = CycleCalculator::phaseAt(date('Y-m-d'), $context['cycles'], $context['onboarding']);
        $phaseInfo = PhaseInfo::get($phase);
        $recommendations = RecommendationModel::forPhase($phase);

        view('recommendations/index', [
            'title' => 'Recomendaciones',
            'phase' => $phase,
            'phaseInfo' => $phaseInfo,
            'recommendations' => $recommendations,
        ]);
    }
}
