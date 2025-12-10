<?php

require_once __DIR__ . '/AuthMiddleware.php';

function require_admin() {
    require_login(); // Ensure they are logged in first
    
    if ($_SESSION['user_role'] !== 'admin') {
        // Redirect to student dashboard if they are not admin
        // Or show a 403 Forbidden page
        redirect(APP_URL . '/views/student/dashboard.php');
    }
}
