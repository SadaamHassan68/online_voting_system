<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/models/Candidate.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';
require_once __DIR__ . '/../../app/helpers/validation.php';

require_admin();

$id = $_GET['id'] ?? null;
if (!$id) {
    redirect('manage_elections.php');
}

$candidateModel = new Candidate($pdo);
$candidate = $candidateModel->findById($id);

if (!$candidate) {
    die("Candidate not found");
}

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div id="content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Candidate</h1>
        <a href="manage_candidates.php?election_id=<?php echo $candidate['election_id']; ?>" class="btn btn-sm btn-secondary shadow-sm">Cancel</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="/voting/public/index.php?action=update_candidate" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                <input type="hidden" name="election_id" value="<?php echo $candidate['election_id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label">Student ID</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($candidate['student_id']); ?>" disabled>
                    <small class="text-muted">Student ID cannot be changed.</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <select class="form-control" name="position" required>
                        <option value="President" <?php echo $candidate['position'] == 'President' ? 'selected' : ''; ?>>President</option>
                        <option value="Vice President" <?php echo $candidate['position'] == 'Vice President' ? 'selected' : ''; ?>>Vice President</option>
                        <option value="Secretary" <?php echo $candidate['position'] == 'Secretary' ? 'selected' : ''; ?>>Secretary</option>
                        <option value="Treasurer" <?php echo $candidate['position'] == 'Treasurer' ? 'selected' : ''; ?>>Treasurer</option>
                    </select>
                </div>
                
                <div class="mb-3">
                     <label class="form-label">Manifesto / Slogan</label>
                     <textarea class="form-control" name="manifesto" rows="2"><?php echo htmlspecialchars($candidate['manifesto']); ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Update Photo (Optional)</label>
                    <input type="file" class="form-control" name="photo" accept="image/*">
                    <?php if($candidate['photo']): ?>
                        <div class="mt-2">
                            <img src="/voting/public/assets/uploads/<?php echo $candidate['photo']; ?>" width="50"> <small>Current</small>
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Candidate</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
