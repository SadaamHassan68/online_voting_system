<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/models/Election.php';
require_once __DIR__ . '/../../app/controllers/ReportController.php';

require_admin();

$electionModel = new Election($pdo);
$reportController = new ReportController($pdo);

$elections = $electionModel->getAll();
$selected_election_id = $_GET['election_id'] ?? ($elections[0]['id'] ?? null);

$results = [];
if ($selected_election_id) {
    $results = $reportController->getElectionResults($selected_election_id);
}

// Group results by position for Chart.js
$chartData = [];
foreach ($results as $res) {
    $chartData[$res['position']]['labels'][] = $res['student_id'];
    $chartData[$res['position']]['data'][] = $res['vote_count'];
}

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div id="content">
    <h2 class="mb-4 text-primary">Election Results</h2>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
             <h6 class="m-0 font-weight-bold text-primary">Select Election</h6>
        </div>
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
                    <button class="btn btn-primary">View</button>
                </div>
            </form>
        </div>
        <div class="card-footer">
             <a href="/voting/views/admin/print_report.php?election_id=<?php echo $selected_election_id; ?>" target="_blank" class="btn btn-secondary"><i class="fas fa-print"></i> Print Report</a>
             <a href="/voting/public/index.php?action=export_csv&election_id=<?php echo $selected_election_id; ?>" class="btn btn-success"><i class="fas fa-file-csv"></i> Export CSV</a>
        </div>
    </div>

    <?php if ($selected_election_id && !empty($results)): ?>
        <div class="row">
            <?php foreach ($chartData as $position => $data): ?>
            <div class="col-xl-6 col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Results: <?php echo htmlspecialchars($position); ?></h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-bar">
                            <canvas id="chart-<?php echo md5($position); ?>"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                <?php foreach ($chartData as $position => $data): ?>
                new Chart(document.getElementById("chart-<?php echo md5($position); ?>"), {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($data['labels']); ?>,
                        datasets: [{
                            label: "Votes",
                            backgroundColor: "#4e73df",
                            hoverBackgroundColor: "#2e59d9",
                            borderColor: "#4e73df",
                            data: <?php echo json_encode($data['data']); ?>,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
                <?php endforeach; ?>
            });
        </script>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detailed Breakdown</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Candidate ID</th>
                                <th>Votes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['position']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><?php echo $row['vote_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No results found for this election.</div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
