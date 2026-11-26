<?php
declare(strict_types=1);

final class PredictionModel {
    public static function create(int $userId, ?int $cycleId, array $data): void {
        if (Database::isDemo()) {
            $items=$_SESSION['demo_predictions'] ?? []; $id=count($items)?max(array_column($items,'id'))+1:1;
            $items[]=['id'=>$id,'usuaria_id'=>$userId,'ciclo_id'=>$cycleId,'fecha_proximo_periodo'=>$data['fecha_proximo_periodo'],'fecha_ovulacion'=>$data['fecha_ovulacion'],'ventana_fertil_inicio'=>$data['ventana_fertil_inicio'],'ventana_fertil_fin'=>$data['ventana_fertil_fin'],'es_aproximada'=>1,'metodo'=>$data['metodo']??'promedio_simple','creado_en'=>date('Y-m-d H:i:s')];
            $_SESSION['demo_predictions']=$items; return;
        }
        $stmt = Database::connection()->prepare('INSERT INTO predicciones (usuaria_id, ciclo_id, fecha_proximo_periodo, fecha_ovulacion, ventana_fertil_inicio, ventana_fertil_fin, es_aproximada, metodo) VALUES (?, ?, ?, ?, ?, ?, 1, ?)');
        $stmt->execute([$userId,$cycleId,$data['fecha_proximo_periodo'],$data['fecha_ovulacion'],$data['ventana_fertil_inicio'],$data['ventana_fertil_fin'],$data['metodo'] ?? 'promedio_simple']);
    }
    public static function latestByUser(int $userId): ?array {
        if (Database::isDemo()) {
            $items=array_values(array_filter($_SESSION['demo_predictions'] ?? [], fn($p)=>(int)$p['usuaria_id']===$userId));
            usort($items, fn($a,$b)=>strcmp($b['creado_en'].$b['id'],$a['creado_en'].$a['id']));
            return $items[0] ?? null;
        }
        $stmt = Database::connection()->prepare('SELECT * FROM predicciones WHERE usuaria_id = ? ORDER BY creado_en DESC, id DESC LIMIT 1');
        $stmt->execute([$userId]); $row=$stmt->fetch(); return $row ?: null;
    }
}
