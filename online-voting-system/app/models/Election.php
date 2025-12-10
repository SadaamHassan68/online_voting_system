<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
class Election {
    public static function create(string $title, string $description, string $start, string $end, string $status, int $created_by): int {
        $stmt = db()->prepare('INSERT INTO elections (title, description, start_date, end_date, status, created_by) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$title, $description, $start, $end, $status, $created_by]);
        return (int)db()->lastInsertId();
    }
    public static function update(int $id, string $title, string $description, string $start, string $end, string $status): void {
        $stmt = db()->prepare('UPDATE elections SET title=?, description=?, start_date=?, end_date=?, status=? WHERE id=?');
        $stmt->execute([$title, $description, $start, $end, $status, $id]);
    }
    public static function delete(int $id): void {
        $stmt = db()->prepare('DELETE FROM elections WHERE id=?');
        $stmt->execute([$id]);
    }
    public static function find(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM elections WHERE id=?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public static function all(): array {
        $stmt = db()->query('SELECT * FROM elections ORDER BY start_date DESC');
        return $stmt->fetchAll();
    }
    public static function active(): array {
        $stmt = db()->query("SELECT * FROM elections WHERE status='active' AND NOW() BETWEEN start_date AND end_date ORDER BY start_date DESC");
        return $stmt->fetchAll();
    }
}
