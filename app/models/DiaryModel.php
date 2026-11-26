<?php
declare(strict_types=1);

final class DiaryModel {
    public static function byUser(int $userId, int $limit = 30): array {
        $stmt = Database::connection()->prepare('SELECT * FROM entradas_diario WHERE usuaria_id = ? ORDER BY fecha DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function upsert(int $userId, array $data): void {
        $sql = 'INSERT INTO entradas_diario (usuaria_id, fecha, estado_animo, emocion, nota)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE estado_animo = VALUES(estado_animo), emocion = VALUES(emocion), nota = VALUES(nota)';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$userId, $data['fecha'], $data['estado_animo'], $data['emocion'], $data['nota']]);
    }

    public static function byUserDate(int $userId, string $date): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM entradas_diario WHERE usuaria_id = ? AND fecha = ? LIMIT 1');
        $stmt->execute([$userId, $date]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
