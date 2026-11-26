<?php
declare(strict_types=1);

final class DiaryModel {
    private static function demo(): array { return $_SESSION['demo_diary'] ?? []; }
    public static function byUser(int $userId, int $limit = 30): array {
        if (Database::isDemo()) {
            $items=array_values(array_filter(self::demo(), fn($d)=>(int)$d['usuaria_id']===$userId));
            usort($items, fn($a,$b)=>strcmp($b['fecha'].$b['id'],$a['fecha'].$a['id']));
            return array_slice($items,0,$limit);
        }
        $stmt = Database::connection()->prepare('SELECT * FROM entradas_diario WHERE usuaria_id = ? ORDER BY fecha DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT); $stmt->bindValue(2, $limit, PDO::PARAM_INT); $stmt->execute(); return $stmt->fetchAll();
    }
    public static function upsert(int $userId, array $data): void {
        if (Database::isDemo()) {
            $items=self::demo(); $found=false;
            foreach($items as &$d){ if((int)$d['usuaria_id']===$userId && $d['fecha']===$data['fecha']){ $d=array_merge($d,$data); $found=true; break; } }
            if(!$found){ $id=count($items)?max(array_column($items,'id'))+1:1; $items[]=['id'=>$id,'usuaria_id'=>$userId]+$data; }
            $_SESSION['demo_diary']=$items; return;
        }
        $sql = 'INSERT INTO entradas_diario (usuaria_id, fecha, estado_animo, emocion, nota) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE estado_animo = VALUES(estado_animo), emocion = VALUES(emocion), nota = VALUES(nota)';
        $stmt = Database::connection()->prepare($sql); $stmt->execute([$userId, $data['fecha'], $data['estado_animo'], $data['emocion'], $data['nota']]);
    }
    public static function byUserDate(int $userId, string $date): ?array {
        if (Database::isDemo()) { foreach(self::demo() as $d) if((int)$d['usuaria_id']===$userId && $d['fecha']===$date) return $d; return null; }
        $stmt = Database::connection()->prepare('SELECT * FROM entradas_diario WHERE usuaria_id = ? AND fecha = ? LIMIT 1');
        $stmt->execute([$userId, $date]); $row=$stmt->fetch(); return $row ?: null;
    }
}
