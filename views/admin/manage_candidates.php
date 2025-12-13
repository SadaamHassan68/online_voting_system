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
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-filter text-primary"></i>
                    </span>
                    <select name="election_id" class="form-select border-start-0" onchange="this.form.submit()" style="padding-left: 0.5rem;">
                        <option value="">All Elections</option>
                        <?php foreach ($elections as $ele): ?>
                            <option value="<?php echo $ele['id']; ?>" <?php echo $ele['id'] == $election_id ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ele['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
            
            <!-- Add New Button -->
            <button class="btn btn-primary btn-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addCandidateModal">
                <i class="fas fa-plus me-1"></i> Add Candidate
            </button>
        </div>
    </div>

    <!-- Status Badge -->
    <?php if ($election_id): ?>
    <div class="mb-4">
        <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill bg-light">
            <span class="me-2">
                <i class="fas fa-circle" style="color: <?php echo $election['status'] == 'active' ? '#28a745' : ($election['status'] == 'pending' ? '#ffc107' : '#6c757d'); ?>; font-size: 0.8rem;"></i>
            </span>
            <span class="text-muted small">
                Election Status: 
                <span class="fw-bold text-dark"><?php echo ucfirst($election['status'] ?? 'N/A'); ?></span>
            </span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="row">
        <!-- Candidates Grid -->
        <div class="col-12">
            <!-- View Controls -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-gray-700">
                    <?php echo $viewTitle; ?>
                    <span class="badge bg-light text-dark border ms-2" style="font-size: 0.7rem; font-weight: normal;">
                        <?php echo count($candidates); ?> candidates
                    </span>
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <!-- Search -->
                    <div class="position-relative">
                        <input type="text" class="form-control form-control-sm" id="searchInput" 
                               placeholder="Search candidates..." style="padding-left: 2.5rem; width: 200px;">
                        <i class="fas fa-search position-absolute" style="left: 1rem; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                    </div>
                    
                    <!-- View Toggle -->
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="gridViewBtn" style="border-right: 0;">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="listViewBtn">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Candidates Display -->
            <?php if(empty($candidates)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-user-plus fa-3x text-gray-200"></i>
                        </div>
                        <h5 class="text-gray-600 mb-2">No Candidates Yet</h5>
                        <p class="text-muted mb-4">Start by adding candidates to this election</p>
                        <button class="btn btn-primary btn-sm d-flex align-items-center mx-auto" data-bs-toggle="modal" data-bs-target="#addCandidateModal">
                            <i class="fas fa-plus me-1"></i> Add First Candidate
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <!-- Grid View -->
                <div class="row" id="candidatesGridView">
                    <?php foreach ($candidates as $candidate): ?>
                    <div class="col-xl-4 col-md-6 mb-4 candidate-card">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <!-- Candidate Header -->
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">
                                            <?php echo htmlspecialchars($candidate['student_id']); ?>
                                        </h6>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                                <?php echo htmlspecialchars($candidate['position']); ?>
                                            </span>
                                            <?php if($candidate['status'] ?? null): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small">
                                                    <?php echo ucfirst($candidate['status']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <!-- Edit Button -->
                                    <a href="edit_candidate.php?id=<?php echo $candidate['id']; ?>" 
                                       class="btn btn-sm btn-light border rounded-circle" 
                                       data-bs-toggle="tooltip" 
                                       title="Edit Candidate">
                                        <i class="fas fa-edit text-primary"></i>
                                    </a>
                                </div>
                                
                                <!-- Election Info -->
                                <div class="mb-3">
                                    <p class="small text-muted mb-1">
                                        <i class="fas fa-vote-yea me-1"></i>
                                        Election
                                    </p>
                                    <p class="mb-0 small text-dark">
                                        <?php echo htmlspecialchars($candidate['election_title'] ?? 'N/A'); ?>
                                    </p>
                                </div>
                                
                                <!-- Manifesto Preview -->
                                <?php if(!empty($candidate['manifesto'])): ?>
                                <div class="border-top pt-3">
                                    <p class="small text-muted mb-2">Manifesto</p>
                                    <p class="small mb-0 text-dark" style="line-height: 1.5;">
                                        <?php 
                                        $manifesto = htmlspecialchars($candidate['manifesto']);
                                        echo strlen($manifesto) > 80 ? substr($manifesto, 0, 80) . '...' : $manifesto;
                                        ?>
                                    </p>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Photo Preview -->
                                <div class="mt-3 text-center">
                                    <?php if(!empty($candidate['photo'])): ?>
                                        <img src="/voting/public/assets/uploads/<?php echo $candidate['photo']; ?>" 
                                             class="rounded-circle border"
                                             style="width: 80px; height: 80px; object-fit: cover;"
                                             alt="<?php echo htmlspecialchars($candidate['student_id']); ?>">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border"
                                             style="width: 80px; height: 80px;">
                                            <i class="fas fa-user text-gray-400 fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Footer Actions -->
                            <div class="card-footer bg-white border-0 border-top pt-3">
                                <div class="d-flex justify-content-between">
                                    <span class="small text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('M d, Y', strtotime($candidate['created_at'] ?? 'now')); ?>
                                    </span>
                                    <a href="edit_candidate.php?id=<?php echo $candidate['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Manage <i class="fas fa-arrow-right ms-1 small"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- List View (Hidden by default) -->
                <div class="card border-0 shadow-sm d-none" id="candidatesListView">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="bg-light">
                                    <th class="border-0 ps-4">Candidate</th>
                                    <th class="border-0">Position</th>
                                    <th class="border-0">Election</th>
                                    <th class="border-0">Manifesto</th>
                                    <th class="border-0 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidates as $candidate): ?>
                                <tr class="border-top">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <?php if(!empty($candidate['photo'])): ?>
                                                <img src="/voting/public/assets/uploads/<?php echo $candidate['photo']; ?>" 
                                                     class="rounded-circle me-3 border"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3 border"
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-gray-400"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <span class="fw-bold d-block"><?php echo htmlspecialchars($candidate['student_id']); ?></span>
                                                <small class="text-muted">ID: <?php echo $candidate['id']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                                            <?php echo htmlspecialchars($candidate['position']); ?>
                                        </span>
                                    </td>
                                    <td class="small">
                                        <?php echo htmlspecialchars($candidate['election_title'] ?? 'N/A'); ?>
                                    </td>
                                    <td style="max-width: 250px;">
                                        <p class="small mb-0 text-truncate">
                                            <?php echo !empty($candidate['manifesto']) ? htmlspecialchars($candidate['manifesto']) : '—'; ?>
                                        </p>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="edit_candidate.php?id=<?php echo $candidate['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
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
        <div class="modal-content border-0">
            <div class="modal-header bg-light border-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title text-dark mb-1">Add New Candidate</h5>
                    <p class="text-muted small mb-0">Fill in the candidate details below</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/voting/public/index.php?action=add_candidate" method="POST" enctype="multipart/form-data">
                <div class="modal-body px-4 pt-0">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" name="election_id" id="electionSelect" required>
                                    <option value="">Select Election</option>
                                    <?php foreach ($elections as $ele): ?>
                                        <?php if($ele['status'] !== 'closed'): ?>
                                        <option value="<?php echo $ele['id']; ?>" <?php echo $ele['id'] == $election_id ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($ele['title']); ?>
                                        </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <label for="electionSelect">
                                    <i class="fas fa-vote-yea me-1 text-primary"></i> Election *
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" name="position" id="positionSelect" required>
                                    <option value="">Select Position</option>
                                    <option value="President">President</option>
                                    <option value="Vice President">Vice President</option>
                                    <option value="Secretary">Secretary</option>
                                    <option value="Treasurer">Treasurer</option>
                                    <option value="Member">Member</option>
                                </select>
                                <label for="positionSelect">
                                    <i class="fas fa-bullhorn me-1 text-primary"></i> Position *
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="student_id" id="studentId" required 
                                       placeholder="ST12345" pattern="[A-Za-z0-9]+">
                                <label for="studentId">
                                    <i class="fas fa-id-card me-1 text-primary"></i> Student ID *
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="file" class="form-control" name="photo" id="photoInput" accept="image/*">
                                <label for="photoInput">
                                    <i class="fas fa-camera me-1 text-primary"></i> Candidate Photo
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label text-dark mb-2">
                            <i class="fas fa-file-alt me-1 text-primary"></i> Manifesto / Campaign Statement
                        </label>
                        <textarea class="form-control" name="manifesto" rows="4" 
                                  placeholder="Describe the candidate's platform, goals, or campaign slogan..."></textarea>
                        <div class="form-text text-muted small">
                            This will be displayed to voters during the election
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 d-flex align-items-center">
                        <i class="fas fa-plus me-2"></i> Add Candidate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    .candidate-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .candidate-card:hover {
        transform: translateY(-2px);
    }
    
    .candidate-card .card:hover {
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
    }
    
    /* Form styles */
    .form-control, .form-select {
        border-radius: 0.5rem;
        border: 1px solid #dee2e6;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
    }
    
    /* Badge styles */
    .badge.bg-opacity-10 {
        background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
    }
    
    /* Table styles */
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
    }
    
    /* Modal styles */
    .modal-content {
        border-radius: 1rem;
    }
    
    /* Search input */
    #searchInput {
        border-radius: 2rem;
        border: 1px solid #dee2e6;
        padding-left: 2.5rem;
        transition: all 0.2s;
    }
    
    #searchInput:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        width: 250px !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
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
        gridViewBtn.classList.replace('btn-outline-secondary', 'btn-secondary');
        listViewBtn.classList.replace('btn-secondary', 'btn-outline-secondary');
    });
    
    listViewBtn.addEventListener('click', function() {
        gridView.classList.add('d-none');
        listView.classList.remove('d-none');
        gridViewBtn.classList.remove('active');
        listViewBtn.classList.add('active');
        gridViewBtn.classList.replace('btn-secondary', 'btn-outline-secondary');
        listViewBtn.classList.replace('btn-outline-secondary', 'btn-secondary');
    });
    
    // Search Filter
    const searchInput = document.getElementById('searchInput');
    const candidateCards = document.querySelectorAll('.candidate-card');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        candidateCards.forEach(card => {
            const cardText = card.textContent.toLowerCase();
            if (cardText.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
    
    // Photo preview for modal (optional enhancement)
    const photoInput = document.getElementById('photoInput');
    if (photoInput) {
        photoInput.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                const label = document.querySelector('label[for="photoInput"]');
                label.innerHTML = `<i class="fas fa-camera me-1 text-primary"></i> ${fileName}`;
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>