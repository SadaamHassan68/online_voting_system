<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
class Audit {
    public static function log(?int $user_id, string $action, string $details): void {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt = db()->prepare('INSERT INTO audit_logs (user_id, action, details, ip_address, timestamp) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$user_id, $action, $details, $ip]);
        $line = date('c') . '|' . ($user_id ?? 0) . '|' . $action . '|' . str_replace(["\r", "\n"], ' ', $details) . "\n";
        $logDir = __DIR__ . '/../../storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        file_put_contents($logDir . '/system.log', $line, FILE_APPEND);
    }
}
