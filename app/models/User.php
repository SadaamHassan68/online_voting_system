<?php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function register($student_id, $password, $full_name, $department_id, $role = 'student', $photo = null) {
        // Check if student_id already exists to prevent duplicate entry error crashing script
        if ($this->findByStudentId($student_id)) {
            return "Student ID already exists.";
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (student_id, password, full_name, role, photo, department_id) VALUES (:student_id, :password, :full_name, :role, :photo, :department_id)";
        $stmt = $this->pdo->prepare($sql);
        try {
            $stmt->execute([
                ':student_id' => $student_id,
                ':password' => $hash,
                ':full_name' => $full_name,
                ':role' => $role,
                ':photo' => $photo,
                ':department_id' => $department_id
            ]);
            return true;
        } catch (PDOException $e) {
            // Log error
            return "Registration failed: " . $e->getMessage();
        }
    }

    public function login($student_id, $password) {
        $sql = "SELECT * FROM users WHERE student_id = :student_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':student_id' => $student_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
             // For legacy users without department_id, it will be null.
            return $user;
        }
        return false;
    }

    public function findByStudentId($student_id) {
        $sql = "SELECT * FROM users WHERE student_id = :student_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':student_id' => $student_id]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $sql = "SELECT u.id, u.student_id, u.full_name, u.role, u.photo, u.created_at, d.name as department_name 
                FROM users u 
                LEFT JOIN departments d ON u.department_id = d.id 
                WHERE u.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getAllStudents() {
        $sql = "SELECT u.id, u.student_id, u.full_name, u.photo, u.created_at, d.name as department_name 
                FROM users u 
                LEFT JOIN departments d ON u.department_id = d.id 
                WHERE u.role = 'student'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllAdmins() {
        $sql = "SELECT * FROM users WHERE role = 'admin'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function countStudents() {
        $sql = "SELECT count(*) FROM users WHERE role = 'student'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchColumn();
    }
}
