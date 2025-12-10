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

<div id="content">
    <h2 class="mb-4 text-primary">Manage Elections</h2>

    <!-- Create Election Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Create New Election</h6>
        </div>
        <div class="card-body">
            <form action="/voting/public/index.php?action=create_election" method="POST">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Election Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" class="form-control" name="description">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="datetime-local" class="form-control" name="start_date" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="datetime-local" class="form-control" name="end_date" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Create Election</button>
            </form>
        </div>
    </div>

    <!-- Elections List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Existing Elections</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($elections as $election): ?>
                        <tr>
                            <td><?php echo $election['id']; ?></td>
                            <td><?php echo htmlspecialchars($election['title']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $election['status'] == 'active' ? 'success' : ($election['status'] == 'closed' ? 'danger' : 'warning'); ?>">
                                    <?php echo ucfirst($election['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $election['start_date']; ?></td>
                            <td><?php echo $election['end_date']; ?></td>
                            <td>
                                <form action="/voting/public/index.php?action=update_election_status" method="POST" style="display:inline-block;">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="election_id" value="<?php echo $election['id']; ?>">
                                    <?php if ($election['status'] !== 'active'): ?>
                                        <button type="submit" name="status" value="active" class="btn btn-success btn-sm">Start</button>
                                    <?php endif; ?>
                                    <?php if ($election['status'] !== 'closed'): ?>
                                        <button type="submit" name="status" value="closed" class="btn btn-danger btn-sm">Close</button>
                                    <?php endif; ?>
                                </form>
                                <a href="manage_candidates.php?election_id=<?php echo $election['id']; ?>" class="btn btn-info btn-sm text-white">Candidates</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
