<?php
declare(strict_types=1);

final class CycleModel {
    private static function demo(): array { return $_SESSION['demo_cycles'] ?? []; }
    private static function saveDemo(array $items): void { $_SESSION['demo_cycles'] = array_values($items); }

    public static function allByUser(int $userId): array {
        if (Database::isDemo()) {
            $items = array_filter(self::demo(), fn($c) => (int)$c['usuaria_id'] === $userId);
            usort($items, fn($a,$b) => strcmp($b['fecha_inicio'].$b['id'], $a['fecha_inicio'].$a['id']));
            return $items;
        }
        $stmt = Database::connection()->prepare('SELECT * FROM ciclos WHERE usuaria_id = ? ORDER BY fecha_inicio DESC, id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function create(int $userId, array $data): int {
        if (Database::isDemo()) {
            $items = self::demo();
            $id = count($items) ? max(array_column($items, 'id')) + 1 : 1;
            $items[] = [
                'id'=>$id,'usuaria_id'=>$userId,'fecha_inicio'=>$data['fecha_inicio'],'fecha_fin'=>$data['fecha_fin'],
                'duracion_dias'=>$data['duracion_dias'],'duracion_ciclo_dias'=>$data['duracion_ciclo_dias'],
                'es_irregular'=>$data['es_irregular']?1:0,'notas'=>$data['notas'] ?? null
            ];
            self::saveDemo($items);
            return $id;
        }
        $stmt = Database::connection()->prepare('INSERT INTO ciclos (usuaria_id, fecha_inicio, fecha_fin, duracion_dias, duracion_ciclo_dias, es_irregular, notas) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId,$data['fecha_inicio'],$data['fecha_fin'],$data['duracion_dias'],$data['duracion_ciclo_dias'],$data['es_irregular']?1:0,$data['notas'] ?? null]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, int $userId, array $data): bool {
        if (Database::isDemo()) {
            $items = self::demo();
            foreach ($items as &$item) {
                if ((int)$item['id'] === $id && (int)$item['usuaria_id'] === $userId) {
                    $item['fecha_inicio'] = $data['fecha_inicio'];
                    $item['fecha_fin'] = $data['fecha_fin'];
                    $item['duracion_dias'] = $data['duracion_dias'];
                    $item['duracion_ciclo_dias'] = $data['duracion_ciclo_dias'];
                    $item['es_irregular'] = $data['es_irregular'] ? 1 : 0;
                    $item['notas'] = $data['notas'] ?? ($item['notas'] ?? null);
                    self::saveDemo($items);
                    return true;
                }
            }
            return false;
        }
        $stmt = Database::connection()->prepare(
            'UPDATE ciclos
             SET fecha_inicio = ?, fecha_fin = ?, duracion_dias = ?, duracion_ciclo_dias = ?, es_irregular = ?, notas = ?
             WHERE id = ? AND usuaria_id = ?'
        );
        $stmt->execute([
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['duracion_dias'],
            $data['duracion_ciclo_dias'],
            $data['es_irregular'] ? 1 : 0,
            $data['notas'] ?? null,
            $id,
            $userId,
        ]);
        return true;
    }

    public static function latestByUser(int $userId): ?array {
        $all = self::allByUser($userId);
        return $all[0] ?? null;
    }

    /**
     * Busca un ciclo ya registrado cuyo periodo se solape con el rango indicado.
     * Si no hay fecha de fin, se considera ocupado solo el día de inicio.
     */
    public static function findOverlap(int $userId, string $inicio, ?string $fin = null): ?array {
        $rangoFin = $fin ?? $inicio;

        if (Database::isDemo()) {
            foreach (self::allByUser($userId) as $cycle) {
                if (empty($cycle['fecha_inicio'])) {
                    continue;
                }
                $existenteInicio = (string)$cycle['fecha_inicio'];
                $existenteFin = !empty($cycle['fecha_fin']) ? (string)$cycle['fecha_fin'] : $existenteInicio;
                if ($existenteInicio <= $rangoFin && $existenteFin >= $inicio) {
                    return $cycle;
                }
            }
            return null;
        }

        $stmt = Database::connection()->prepare(
            'SELECT * FROM ciclos
             WHERE usuaria_id = ?
               AND fecha_inicio <= ?
               AND COALESCE(fecha_fin, fecha_inicio) >= ?
             ORDER BY fecha_inicio ASC, id ASC
             LIMIT 1'
        );
        $stmt->execute([$userId, $rangoFin, $inicio]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function countCompleteByUser(int $userId): int {
        if (Database::isDemo()) {
            return count(array_filter(self::demo(), fn($c) => (int)$c['usuaria_id']===$userId && !empty($c['fecha_inicio']) && !empty($c['fecha_fin'])));
        }
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM ciclos WHERE usuaria_id = ? AND fecha_inicio IS NOT NULL AND fecha_fin IS NOT NULL');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function averageCycleLength(int $userId): ?float {
        if (Database::isDemo()) {
            $vals = array_values(array_filter(array_map(fn($c)=> (int)$c['usuaria_id']===$userId ? $c['duracion_ciclo_dias'] : null, self::demo()), fn($v)=>$v!==null));
            if (!$vals) return null;
            return array_sum($vals) / count($vals);
        }
        $stmt = Database::connection()->prepare('SELECT AVG(duracion_ciclo_dias) FROM ciclos WHERE usuaria_id = ? AND duracion_ciclo_dias IS NOT NULL');
        $stmt->execute([$userId]);
        $avg = $stmt->fetchColumn();
        return $avg !== null ? (float)$avg : null;
    }

    public static function findForUser(int $userId, int $cycleId): ?array {
        if (Database::isDemo()) {
            foreach (self::demo() as $c) if ((int)$c['id']===$cycleId && (int)$c['usuaria_id']===$userId) return $c;
            return null;
        }
        $stmt = Database::connection()->prepare('SELECT * FROM ciclos WHERE id = ? AND usuaria_id = ? LIMIT 1');
        $stmt->execute([$cycleId, $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
