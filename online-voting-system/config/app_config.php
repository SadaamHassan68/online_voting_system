<?php
declare(strict_types=1);
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
date_default_timezone_set('UTC');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define('BASE_PATH', dirname(__DIR__));
define('APP_SECRET', 'change_this_secret_key');
define('SESSION_TIMEOUT', 1800);
function session_guard(): void {
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
    $now = time();
    if (isset($_SESSION['last_activity']) && ($now - (int)$_SESSION['last_activity']) > SESSION_TIMEOUT) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: /online-voting-system/public/login.php');
        exit;
    }
    $_SESSION['last_activity'] = $now;
}
session_guard();
