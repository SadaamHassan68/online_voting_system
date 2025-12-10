<?php

require_once __DIR__ . '/../models/Vote.php';
require_once __DIR__ . '/../models/Election.php';
require_once __DIR__ . '/../models/Candidate.php';
require_once __DIR__ . '/../models/Audit.php';

class VoteController {
    private $voteModel;
    private $electionModel;
    private $candidateModel;
    private $auditModel;

    public function __construct($pdo) {
        $this->voteModel = new Vote($pdo);
        $this->electionModel = new Election($pdo);
        $this->candidateModel = new Candidate($pdo);
        $this->auditModel = new Audit($pdo);
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_login();
            
            if (!verify_csrf_token($_POST['csrf_token'])) {
                die("CSRF Token Mismatch");
            }

            $election_id = $_POST['election_id'];
            $candidate_id = $_POST['candidate_id'];
            $voter_id = $_SESSION['user_id'];
            
            // Checks
            // 1. Is election active?
            $election = $this->electionModel->findById($election_id);
            if (!$election || $election['status'] !== 'active') {
                return "Election is not active.";
            }
            
            // 2. Did user already vote for a candidate in this position?
            // Need to get candidate position
            $candidate = $this->candidateModel->findById($candidate_id);
            if (!$candidate) {
                return "Invalid candidate.";
            }
            
            if ($this->voteModel->hasVotedForPosition($election_id, $candidate['position'], $voter_id)) {
                 return "You have already voted for this position.";
            }
            
            // 3. Cast Vote
            // Integrity Hash: Simple HMAC
            $check_str = $election_id . '-' . $candidate_id . '-' . $voter_id;
            $encrypted_hash = hash_hmac('sha256', $check_str, 'SECRET_KEY_HERE'); // In prod, secret from config
            
            if ($this->voteModel->castVote($election_id, $candidate_id, $voter_id, $encrypted_hash)) {
                 $this->auditModel->log($voter_id, 'VOTE_CAST', "Voted in election $election_id for position " . $candidate['position']);
                 redirect(APP_URL . '/views/student/dashboard.php?voted=1');
            } else {
                 return "Failed to cast vote.";
            }
        }
    }
}
