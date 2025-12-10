<?php

require_once __DIR__ . '/../models/Vote.php';
require_once __DIR__ . '/../models/Election.php';

class ReportController {
    private $voteModel;
    private $electionModel;

    public function __construct($pdo) {
        $this->voteModel = new Vote($pdo);
        $this->electionModel = new Election($pdo);
    }

    public function getElectionResults($election_id) {
         return $this->voteModel->getResults($election_id);
    }

    public function exportCsv($election_id) {
        $results = $this->voteModel->getResults($election_id);
        $election = $this->electionModel->findById($election_id);

        if (!$results) {
            die("No results found to export.");
        }

        $filename = "election_results_" . $election_id . "_" . date('Y-m-d') . ".csv";

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Position', 'Candidate ID', 'Votes']);

        foreach ($results as $row) {
            fputcsv($output, [
                $row['position'],
                $row['student_id'],
                $row['vote_count']
            ]);
        }
        fclose($output);
        exit;
    }
}
