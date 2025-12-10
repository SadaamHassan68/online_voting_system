<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
class Vote {
    public static function hasVoted(int $election_id, int $voter_id, string $position): bool {
        $stmt = db()->prepare('SELECT COUNT(*) c FROM votes v JOIN candidates c ON c.id=v.candidate_id WHERE v.election_id=? AND v.voter_id=? AND c.position=?');
        $stmt->execute([$election_id, $voter_id, $position]);
        $r = $stmt->fetch();
        return (int)$r['c'] > 0;
    }
    public static function cast(int $election_id, int $candidate_id, int $voter_id): int {
        $c = db()->prepare('SELECT position FROM candidates WHERE id=? AND election_id=?');
        $c->execute([$candidate_id, $election_id]);
        $row = $c->fetch();
        if (!$row) {
            throw new RuntimeException('Invalid candidate');
        }
        $pos = $row['position'];
        if (self::hasVoted($election_id, $voter_id, $pos)) {
            throw new RuntimeException('Already voted');
        }
        $hash = hash('sha256', $election_id . '|' . $candidate_id . '|' . $voter_id . '|' . APP_SECRET . '|' . microtime(true));
        $stmt = db()->prepare('INSERT INTO votes (election_id, candidate_id, voter_id, encrypted_vote_hash, timestamp) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$election_id, $candidate_id, $voter_id, $hash]);
        return (int)db()->lastInsertId();
    }
    public static function tallyByPosition(int $election_id): array {
        $stmt = db()->prepare('SELECT c.position, c.id as candidate_id, u.name, COUNT(v.id) as votes FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id LEFT JOIN users u ON u.id=c.student_id WHERE c.election_id=? GROUP BY c.id, c.position, u.name ORDER BY c.position, votes DESC');
        $stmt->execute([$election_id]);
        return $stmt->fetchAll();
    }
    public static function countAll(): int {
        $r = db()->query('SELECT COUNT(*) c FROM votes')->fetch();
        return (int)$r['c'];
    }
}
