<?php

require_once __DIR__ . '/../models/Election.php';
require_once __DIR__ . '/../models/Audit.php';

class ElectionController {
    private $electionModel;
    private $auditModel;

    public function __construct($pdo) {
        $this->electionModel = new Election($pdo);
        $this->auditModel = new Audit($pdo);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $title = sanitize_input($_POST['title']);
            $description = sanitize_input($_POST['description']);
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            
            // Basic validation
            if (empty($title) || empty($start_date) || empty($end_date)) {
                return "Please fill in all required fields.";
            }

            if ($this->electionModel->create($title, $description, $start_date, $end_date, $_SESSION['user_id'])) {
                $this->auditModel->log($_SESSION['user_id'], 'CREATE_ELECTION', "Created election: $title");
                redirect(APP_URL . '/views/admin/manage_elections.php?success=1');
            } else {
                return "Failed to create election.";
            }
        }
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $id = $_POST['election_id'];
            $status = $_POST['status'];
            
            if ($this->electionModel->updateStatus($id, $status)) {
                $this->auditModel->log($_SESSION['user_id'], 'UPDATE_ELECTION_STATUS', "Updated election $id status to $status");
                redirect(APP_URL . '/views/admin/manage_elections.php?success=1');
            } else {
                return "Failed to update status.";
            }
        }
    }
    
    public function delete() {
         if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $id = $_POST['election_id'];
            
            if ($this->electionModel->delete($id)) {
                $this->auditModel->log($_SESSION['user_id'], 'DELETE_ELECTION', "Deleted election $id");
                redirect(APP_URL . '/views/admin/manage_elections.php?success=1');
            } else {
                return "Failed to delete election.";
            }
        }
    }
}
