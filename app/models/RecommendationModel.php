<?php
declare(strict_types=1);

final class RecommendationModel {
    public static function forPhase(?string $phase): array {
        $stmt = Database::connection()->prepare('SELECT * FROM recomendaciones WHERE usuaria_id IS NULL AND (fase_objetivo = ? OR ? IS NULL) ORDER BY id ASC LIMIT 10');
        $stmt->execute([$phase, $phase]);
        return $stmt->fetchAll();
    }

    public static function allGeneral(): array {
        $stmt = Database::connection()->query('SELECT * FROM recomendaciones WHERE usuaria_id IS NULL ORDER BY fase_objetivo, id ASC');
        return $stmt->fetchAll();
    }
}
