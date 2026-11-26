<?php
declare(strict_types=1);

final class UserModel {
    public static function findByEmail(string $correo): ?array {
        if (Database::isDemo()) {
            $user = $_SESSION['demo_user'] ?? null;
            if ($user && strcasecmp($user['correo'], $correo) === 0) return $user;
            return null;
        }
        $stmt = Database::connection()->prepare('SELECT * FROM usuarias WHERE correo = ? LIMIT 1');
        $stmt->execute([$correo]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array {
        if (Database::isDemo()) {
            $user = $_SESSION['demo_user'] ?? null;
            return ($user && (int)$user['id'] === $id) ? $user : null;
        }
        $stmt = Database::connection()->prepare('SELECT * FROM usuarias WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int {
        if (Database::isDemo()) {
            $_SESSION['demo_user'] = [
                'id' => 1,
                'nombre' => $data['nombre'],
                'correo' => $data['correo'],
                'contrasena_hash' => $data['contrasena_hash'],
                'edad' => $data['edad'],
                'recordatorios_activos' => 0,
                'correo_confirmado' => 0,
                'token_confirmacion' => $data['token_confirmacion'],
            ];
            return 1;
        }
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
        if (Database::isDemo()) {
            $user = $_SESSION['demo_user'] ?? null;
            if ($user && ($user['token_confirmacion'] ?? '') === $token) {
                $user['correo_confirmado'] = 1;
                $user['token_confirmacion'] = null;
                $_SESSION['demo_user'] = $user;
                return true;
            }
            return false;
        }
        $stmt = Database::connection()->prepare('UPDATE usuarias SET correo_confirmado = 1, confirmado_en = NOW(), token_confirmacion = NULL WHERE token_confirmacion = ?');
        $stmt->execute([$token]);
        return $stmt->rowCount() > 0;
    }

    public static function setReminders(int $id, bool $active): void {
        if (Database::isDemo()) {
            if (isset($_SESSION['demo_user']) && (int)$_SESSION['demo_user']['id'] === $id) {
                $_SESSION['demo_user']['recordatorios_activos'] = $active ? 1 : 0;
            }
            return;
        }
        $stmt = Database::connection()->prepare('UPDATE usuarias SET recordatorios_activos = ? WHERE id = ?');
        $stmt->execute([$active ? 1 : 0, $id]);
    }
}
