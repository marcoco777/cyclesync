<?php
declare(strict_types=1);

final class SymptomModel {
    private static function demo(): array { return $_SESSION['demo_symptoms'] ?? []; }
    public static function create(int $userId, array $data): void {
        if (Database::isDemo()) {
            $items = self::demo(); $id = count($items)?max(array_column($items,'id'))+1:1;
            $items[] = ['id'=>$id,'usuaria_id'=>$userId,'ciclo_id'=>$data['ciclo_id'],'fecha'=>$data['fecha'],'tipo_sintoma'=>$data['tipo_sintoma'],'intensidad'=>$data['intensidad'],'notas'=>$data['notas'] ?? null];
            $_SESSION['demo_symptoms']=$items; return;
        }
        $stmt = Database::connection()->prepare('INSERT INTO sintomas (usuaria_id, ciclo_id, fecha, tipo_sintoma, intensidad, notas) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId,$data['ciclo_id'],$data['fecha'],$data['tipo_sintoma'],$data['intensidad'],$data['notas'] ?? null]);
    }
    public static function byUserDate(int $userId, string $date): array {
        if (Database::isDemo()) return array_values(array_filter(self::demo(), fn($s)=>(int)$s['usuaria_id']===$userId && $s['fecha']===$date));
        $stmt = Database::connection()->prepare('SELECT * FROM sintomas WHERE usuaria_id = ? AND fecha = ? ORDER BY id DESC');
        $stmt->execute([$userId, $date]); return $stmt->fetchAll();
    }
    public static function recentByUser(int $userId, int $limit = 20): array {
        if (Database::isDemo()) {
            $items = array_values(array_filter(self::demo(), fn($s)=>(int)$s['usuaria_id']===$userId));
            usort($items, fn($a,$b)=>strcmp($b['fecha'].$b['id'],$a['fecha'].$a['id']));
            return array_slice($items,0,$limit);
        }
        $stmt = Database::connection()->prepare('SELECT * FROM sintomas WHERE usuaria_id = ? ORDER BY fecha DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT); $stmt->bindValue(2, $limit, PDO::PARAM_INT); $stmt->execute(); return $stmt->fetchAll();
    }
}
