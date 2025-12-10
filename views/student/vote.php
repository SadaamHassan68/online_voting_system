<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../app/models/Candidate.php';
require_once __DIR__ . '/../../app/models/Election.php';
require_once __DIR__ . '/../../app/models/Vote.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';

require_login();

$election_id = $_GET['election_id'] ?? null;

if (!$election_id) {
    redirect('dashboard.php');
}

$electionModel = new Election($pdo);
$candidateModel = new Candidate($pdo);
$voteModel = new Vote($pdo);

$election = $electionModel->findById($election_id);

if (!$election || $election['status'] !== 'active') {
    die("Election not active or found.");
}

// Get all candidates
$allCandidates = $candidateModel->getByElectionId($election_id);

// Group by position
$candidatesByPosition = [];
foreach ($allCandidates as $cand) {
    $candidatesByPosition[$cand['position']][] = $cand;
}

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Voting: <span class="text-primary"><?php echo htmlspecialchars($election['title']); ?></span></h1>
        <a href="dashboard.php" class="btn btn-sm btn-secondary shadow-sm">Back</a>
    </div>

    <?php if (isset($_GET['voted'])): ?>
        <div class="alert alert-success">Votes cast successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($candidatesByPosition as $position => $candidates): ?>
            <?php 
                $hasVoted = $voteModel->hasVotedForPosition($election_id, $position, $_SESSION['user_id']);
            ?>
            <div class="col-12 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary"><?php echo htmlspecialchars($position); ?></h6>
                        <?php if($hasVoted): ?>
                            <span class="badge bg-success"><i class="fas fa-check"></i> Voted</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Not Voted</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                         <?php if(!$hasVoted): ?>
                            <form action="/voting/public/index.php?action=cast_vote" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="election_id" value="<?php echo $election_id; ?>">
                                
                                <div class="row">
                                    <?php foreach ($candidates as $candidate): ?>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100 border-0 shadow-sm candidate-card">
                                            <div class="card-body text-center">
                                                <label class="w-100" style="cursor: pointer;">
                                                    <?php if($candidate['photo']): ?>
                                                        <img src="/voting/public/assets/uploads/<?php echo $candidate['photo']; ?>" class="img-fluid rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                                            <i class="fas fa-user fa-3x text-secondary"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <h5 class="font-weight-bold"><?php echo htmlspecialchars($candidate['student_id']); ?></h5>
                                                    <p class="small text-muted"><?php echo htmlspecialchars($candidate['manifesto']); ?></p>
                                                    
                                                    <div class="form-check d-flex justify-content-center mt-3">
                                                        <input class="form-check-input" type="radio" name="candidate_id" value="<?php echo $candidate['id']; ?>" required style="transform: scale(1.5);">
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="mt-4 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">Cast Vote for <?php echo htmlspecialchars($position); ?></button>
                                </div>
                            </form>
                         <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <p>You have already cast your vote for this position.</p>
                            </div>
                         <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
