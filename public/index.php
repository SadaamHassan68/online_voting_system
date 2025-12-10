<?php
ob_start();

// Front Controller / Router

require_once __DIR__ . '/../config/app_config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers/validation.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/middleware/AdminMiddleware.php';

// Include Controllers
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ElectionController.php';
require_once __DIR__ . '/../app/controllers/CandidateController.php';
require_once __DIR__ . '/../app/controllers/VoteController.php';
// Report and Dashboard are mostly read-only, usually called in views, but we can have actions too.

$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'login':
        $controller = new AuthController($pdo);
        $result = $controller->login();
        if (is_string($result)) {
            redirect('login.php?error=' . urlencode($result));
        }
        break;
        
    case 'logout':
        $controller = new AuthController($pdo);
        $controller->logout();
        break;
        
    case 'create_election':
        $controller = new ElectionController($pdo);
        $controller->store();
        break;
        
    case 'update_election_status':
        $controller = new ElectionController($pdo);
        $controller->updateStatus();
        break;
        
    case 'delete_election':
        $controller = new ElectionController($pdo);
        $controller->delete();
        break;
        
    case 'add_candidate':
        $controller = new CandidateController($pdo);
        $controller->store();
        break;
        
    case 'delete_candidate':
        $controller = new CandidateController($pdo);
        $controller->delete();
        break;
        
    case 'add_department':
        require_once __DIR__ . '/../app/controllers/DepartmentController.php';
        $controller = new DepartmentController($pdo);
        $result = $controller->store();
        if ($result) {
             // If store returns string, its an error.
             redirect('../views/admin/departments.php?error=' . urlencode($result));
        }
        break;
        
    case 'delete_department':
        require_once __DIR__ . '/../app/controllers/DepartmentController.php';
        $controller = new DepartmentController($pdo);
        $controller->delete();
        break;

    case 'update_candidate':
        $controller = new CandidateController($pdo);
        $controller->update();
        break;

    case 'register':
        require_once __DIR__ . '/../app/models/User.php'; // Assuming User model is needed for registration
        require_once __DIR__ . '/../app/helpers/csrf.php'; // Assuming CSRF helper is needed
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $full_name = sanitize_input($_POST['full_name']);
            $student_id = sanitize_input($_POST['student_id']);
            $department_id = sanitize_input($_POST['department_id']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                 redirect('register.php?error=Passwords do not match');
            }

            $userModel = new User($pdo);
            // Default role is student
            $result = $userModel->register($student_id, $password, $full_name, $department_id);
            
            if ($result === true) {
                redirect('login.php?success=Registration successful! Please login.');
            } else {
                redirect('register.php?error=' . urlencode($result));
            }
        }
        break;

    case 'export_csv':
        require_once __DIR__ . '/../app/controllers/ReportController.php'; // Assuming ReportController is needed
        require_admin();
        $controller = new ReportController($pdo);
        $controller->exportCsv($_GET['election_id']);
        break;
        
    case 'cast_vote':
        $controller = new VoteController($pdo);
        $controller->submit();
        break;
        
    case 'home':
    default:
        // Redirect if logged in, else login
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['user_role'] === 'admin') {
                redirect(APP_URL . '/views/admin/dashboard.php');
            } else {
                redirect(APP_URL . '/views/student/dashboard.php');
            }
        } else {
            redirect(APP_URL . '/public/login.php');
        }
        break;
}
