<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/models/Candidate.php';
require_once __DIR__ . '/../../app/models/Election.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';
require_once __DIR__ . '/../../app/helpers/validation.php';

require_admin();

$election_id = $_GET['election_id'] ?? null;
$candidateModel = new Candidate($pdo);
$electionModel = new Election($pdo);

$elections = $electionModel->getAll();

if ($election_id) {
    $election = $electionModel->findById($election_id);
    $candidates = $candidateModel->getByElectionId($election_id);
    $viewTitle = htmlspecialchars($election['title']) . " Candidates";
} else {
    $candidates = $candidateModel->getAll();
    $viewTitle = "All Candidates";
}

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div id="content">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Candidates</h1>
            <p class="mb-0 text-muted">Manage candidates for different elections</p>
        </div>
        
        <!-- Actions -->
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <!-- Election Filter -->
            <form method="GET" class="me-2">
                <select name="election_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Elections</option>
                    <?php foreach ($elections as $ele): ?>
                        <option value="<?php echo $ele['id']; ?>" <?php echo $ele['id'] == $election_id ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($ele['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
            
            <!-- Add New Button -->
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCandidateModal">
                <i class="fas fa-plus me-1"></i> Add Candidate
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Candidates
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo count($candidates); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($election_id): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Election Status
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo ucfirst($election['status'] ?? 'N/A'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Sidebar Filter -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small">Search candidates...</label>
                        <input type="text" class="form-control form-control-sm" id="searchInput" 
                               placeholder="Type name or ID...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small">Filter by Position</label>
                        <select class="form-select form-select-sm" id="positionFilter">
                            <option value="">All Positions</option>
                            <option value="President">President</option>
                            <option value="Vice President">Vice President</option>
                            <option value="Secretary">Secretary</option>
                            <option value="Treasurer">Treasurer</option>
                            <option value="Member">Member</option>
                        </select>
                    </div>
                    
                    <div class="d-grid">
                        <button class="btn btn-outline-secondary btn-sm" id="resetFilters">
                            <i class="fas fa-redo me-1"></i> Reset Filters
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Help Section -->
            <div class="card shadow mt-4">
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary mb-2">
                        <i class="fas fa-info-circle me-1"></i> Quick Tips
                    </h6>
                    <ul class="small mb-0 ps-3">
                        <li class="mb-1">Select an election to filter candidates</li>
                        <li class="mb-1">Click on a candidate card to view details</li>
                        <li class="mb-1">Use search to find specific candidates</li>
                        <li>Closed elections won't appear in "Add Candidate"</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Candidates Grid -->
        <div class="col-lg-9">
            <!-- View Toggle -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <?php echo $viewTitle; ?>
                    <span class="badge bg-primary ms-2"><?php echo count($candidates); ?></span>
                </h5>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary active" id="gridViewBtn">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="listViewBtn">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>

            <!-- Candidates Display -->
            <?php if(empty($candidates)): ?>
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-user-slash fa-3x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-600">No Candidates Found</h5>
                        <p class="text-muted">Start by adding a new candidate</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCandidateModal">
                            <i class="fas fa-plus me-1"></i> Add First Candidate
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <!-- Grid View -->
                <div class="row" id="candidatesGridView">
                    <?php foreach ($candidates as $candidate): ?>
                    <div class="col-xl-4 col-md-6 mb-4 candidate-card" 
                         data-name="<?php echo strtolower($candidate['student_id']); ?>"
                         data-position="<?php echo strtolower($candidate['position']); ?>">
                        <div class="card shadow-sm border-left-primary h-100">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start">
                                    <!-- Candidate Photo -->
                                    <div class="flex-shrink-0">
                                        <?php if(!empty($candidate['photo'])): ?>
                                            <img src="/voting/public/assets/uploads/<?php echo $candidate['photo']; ?>" 
                                                 class="rounded-circle border"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Candidate Info -->
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="font-weight-bold text-primary mb-1">
                                            <?php echo htmlspecialchars($candidate['student_id']); ?>
                                        </h6>
                                        <div class="text-xs text-uppercase text-muted mb-1">
                                            <i class="fas fa-bullhorn me-1"></i>
                                            <?php echo htmlspecialchars($candidate['position']); ?>
                                        </div>
                                        <div class="text-xs text-muted mb-2">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo htmlspecialchars($candidate['election_title'] ?? 'N/A'); ?>
                                        </div>
                                        
                                        <!-- Actions -->
                                        <div class="d-flex gap-1 mt-2">
                                            <a href="edit_candidate.php?id=<?php echo $candidate['id']; ?>" 
                                               class="btn btn-outline-warning btn-sm rounded-pill px-3">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <form action="/voting/public/index.php?action=delete_candidate" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this candidate?');">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                                    <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Manifesto Preview -->
                                <?php if(!empty($candidate['manifesto'])): ?>
                                <div class="mt-3 pt-2 border-top">
                                    <p class="small text-muted mb-1">Manifesto:</p>
                                    <p class="small mb-0 text-truncate" style="max-width: 100%;">
                                        <?php echo htmlspecialchars(substr($candidate['manifesto'], 0, 60)); ?>
                                        <?php if(strlen($candidate['manifesto']) > 60): ?>...<?php endif; ?>
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- List View (Hidden by default) -->
                <div class="card shadow d-none" id="candidatesListView">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Candidate</th>
                                    <th>Position</th>
                                    <th>Election</th>
                                    <th>Manifesto</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidates as $candidate): ?>
                                <tr class="candidate-card"
                                    data-name="<?php echo strtolower($candidate['student_id']); ?>"
                                    data-position="<?php echo strtolower($candidate['position']); ?>">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if(!empty($candidate['photo'])): ?>
                                                <img src="/voting/public/assets/uploads/<?php echo $candidate['photo']; ?>" 
                                                     class="rounded-circle me-2"
                                                     style="width: 35px; height: 35px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2"
                                                     style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-white small"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="font-weight-bold"><?php echo htmlspecialchars($candidate['student_id']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($candidate['position']); ?></span>
                                    </td>
                                    <td class="small"><?php echo htmlspecialchars($candidate['election_title'] ?? 'N/A'); ?></td>
                                    <td class="small text-truncate" style="max-width: 200px;">
                                        <?php echo !empty($candidate['manifesto']) ? htmlspecialchars($candidate['manifesto']) : 'No manifesto'; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="edit_candidate.php?id=<?php echo $candidate['id']; ?>" 
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="/voting/public/index.php?action=delete_candidate" 
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure?');">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Candidate Modal -->
<div class="modal fade" id="addCandidateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Candidate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/voting/public/index.php?action=add_candidate" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Election *</label>
                            <select class="form-select" name="election_id" required>
                                <option value="">Select Election...</option>
                                <?php foreach ($elections as $ele): ?>
                                    <?php if($ele['status'] !== 'closed'): ?>
                                    <option value="<?php echo $ele['id']; ?>" <?php echo $ele['id'] == $election_id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ele['title']); ?>
                                    </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Position *</label>
                            <select class="form-select" name="position" required>
                                <option value="">Select Position...</option>
                                <option value="President">President</option>
                                <option value="Vice President">Vice President</option>
                                <option value="Secretary">Secretary</option>
                                <option value="Treasurer">Treasurer</option>
                                <option value="Member">Member</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student ID *</label>
                            <input type="text" class="form-control" name="student_id" required 
                                   placeholder="e.g. ST12345" pattern="[A-Za-z0-9]+" title="Alphanumeric characters only">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Candidate Photo</label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                            <div class="form-text small">Optional. Max size: 2MB</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Manifesto / Slogan</label>
                        <textarea class="form-control" name="manifesto" rows="3" 
                                  placeholder="Describe your campaign platform, goals, or slogan..."></textarea>
                        <div class="form-text small">This will be displayed to voters</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Candidate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Filters and Toggle -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // View Toggle
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');
    const gridView = document.getElementById('candidatesGridView');
    const listView = document.getElementById('candidatesListView');
    
    gridViewBtn.addEventListener('click', function() {
        gridView.classList.remove('d-none');
        listView.classList.add('d-none');
        gridViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');
    });
    
    listViewBtn.addEventListener('click', function() {
        gridView.classList.add('d-none');
        listView.classList.remove('d-none');
        gridViewBtn.classList.remove('active');
        listViewBtn.classList.add('active');
    });
    
    // Search Filter
    const searchInput = document.getElementById('searchInput');
    const positionFilter = document.getElementById('positionFilter');
    const candidateCards = document.querySelectorAll('.candidate-card');
    
    function filterCandidates() {
        const searchTerm = searchInput.value.toLowerCase();
        const positionTerm = positionFilter.value.toLowerCase();
        
        candidateCards.forEach(card => {
            const name = card.getAttribute('data-name');
            const position = card.getAttribute('data-position');
            
            const matchesSearch = name.includes(searchTerm);
            const matchesPosition = positionTerm === '' || position === positionTerm;
            
            if (matchesSearch && matchesPosition) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    searchInput.addEventListener('input', filterCandidates);
    positionFilter.addEventListener('change', filterCandidates);
    
    // Reset Filters
    document.getElementById('resetFilters').addEventListener('click', function() {
        searchInput.value = '';
        positionFilter.value = '';
        filterCandidates();
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
