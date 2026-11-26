<?php
declare(strict_types=1);

final class NotificationModel {
    public static function create(int $userId, array $data): void {
        $stmt = Database::connection()->prepare('INSERT INTO notificaciones (usuaria_id, tipo, asunto, cuerpo, canal, estado, programada_para, enviada_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $data['tipo'],
            $data['asunto'],
            $data['cuerpo'],
            $data['canal'] ?? 'email_simulado',
            $data['estado'] ?? 'simulado',
            $data['programada_para'] ?? null,
            $data['enviada_en'] ?? date('Y-m-d H:i:s'),
        ]);
    }

    public static function recentByUser(int $userId, int $limit = 20): array {
        $stmt = Database::connection()->prepare('SELECT * FROM notificaciones WHERE usuaria_id = ? ORDER BY creado_en DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
