<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/models/Election.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';

require_admin();

$electionModel = new Election($pdo);
$elections = $electionModel->getAll();

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<style>
    .page-header {
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .content-card {
        background: white;
        border-radius: 1rem;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card-header-modern {
        background: white;
        padding: 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .form-label-modern {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-modern {
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }

    .form-control-modern:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-modern th {
        background: #f9fafb;
        padding: 1rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-modern td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
        color: var(--text-main);
    }

    .table-modern tr:last-child td {
        border-bottom: none;
    }

    .table-modern tr:hover td {
        background: #f9fafb;
    }

    .badge-modern {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-active { background: #dcfce7; color: #166534; }
    .badge-closed { background: #f1f5f9; color: #475569; }
    .badge-scheduled { background: #fef9c3; color: #854d0e; }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
        margin-right: 0.25rem;
    }

    .btn-action:hover { transform: translateY(-1px); }
    
    .btn-start { background: #dcfce7; color: #166534; }
    .btn-close-ele { background: #fee2e2; color: #991b1b; }
    .btn-view { background: #e0e7ff; color: #3730a3; }
</style>

<div id="content">
    <div class="page-header">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Elections</h2>
            <p class="text-muted mb-0">Create and manage your voting events</p>
        </div>
        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#createElectionCard">
            <i class="fas fa-plus me-2"></i>New Election
        </button>
    </div>

    <!-- Create Election Form (Collapsible) -->
    <div class="collapse mb-4" id="createElectionCard">
        <div class="content-card">
            <div class="card-header-modern">
                <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-edit me-2"></i>Create New Election</h6>
            </div>
            <div class="card-body p-4">
                <form action="/voting/public/index.php?action=create_election" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label-modern">Election Title</label>
                            <input type="text" class="form-control form-control-modern" name="title" required placeholder="e.g. Student Council Election 2024">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-modern">Status</label>
                            <select class="form-select form-control-modern" disabled>
                                <option>Scheduled (Default)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-modern">Description</label>
                            <textarea class="form-control form-control-modern" name="description" rows="2" placeholder="Brief description of the election..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern">Start Date & Time</label>
                            <input type="datetime-local" class="form-control form-control-modern" name="start_date" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-modern">End Date & Time</label>
                            <input type="datetime-local" class="form-control form-control-modern" name="end_date" required>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light" data-bs-toggle="collapse" data-bs-target="#createElectionCard">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Create Election</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Elections List -->
    <div class="content-card">
        <div class="card-header-modern">
            <h6 class="mb-0 fw-bold text-dark">All Elections</h6>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Search elections...">
            </div>
        </div>
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title / Description</th>
                        <th>Timeline</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($elections)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                <p>No elections found. Create one to get started.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($elections as $election): ?>
                        <tr>
                            <td><span class="text-muted">#<?php echo $election['id']; ?></span></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($election['title']); ?></div>
                                <div class="small text-muted text-truncate" style="max-width: 250px;">
                                    <?php echo htmlspecialchars($election['description'] ?? 'No description'); ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column small">
                                    <span class="text-success"><i class="fas fa-play me-1"></i> <?php echo date('M d, H:i', strtotime($election['start_date'])); ?></span>
                                    <span class="text-danger"><i class="fas fa-stop me-1"></i> <?php echo date('M d, H:i', strtotime($election['end_date'])); ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if ($election['status'] == 'active'): ?>
                                    <span class="badge-modern badge-active"><i class="fas fa-dot-circle me-1"></i>Active</span>
                                <?php elseif ($election['status'] == 'closed'): ?>
                                    <span class="badge-modern badge-closed">Closed</span>
                                <?php else: ?>
                                    <span class="badge-modern badge-scheduled">Scheduled</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end">
                                    <a href="manage_candidates.php?election_id=<?php echo $election['id']; ?>" class="btn-action btn-view" title="Manage Candidates">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    
                                    <form action="/voting/public/index.php?action=update_election_status" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="election_id" value="<?php echo $election['id']; ?>">
                                        
                                        <?php if ($election['status'] !== 'active' && $election['status'] !== 'closed'): ?>
                                            <button type="submit" name="status" value="active" class="btn-action btn-start" title="Start Election">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php if ($election['status'] == 'active'): ?>
                                            <button type="submit" name="status" value="closed" class="btn-action btn-close-ele" title="End Election" onclick="return confirm('Are you sure you want to close this election?');">
                                                <i class="fas fa-stop"></i>
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
