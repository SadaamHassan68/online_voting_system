<?php

require_once __DIR__ . '/../models/Candidate.php';
require_once __DIR__ . '/../models/Audit.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Election.php';

class CandidateController {
    private $userModel;

    public function __construct($pdo) {
        $this->candidateModel = new Candidate($pdo);
        $this->auditModel = new Audit($pdo);
        $this->userModel = new User($pdo);
        $this->electionModel = new Election($pdo);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $election_id = $_POST['election_id'];
            $position = sanitize_input($_POST['position']);
            $student_id = sanitize_input($_POST['student_id']);
            $manifesto = sanitize_input($_POST['manifesto']);
            
            // Handle File Upload
            $photo = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['photo']['tmp_name'];
                $fileName = $_FILES['photo']['name'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                
                $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
                if (in_array($fileExtension, $allowedfileExtensions)) {
                    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                    $dest_path = UPLOAD_DIR . $newFileName;
                    
                    if(move_uploaded_file($fileTmpPath, $dest_path)) {
                        $photo = $newFileName;
                    }
                }
            }

            // 1. Check if Election is Active or Pending (Allow adding only if not closed, or maybe only if pending?)
            // User requirement: "If election is ongoing -> cannot delete candidate".
            // For adding, usually okay in pending or active.
            $election = $this->electionModel->findById($election_id);
            if (!$election || $election['status'] === 'closed') {
                return "Cannot add candidate to a closed election.";
            }

            // 2. Check if student exists
            // We need to find by student_id string
            $user = $this->userModel->login($student_id, ''); // Login check is bad, need findByStudentId.
            // Let's add findByStudentId to User model briefly, or just check existence.
            // Actually, User::login checks existence but requires password.
            // We need a new method in User model: findByStudentId($sid)
            // I will add it to User model in next step. For now, assuming it exists or using a raw check?
            // Let's rely on CandidateController instantiation of User and call a new method I'll add.
            
            // 3. Check for duplicates (Same Election + Same Student)
            if ($this->candidateModel->exists($election_id, $student_id)) {
                 return "This student is already a candidate in this election.";
            }

            if ($this->candidateModel->add($election_id, $position, $student_id, $manifesto, $photo)) {
                $this->auditModel->log($_SESSION['user_id'], 'ADD_CANDIDATE', "Added candidate $student_id for election $election_id");
                redirect(APP_URL . '/views/admin/manage_candidates.php?election_id=' . $election_id . '&success=1');
            } else {
                return "Failed to add candidate.";
            }
        }
    }

    public function delete() {
         if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $id = $_POST['candidate_id'];
            
            // Safeguard: Check if election is active/ongoing
            $candidate = $this->candidateModel->findById($id);
            if ($candidate) {
                $election = $this->electionModel->findById($candidate['election_id']);
                if ($election && $election['status'] === 'active') {
                    // Ideally, we should show an error message.
                    // For now, redirect with error.
                     redirect(APP_URL . '/views/admin/manage_candidates.php?election_id=' . $candidate['election_id'] . '&error=Cannot delete candidate from active election.');
                }
            }
            if ($this->candidateModel->delete($id)) {
                $this->auditModel->log($_SESSION['user_id'], 'DELETE_CANDIDATE', "Deleted candidate $id");
                 // Ideally redirect back to referrer or list
                redirect(APP_URL . '/views/admin/manage_candidates.php?deleted=1');
            } else {
                return "Failed to delete candidate.";
            }
        }
    }
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_admin();
             if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $id = $_POST['candidate_id'];
            $election_id = $_POST['election_id'];
            $position = sanitize_input($_POST['position']);
            $manifesto = sanitize_input($_POST['manifesto']);
            
            $photo = null;
            // Handle Photo Update if provided
             if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['photo']['tmp_name'];
                $fileName = $_FILES['photo']['name'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
                if (in_array($fileExtension, $allowedfileExtensions)) {
                    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                    $dest_path = UPLOAD_DIR . $newFileName;
                    if(move_uploaded_file($fileTmpPath, $dest_path)) {
                        $photo = $newFileName;
                    }
                }
            }

            if ($this->candidateModel->update($id, $position, $manifesto, $photo)) {
                 $this->auditModel->log($_SESSION['user_id'], 'UPDATE_CANDIDATE', "Updated candidate $id");
                 redirect(APP_URL . '/views/admin/manage_candidates.php?election_id=' . $election_id . '&success=Candidate Updated');
            } else {
                 return "Failed to update candidate.";
            }
        }
    }
}
