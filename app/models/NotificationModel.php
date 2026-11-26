<?php
declare(strict_types=1);

final class NotificationModel {
    public static function create(int $userId, array $data): void {
        if (Database::isDemo()) {
            $items=$_SESSION['demo_notifications'] ?? []; $id=count($items)?max(array_column($items,'id'))+1:1;
            $items[]=['id'=>$id,'usuaria_id'=>$userId,'tipo'=>$data['tipo'],'asunto'=>$data['asunto'],'cuerpo'=>$data['cuerpo'],'canal'=>$data['canal']??'email_simulado','estado'=>$data['estado']??'simulado','programada_para'=>$data['programada_para']??null,'enviada_en'=>$data['enviada_en']??date('Y-m-d H:i:s'),'creado_en'=>date('Y-m-d H:i:s')];
            $_SESSION['demo_notifications']=$items; return;
        }
        $stmt = Database::connection()->prepare('INSERT INTO notificaciones (usuaria_id, tipo, asunto, cuerpo, canal, estado, programada_para, enviada_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId,$data['tipo'],$data['asunto'],$data['cuerpo'],$data['canal'] ?? 'email_simulado',$data['estado'] ?? 'simulado',$data['programada_para'] ?? null,$data['enviada_en'] ?? date('Y-m-d H:i:s')]);
    }
    public static function recentByUser(int $userId, int $limit = 20): array {
        if (Database::isDemo()) {
            $items=array_values(array_filter($_SESSION['demo_notifications'] ?? [], fn($n)=>(int)$n['usuaria_id']===$userId));
            usort($items, fn($a,$b)=>strcmp($b['creado_en'].$b['id'],$a['creado_en'].$a['id']));
            return array_slice($items,0,$limit);
        }
        $stmt = Database::connection()->prepare('SELECT * FROM notificaciones WHERE usuaria_id = ? ORDER BY creado_en DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT); $stmt->bindValue(2, $limit, PDO::PARAM_INT); $stmt->execute(); return $stmt->fetchAll();
    }
}
