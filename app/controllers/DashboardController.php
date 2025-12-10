<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Election.php';
require_once __DIR__ . '/../models/Vote.php';

class DashboardController {
    private $userModel;
    private $electionModel;
    private $voteModel;
    
    public function __construct($pdo) {
         $this->userModel = new User($pdo);
         $this->electionModel = new Election($pdo);
         $this->voteModel = new Vote($pdo);
    }
    
    public function getAdminStats() {
        $totalStudents = $this->userModel->countStudents();
        $totalElections = count($this->electionModel->getAll());
        
        // Count Active Elections
        $activeElections = 0;
        $allElections = $this->electionModel->getAll();
        foreach($allElections as $e) {
            if ($e['status'] === 'active') $activeElections++;
        }

        // Mock Pending Verifications (Feature not implemented yet)
        $pendingVerifications = 0; 

        // Calculate Global Participation
        $totalVotes = 0;
        foreach($allElections as $e) {
            $totalVotes += $this->voteModel->countByElection($e['id']);
        }
        $participationRate = ($totalStudents > 0 && $totalElections > 0) ? round(($totalVotes / ($totalStudents * $totalElections)) * 100, 1) : 0;

        return [
            'students' => $totalStudents,
            'elections' => $totalElections,
            'active_elections' => $activeElections,
            'pending_verifications' => $pendingVerifications,
            'participation_rate' => $participationRate,
            'recent_elections' => array_slice($allElections, 0, 5) // Get latest 5
        ];
    }
    
    public function getStudentElections() {
        $elections = $this->electionModel->getAll();
        $totalStudents = $this->userModel->countStudents();
        
        foreach ($elections as &$election) {
            $voteCount = $this->voteModel->countByElection($election['id']);
            $election['total_votes'] = $voteCount;
            $election['participation'] = ($totalStudents > 0) ? round(($voteCount / $totalStudents) * 100, 1) : 0;
            
            // Calculate remaining days
            $end = new DateTime($election['end_date']);
            $now = new DateTime();
            if ($end > $now) {
                $diff = $now->diff($end);
                $election['remaining_days'] = $diff->days;
            } else {
                $election['remaining_days'] = 0;
            }
        }
        return $elections;
    }
}
