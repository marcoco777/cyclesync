<?php
declare(strict_types=1);

final class SymptomModel {
    public static function create(int $userId, array $data): void {
        $stmt = Database::connection()->prepare('INSERT INTO sintomas (usuaria_id, ciclo_id, fecha, tipo_sintoma, intensidad, notas) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $data['ciclo_id'],
            $data['fecha'],
            $data['tipo_sintoma'],
            $data['intensidad'],
            $data['notas'] ?? null,
        ]);
    }

    public static function byUserDate(int $userId, string $date): array {
        $stmt = Database::connection()->prepare('SELECT * FROM sintomas WHERE usuaria_id = ? AND fecha = ? ORDER BY id DESC');
        $stmt->execute([$userId, $date]);
        return $stmt->fetchAll();
    }

    public static function recentByUser(int $userId, int $limit = 20): array {
        $stmt = Database::connection()->prepare('SELECT * FROM sintomas WHERE usuaria_id = ? ORDER BY fecha DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
