<?php
// Simple Test Runner
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Election.php';
require_once __DIR__ . '/../app/models/Candidate.php';
require_once __DIR__ . '/../app/models/Vote.php';

$passed = 0;
$failed = 0;

function assert_true($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        echo "✅ PASS: $message\n";
        $passed++;
    } else {
        echo "❌ FAIL: $message\n";
        $failed++;
    }
}

function assert_equals($expected, $actual, $message) {
    global $passed, $failed;
    if ($expected === $actual) {
        echo "✅ PASS: $message\n";
        $passed++;
    } else {
        echo "❌ FAIL: $message (Expected: " . json_encode($expected) . ", Got: " . json_encode($actual) . ")\n";
        $failed++;
    }
}

echo "Starting Tests...\n";
echo "---------------------------------------------------\n";

// --- User Tests ---
$userModel = new User($pdo);
$testStudentId = "TEST_USER_" . time();
$testPass = "password";
// 1. Register
$userModel->register($testStudentId, $testPass, 'student', 'Test User');
$user = $userModel->findByStudentId($testStudentId);
assert_true($user !== false, "User registration");
assert_equals($testStudentId, $user['student_id'], "User ID matches");

// 2. Login
$loggedInUser = $userModel->login($testStudentId, $testPass);
assert_true($loggedInUser !== false, "User login with correct password");
assert_true($userModel->login($testStudentId, 'wrongpass') === false, "User login with wrong password fails");


// --- Election Tests ---
$electionModel = new Election($pdo);
// 1. Create
$title = "Test Election " . time();
$electionModel->create($title, "Desc", "2025-01-01 10:00:00", "2025-01-02 10:00:00", $user['id']);
$elections = $electionModel->getAll();
$createdElection = null;
foreach($elections as $e) {
    if ($e['title'] === $title) $createdElection = $e;
}
assert_true($createdElection !== null, "Election creation");
$electionId = $createdElection['id'];

// 2. Status Update
$electionModel->updateStatus($electionId, 'active');
$activeElection = $electionModel->findById($electionId);
assert_equals('active', $activeElection['status'], "Election status update");


// --- Candidate Tests ---
$candidateModel = new Candidate($pdo);
// 1. Add Candidate
$candStudentId = "CAND_" . time();
$userModel->register($candStudentId, "pass", "student", "Candidate User");
$candidateModel->add($electionId, "President", $candStudentId, "Vote for me", null);
assert_true($candidateModel->exists($electionId, $candStudentId), "Candidate addition");


// --- Vote Tests ---
$voteModel = new Vote($pdo);
// 1. Cast Vote
$voteHash = hash('sha256', $testStudentId . $electionId . "President");
// Fetch candidate properly first
// Signature: castVote($election_id, $candidate_id, $voter_id, $encrypted_hash)
// I need the actual candidate ID.
$candidates = $candidateModel->getByElectionId($electionId);
$candidateId = $candidates[0]['id'];

$voteResult = $voteModel->castVote($electionId, $candidateId, $user['id'], $voteHash);
assert_true($voteResult, "Vote casting");

// 2. Prevent Double Vote (Simulate logic)
// The db constraint might allow it if table doesn't have unique constraint on (voter_id, election_id, candidate_position).
// Let's check hasVoted logic.
assert_true($voteModel->hasVoted($electionId, $user['id']), "Has voted check");


// Cleanup (Optional, but good practice)
// $electionModel->delete($electionId); // Cascades usually

echo "---------------------------------------------------\n";
echo "Tests Completed. Passed: $passed, Failed: $failed\n";
