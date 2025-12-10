<?php

class Audit {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function log($user_id, $action, $details) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $sql = "INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (:user_id, :action, :details, :ip)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':user_id' => $user_id,
            ':action' => $action,
            ':details' => $details,
            ':ip' => $ip
        ]);
    }

    public function getAll() {
        $sql = "SELECT a.*, u.student_id FROM audit_logs a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
}
