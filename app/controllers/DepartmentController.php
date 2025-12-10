<?php

require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../helpers/validation.php';

class DepartmentController {
    private $departmentModel;

    public function __construct($pdo) {
        $this->departmentModel = new Department($pdo);
    }

    public function index() {
        return $this->departmentModel->getAll();
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $name = sanitize_input($_POST['name']);
            $code = sanitize_input($_POST['code']);

            if (empty($name) || empty($code)) {
                return "Name and Code are required.";
            }

            if ($this->departmentModel->add($name, $code)) {
                redirect('departments.php?success=Department added successfully');
            } else {
                return "Failed to add department. Code might be duplicate.";
            }
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                 die("CSRF Token Mismatch");
            }

            $id = $_POST['department_id'];
            if ($this->departmentModel->delete($id)) {
                redirect('departments.php?deleted=1');
            } else {
                return "Failed to delete department.";
            }
        }
    }
}
