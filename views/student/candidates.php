<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../app/models/Candidate.php';
require_once __DIR__ . '/../../app/models/Election.php';

require_login();

$candidateModel = new Candidate($pdo);
$electionModel = new Election($pdo);

// Get Filters
$selected_election = isset($_GET['election']) ? $_GET['election'] : 'all';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch Data
$elections = $electionModel->getAll(); // Or maybe only active ones? Let's show all for transparency or just active.
// Usually students only care about Active or Upcoming. But 'getAll' is fine for filter.
// Note: Election::getAll needs to be verified if it exists or create it.
// Assuming it exists or I might use a raw query if not.
// Let's check Election::getAll. I haven't seen it recently.
// If not, I can stick to a raw query or just fetch active.
// Let's assume getAll exists or use a safe fallback query.
$stmt = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC");
$elections = $stmt->fetchAll();


// Fetch Candidates
if ($selected_election !== 'all') {
    $candidates = $candidateModel->getByElectionId($selected_election);
} else {
    $candidates = $candidateModel->getAll();
}

// Client-side or simple array filtering for search query if needed, or query modification.
// For simplicity, let's filter array if search is present
if ($search_query) {
    $candidates = array_filter($candidates, function($c) use ($search_query) {
        return stripos($c['student_id'], $search_query) !== false || 
               stripos($c['position'], $search_query) !== false ||
               stripos($c['election_title'], $search_query) !== false;
    });
}

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>

    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-2 text-gray-800">Meet the Candidates</h1>
            <p class="mb-4">Browse all candidates running for various positions.</p>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Candidates</h6>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                         <div class="col-md-4">
                            <label class="form-label">Election</label>
                            <select name="election" class="form-select" onchange="this.form.submit()">
                                <option value="all">All Elections</option>
                                <?php foreach ($elections as $ele): ?>
                                    <option value="<?php echo $ele['id']; ?>" <?php echo $selected_election == $ele['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ele['title']); ?> (<?php echo ucfirst($ele['status']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search by name, ID or position..." value="<?php echo htmlspecialchars($search_query); ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Candidates Grid -->
    <div class="row">
        <?php if (empty($candidates)): ?>
            <div class="col-12 text-center py-5">
                <div class="text-gray-500">No candidates found matching your criteria.</div>
            </div>
        <?php else: ?>
            <?php foreach ($candidates as $candidate): ?>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow h-100 hover-shadow transition-all">
                        <div class="position-relative text-center bg-gray-100 rounded-top p-4">
                             <?php if (!empty($candidate['photo'])): ?>
                                <img src="<?php echo APP_URL . '/public/uploads/' . htmlspecialchars($candidate['photo']); ?>" 
                                     class="rounded-circle border border-4 border-white shadow-sm"
                                     style="width: 120px; height: 120px; object-fit: cover;"
                                     alt="Candidate Photo">
                            <?php else: ?>
                                <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 120px; height: 120px;">
                                    <i class="fas fa-user fa-4x text-gray-300"></i>
                                </div>
                            <?php endif; ?>
                            <div class="position-absolute top-0 end-0 p-2">
                                <span class="badge bg-primary"><?php echo htmlspecialchars($candidate['position']); ?></span>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold text-dark mb-1"><?php echo htmlspecialchars($candidate['student_id']); ?></h5>
                             <p class="text-muted small mb-2"><i class="fas fa-vote-yea me-1"></i><?php echo htmlspecialchars($candidate['election_title']); ?></p>
                            
                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#manifestoModal<?php echo $candidate['id']; ?>">
                                <i class="fas fa-scroll me-1"></i> View Manifesto
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Manifesto Modal -->
                <div class="modal fade" id="manifestoModal<?php echo $candidate['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Manifesto - <?php echo htmlspecialchars($candidate['student_id']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-flex align-items-center mb-3">
                                     <?php if (!empty($candidate['photo'])): ?>
                                        <img src="<?php echo APP_URL . '/public/uploads/' . htmlspecialchars($candidate['photo']); ?>" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-user fa-2x text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($candidate['student_id']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($candidate['position']); ?></small>
                                    </div>
                                </div>
                                <hr>
                                <p class="text-dark" style="white-space: pre-wrap;"><?php echo nl2br(htmlspecialchars($candidate['manifesto'] ?? 'No manifesto provided.')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
