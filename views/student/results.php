<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../app/models/Election.php';
require_once __DIR__ . '/../../app/controllers/ReportController.php';

require_login();

$electionModel = new Election($pdo);
$reportController = new ReportController($pdo);

// Student can only see results of Closed elections typically
// But let's allow seeing Active for transparency if desired, or fitlers
$elections = $electionModel->getAll(); // Need logic to filter closed only?
// For demo, show all.

$selected_election_id = $_GET['election_id'] ?? ($elections[0]['id'] ?? null);

$results = [];
if ($selected_election_id) {
    $results = $reportController->getElectionResults($selected_election_id);
}

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Election Results</h1>
    </div>

     <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="input-group">
                    <select class="form-select" name="election_id" onchange="this.form.submit()">
                        <?php foreach($elections as $ele): ?>
                            <option value="<?php echo $ele['id']; ?>" <?php echo $ele['id'] == $selected_election_id ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ele['title']); ?> (<?php echo $ele['status']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>
    
    <?php if ($selected_election_id && !empty($results)): ?>
        <div class="row">
             <?php foreach ($results as $row): ?>
                <div class="col-md-6 mb-3">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1"><?php echo htmlspecialchars($row['position']); ?></div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($row['student_id']); ?></div>
                                </div>
                                <div class="col-auto">
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $row['vote_count']; ?> votes</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
             <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No results available.</div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
