<?php

// Global Application Configuration

// Timezone
date_default_timezone_set('UTC');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start Session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// App Constants
define('APP_NAME', 'Horn Africa University Voting System');
define('APP_URL', 'http://localhost/voting');
define('UPLOAD_DIR', __DIR__ . '/../public/assets/uploads/');

// Error Reporting (Turn off for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
