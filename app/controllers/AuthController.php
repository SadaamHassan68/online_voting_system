<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Audit.php';
require_once __DIR__ . '/../helpers/validation.php';
require_once __DIR__ . '/../helpers/csrf.php';

class AuthController {
    private $userModel;
    private $auditModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
        $this->auditModel = new Audit($pdo);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $student_id = sanitize_input($_POST['student_id']);
            $password = $_POST['password'];

            $user = $this->userModel->login($student_id, $password);

            if ($user) {
                // Set Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['photo'] = $user['photo'];

                // Audit Log
                $this->auditModel->log($user['id'], 'LOGIN', 'User logged in');

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    redirect(APP_URL . '/views/admin/dashboard.php');
                } else {
                    redirect(APP_URL . '/views/student/dashboard.php');
                }
            } else {
                return "Invalid Student ID or Password.";
            }
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
             // Audit Log before destroying session
             $this->auditModel->log($_SESSION['user_id'], 'LOGOUT', 'User logged out');
        }
        
        session_destroy();
        redirect(APP_URL . '/public/login.php');
    }
}
