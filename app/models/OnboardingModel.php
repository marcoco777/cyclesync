<?php
declare(strict_types=1);

final class OnboardingModel {
    public static function findByUser(int $userId): ?array {
        if (Database::isDemo()) {
            $row = $_SESSION['demo_onboarding'] ?? null;
            return ($row && (int)$row['usuaria_id'] === $userId) ? $row : null;
        }
        $stmt = Database::connection()->prepare('SELECT * FROM formularios_iniciales WHERE usuaria_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function upsert(int $userId, array $data): void {
        if (Database::isDemo()) {
            $_SESSION['demo_onboarding'] = ['id'=>1,'usuaria_id'=>$userId] + $data;
            return;
        }
        $sql = 'INSERT INTO formularios_iniciales (usuaria_id, fecha_ultimo_periodo, duracion_ciclo_dias, sintomas_periodo, toma_medicamento, usa_anticonceptivo, padece_trastorno_hormonal, vida_sexual_activa)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE fecha_ultimo_periodo=VALUES(fecha_ultimo_periodo), duracion_ciclo_dias=VALUES(duracion_ciclo_dias), sintomas_periodo=VALUES(sintomas_periodo), toma_medicamento=VALUES(toma_medicamento), usa_anticonceptivo=VALUES(usa_anticonceptivo), padece_trastorno_hormonal=VALUES(padece_trastorno_hormonal), vida_sexual_activa=VALUES(vida_sexual_activa)';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            $userId,
            $data['fecha_ultimo_periodo'],
            $data['duracion_ciclo_dias'],
            $data['sintomas_periodo'],
            $data['toma_medicamento'],
            $data['usa_anticonceptivo'],
            $data['padece_trastorno_hormonal'],
            $data['vida_sexual_activa'],
        ]);
    }
}
