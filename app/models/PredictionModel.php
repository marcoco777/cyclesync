<?php
declare(strict_types=1);

final class PredictionModel {
    public static function create(int $userId, ?int $cycleId, array $data): void {
        $stmt = Database::connection()->prepare('INSERT INTO predicciones (usuaria_id, ciclo_id, fecha_proximo_periodo, fecha_ovulacion, ventana_fertil_inicio, ventana_fertil_fin, es_aproximada, metodo) VALUES (?, ?, ?, ?, ?, ?, 1, ?)');
        $stmt->execute([
            $userId,
            $cycleId,
            $data['fecha_proximo_periodo'],
            $data['fecha_ovulacion'],
            $data['ventana_fertil_inicio'],
            $data['ventana_fertil_fin'],
            $data['metodo'] ?? 'promedio_simple',
        ]);
    }

    public static function latestByUser(int $userId): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM predicciones WHERE usuaria_id = ? ORDER BY creado_en DESC, id DESC LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
