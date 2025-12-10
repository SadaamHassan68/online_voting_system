<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/app_config.php';
function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: /online-voting-system/public/login.php');
        exit;
    }
}
