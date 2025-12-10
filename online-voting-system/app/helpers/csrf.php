<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app_config.php';
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}
function csrf_validate(): void {
    $t = $_POST['csrf_token'] ?? '';
    $s = $_SESSION['csrf_token'] ?? '';
    if (!$t || !$s || !hash_equals($s, $t)) {
        http_response_code(400);
        exit('Invalid CSRF token');
    }
}
