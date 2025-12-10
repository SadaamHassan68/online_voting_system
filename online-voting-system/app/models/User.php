<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
class User {
    public static function create(string $username, string $password, string $role, string $name, ?string $photo = null): int {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = db()->prepare('INSERT INTO users (username, password, role, name, photo, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$username, $hash, $role, $name, $photo]);
        return (int)db()->lastInsertId();
    }
    public static function findByUsername(string $username): ?array {
        $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public static function authenticate(string $username, string $password): ?array {
        $u = self::findByUsername($username);
        if (!$u) {
            return null;
        }
        if (!password_verify($password, $u['password'])) {
            return null;
        }
        return $u;
    }
    public static function countAll(): int {
        $r = db()->query('SELECT COUNT(*) c FROM users')->fetch();
        return (int)$r['c'];
    }
}
