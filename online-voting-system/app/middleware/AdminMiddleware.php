<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app_config.php';
function require_admin(): void {
    if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Forbidden');
    }
}
