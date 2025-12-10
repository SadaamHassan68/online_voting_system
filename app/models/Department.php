<?php

class Department {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM departments ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function add($name, $code) {
        $sql = "INSERT INTO departments (name, code) VALUES (:name, :code)";
        $stmt = $this->pdo->prepare($sql);
        try {
            return $stmt->execute([':name' => $name, ':code' => $code]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id) {
        $sql = "DELETE FROM departments WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function findById($id) {
        $sql = "SELECT * FROM departments WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
