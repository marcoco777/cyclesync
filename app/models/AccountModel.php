<?php
declare(strict_types=1);

/**
 * Retención y eliminación definidas en docs/DECISIONES.md (SP-04):
 * los registros se conservan mientras la cuenta esté activa; la usuaria puede
 * borrar sus datos o cerrar definitivamente su cuenta. No hay borrado automático.
 */
final class AccountModel {
    /** Borra todos los registros de la usuaria, manteniendo la cuenta abierta. */
    public static function deleteData(int $userId): void {
        if (Database::isDemo()) {
            $keys = [
                'demo_cycles',
                'demo_symptoms',
                'demo_relaciones_sexuales',
                'demo_diary',
                'demo_predictions',
                'demo_notifications',
                'demo_onboarding',
            ];
            foreach ($keys as $key) {
                unset($_SESSION[$key]);
            }
            return;
        }

        $pdo = Database::connection();
        $statements = [
            'DELETE f FROM fases f INNER JOIN ciclos c ON c.id = f.ciclo_id WHERE c.usuaria_id = ?',
            'DELETE FROM sintomas WHERE usuaria_id = ?',
            'DELETE FROM registros_relaciones_sexuales WHERE usuaria_id = ?',
            'DELETE FROM predicciones WHERE usuaria_id = ?',
            'DELETE FROM recomendaciones WHERE usuaria_id = ?',
            'DELETE FROM notificaciones WHERE usuaria_id = ?',
            'DELETE FROM entradas_diario WHERE usuaria_id = ?',
            'DELETE FROM formularios_iniciales WHERE usuaria_id = ?',
            'DELETE FROM ciclos WHERE usuaria_id = ?',
        ];

        foreach ($statements as $sql) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$userId]);
        }
    }

    /** Borra los registros y la cuenta. Las claves foránea en cascada completan el borrado. */
    public static function deleteAccount(int $userId): void {
        self::deleteData($userId);

        if (Database::isDemo()) {
            unset($_SESSION['demo_user']);
            return;
        }

        $stmt = Database::connection()->prepare('DELETE FROM usuarias WHERE id = ?');
        $stmt->execute([$userId]);
    }
}
