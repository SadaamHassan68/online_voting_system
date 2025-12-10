<?php

class Candidate {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function add($election_id, $position, $student_id, $manifesto, $photo) {
        $sql = "INSERT INTO candidates (election_id, position, student_id, manifesto, photo) VALUES (:election_id, :position, :student_id, :manifesto, :photo)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':election_id' => $election_id,
            ':position' => $position,
            ':student_id' => $student_id,
            ':manifesto' => $manifesto,
            ':photo' => $photo
        ]);
    }

    public function exists($election_id, $student_id) {
        $sql = "SELECT count(*) FROM candidates WHERE election_id = :election_id AND student_id = :student_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':election_id' => $election_id, ':student_id' => $student_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function getAll() {
        $sql = "SELECT c.*, e.title as election_title FROM candidates c JOIN elections e ON c.election_id = e.id ORDER BY e.id DESC, c.position ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getByElectionId($election_id) {
        $sql = "SELECT c.*, e.title as election_title FROM candidates c JOIN elections e ON c.election_id = e.id WHERE election_id = :election_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':election_id' => $election_id]);
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM candidates WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function delete($id) {
        $sql = "DELETE FROM candidates WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    public function update($id, $position, $manifesto, $photo = null) {
        if ($photo) {
             $sql = "UPDATE candidates SET position = :position, manifesto = :manifesto, photo = :photo WHERE id = :id";
             $params = [':position' => $position, ':manifesto' => $manifesto, ':photo' => $photo, ':id' => $id];
        } else {
             $sql = "UPDATE candidates SET position = :position, manifesto = :manifesto WHERE id = :id";
             $params = [':position' => $position, ':manifesto' => $manifesto, ':id' => $id];
        }
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
}
