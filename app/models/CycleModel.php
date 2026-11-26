<?php
declare(strict_types=1);

final class CycleModel {
    public static function allByUser(int $userId): array {
        $stmt = Database::connection()->prepare('SELECT * FROM ciclos WHERE usuaria_id = ? ORDER BY fecha_inicio DESC, id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function create(int $userId, array $data): int {
        $stmt = Database::connection()->prepare('INSERT INTO ciclos (usuaria_id, fecha_inicio, fecha_fin, duracion_dias, duracion_ciclo_dias, es_irregular, notas) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['duracion_dias'],
            $data['duracion_ciclo_dias'],
            $data['es_irregular'] ? 1 : 0,
            $data['notas'] ?? null,
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function latestByUser(int $userId): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM ciclos WHERE usuaria_id = ? ORDER BY fecha_inicio DESC, id DESC LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function countCompleteByUser(int $userId): int {
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM ciclos WHERE usuaria_id = ? AND fecha_inicio IS NOT NULL AND fecha_fin IS NOT NULL');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function averageCycleLength(int $userId): ?float {
        $stmt = Database::connection()->prepare('SELECT AVG(duracion_ciclo_dias) FROM ciclos WHERE usuaria_id = ? AND duracion_ciclo_dias IS NOT NULL');
        $stmt->execute([$userId]);
        $avg = $stmt->fetchColumn();
        return $avg !== null ? (float)$avg : null;
    }

    public static function findForUser(int $userId, int $cycleId): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM ciclos WHERE id = ? AND usuaria_id = ? LIMIT 1');
        $stmt->execute([$cycleId, $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
