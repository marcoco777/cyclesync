<?php
declare(strict_types=1);

final class RelacionesSexualesModel {
    private static function demo(): array { return $_SESSION['demo_relaciones_sexuales'] ?? []; }

    /** Fechas con registro de relaciones sexuales dentro de un rango, en formato Y-m-d. */
    public static function datesByUser(int $userId, string $start, string $end): array {
        if (Database::isDemo()) {
            $items = array_values(array_filter(
                self::demo(),
                fn($c) => (int)$c['usuaria_id'] === $userId && $c['fecha'] >= $start && $c['fecha'] <= $end
            ));
            usort($items, fn($a, $b) => strcmp($a['fecha'], $b['fecha']));
            return array_column($items, 'fecha');
        }
        $stmt = Database::connection()->prepare(
            'SELECT fecha FROM registros_relaciones_sexuales WHERE usuaria_id = ? AND fecha BETWEEN ? AND ? ORDER BY fecha'
        );
        $stmt->execute([$userId, $start, $end]);
        return array_column($stmt->fetchAll(), 'fecha');
    }

    public static function has(int $userId, string $date): bool {
        if (Database::isDemo()) {
            foreach (self::demo() as $c) {
                if ((int)$c['usuaria_id'] === $userId && $c['fecha'] === $date) return true;
            }
            return false;
        }
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM registros_relaciones_sexuales WHERE usuaria_id = ? AND fecha = ? LIMIT 1'
        );
        $stmt->execute([$userId, $date]);
        return (bool)$stmt->fetchColumn();
    }

    public static function set(int $userId, string $date): void {
        if (Database::isDemo()) {
            $items = self::demo();
            foreach ($items as $c) {
                if ((int)$c['usuaria_id'] === $userId && $c['fecha'] === $date) return;
            }
            $id = count($items) ? max(array_column($items, 'id')) + 1 : 1;
            $items[] = ['id' => $id, 'usuaria_id' => $userId, 'fecha' => $date];
            $_SESSION['demo_relaciones_sexuales'] = $items;
            return;
        }
        $stmt = Database::connection()->prepare(
            'INSERT INTO registros_relaciones_sexuales (usuaria_id, fecha) VALUES (?, ?) ON DUPLICATE KEY UPDATE fecha = VALUES(fecha)'
        );
        $stmt->execute([$userId, $date]);
    }

    public static function delete(int $userId, string $date): void {
        if (Database::isDemo()) {
            $_SESSION['demo_relaciones_sexuales'] = array_values(array_filter(
                self::demo(),
                fn($c) => !((int)$c['usuaria_id'] === $userId && $c['fecha'] === $date)
            ));
            return;
        }
        $stmt = Database::connection()->prepare('DELETE FROM registros_relaciones_sexuales WHERE usuaria_id = ? AND fecha = ?');
        $stmt->execute([$userId, $date]);
    }
}
