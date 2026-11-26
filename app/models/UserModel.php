<?php
declare(strict_types=1);

final class UserModel {
    public static function findByEmail(string $correo): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM usuarias WHERE correo = ? LIMIT 1');
        $stmt->execute([$correo]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM usuarias WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        $stmt = Database::connection()->prepare('INSERT INTO usuarias (nombre, correo, contrasena_hash, edad, recordatorios_activos, correo_confirmado, token_confirmacion) VALUES (?, ?, ?, ?, 0, 0, ?)');
        $stmt->execute([
            $data['nombre'],
            $data['correo'],
            $data['contrasena_hash'],
            $data['edad'],
            $data['token_confirmacion'],
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function confirmByToken(string $token): bool {
        $stmt = Database::connection()->prepare('UPDATE usuarias SET correo_confirmado = 1, confirmado_en = NOW(), token_confirmacion = NULL WHERE token_confirmacion = ?');
        $stmt->execute([$token]);
        return $stmt->rowCount() > 0;
    }

    public static function setReminders(int $id, bool $active): void {
        $stmt = Database::connection()->prepare('UPDATE usuarias SET recordatorios_activos = ? WHERE id = ?');
        $stmt->execute([$active ? 1 : 0, $id]);
    }
}
