<?php

class Election {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($title, $description, $start_date, $end_date, $created_by) {
        $sql = "INSERT INTO elections (title, description, start_date, end_date, created_by) VALUES (:title, :description, :start_date, :end_date, :created_by)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':start_date' => $start_date,
            ':end_date' => $end_date,
            ':created_by' => $created_by
        ]);
    }

    public function getAll() {
        $sql = "SELECT * FROM elections ORDER BY created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT * FROM elections WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE elections SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM elections WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
