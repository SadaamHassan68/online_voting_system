<?php

require_once __DIR__ . '/../helpers/validation.php';

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        redirect(APP_URL . '/public/login.php');
    }
}

function require_no_login() {
    if (isset($_SESSION['user_id'])) {
        if ($_SESSION['user_role'] === 'admin') {
            redirect(APP_URL . '/views/admin/dashboard.php');
        } else {
            redirect(APP_URL . '/views/student/dashboard.php');
        }
    }
}
