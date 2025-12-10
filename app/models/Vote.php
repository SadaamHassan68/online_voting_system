<?php

class Vote {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function castVote($election_id, $candidate_id, $voter_id, $encrypted_hash) {
        $sql = "INSERT INTO votes (election_id, candidate_id, voter_id, encrypted_vote_hash) VALUES (:election_id, :candidate_id, :voter_id, :encrypted_vote_hash)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':election_id' => $election_id,
            ':candidate_id' => $candidate_id,
            ':voter_id' => $voter_id,
            ':encrypted_vote_hash' => $encrypted_hash
        ]);
    }

    public function hasVoted($election_id, $voter_id) {
        // This checks if they voted AT ALL in this election. 
        // If we want per-position check, we would need to join candidates or check another way.
        // For simplicity, let's assume 1 vote per election for now, or this checks general participation.
        
        // Actually, the requirement said "One vote per student per position".
        // To check that, we need to know the position of the candidate they are trying to vote for.
        // We can do that in controller: Check if user has a vote for a candidate with SAME position in SAME election.
        
        // Let's add a more specific check:
        // hasVotedForPosition($election_id, $position, $voter_id)
        
        $sql = "SELECT count(*) FROM votes WHERE election_id = :election_id AND voter_id = :voter_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':election_id' => $election_id, ':voter_id' => $voter_id]);
        return $stmt->fetchColumn() > 0;
    }
    
    public function hasVotedForPosition($election_id, $position, $voter_id) {
        $sql = "SELECT count(*) FROM votes v 
                JOIN candidates c ON v.candidate_id = c.id 
                WHERE v.election_id = :election_id 
                AND v.voter_id = :voter_id 
                AND c.position = :position";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':election_id' => $election_id,
            ':voter_id' => $voter_id,
            ':position' => $position
        ]);
        return $stmt->fetchColumn() > 0;
    }

    public function countByElection($election_id) {
        $sql = "SELECT count(*) FROM votes WHERE election_id = :election_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':election_id' => $election_id]);
        return $stmt->fetchColumn();
    }

    public function getResults($election_id) {
        $sql = "SELECT c.id, c.position, c.student_id, c.photo, COUNT(v.id) as vote_count 
                FROM candidates c 
                LEFT JOIN votes v ON c.id = v.candidate_id 
                WHERE c.election_id = :election_id 
                GROUP BY c.id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':election_id' => $election_id]);
        return $stmt->fetchAll();
    }
}
