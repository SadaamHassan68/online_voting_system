<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
class Candidate {
    public static function create(int $election_id, string $position, int $student_id, string $manifesto, ?string $photo): int {
        $stmt = db()->prepare('SELECT COUNT(*) c FROM candidates WHERE election_id=? AND position=? AND student_id=?');
        $stmt->execute([$election_id, $position, $student_id]);
        $r = $stmt->fetch();
        if ((int)$r['c'] > 0) {
            throw new RuntimeException('Duplicate candidate');
        }
        $stmt = db()->prepare('INSERT INTO candidates (election_id, position, student_id, manifesto, photo, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$election_id, $position, $student_id, $manifesto, $photo]);
        return (int)db()->lastInsertId();
    }
    public static function update(int $id, string $position, string $manifesto, ?string $photo): void {
        $stmt = db()->prepare('UPDATE candidates SET position=?, manifesto=?, photo=? WHERE id=?');
        $stmt->execute([$position, $manifesto, $photo, $id]);
    }
    public static function delete(int $id): void {
        $stmt = db()->prepare('DELETE FROM candidates WHERE id=?');
        $stmt->execute([$id]);
    }
    public static function byElection(int $election_id): array {
        $stmt = db()->prepare('SELECT c.*, u.name FROM candidates c JOIN users u ON u.id=c.student_id WHERE c.election_id=? ORDER BY position, name');
        $stmt->execute([$election_id]);
        return $stmt->fetchAll();
    }
    public static function find(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM candidates WHERE id=?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
