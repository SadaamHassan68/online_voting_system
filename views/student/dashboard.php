<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../app/controllers/DashboardController.php';

require_login();

$dashboard = new DashboardController($pdo);
$elections = $dashboard->getStudentElections();

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>

    <!-- Welcome Card -->
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                </div>
                <div class="card-body">
                    <p>Welcome to the <strong><?php echo APP_NAME; ?></strong>. Below are the active elections available for your department.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Elections -->
    <h5 class="mb-3 text-gray-800">Active Elections</h5>
    <div class="row">
        <?php if (empty($elections)): ?>
            <div class="col-12"><div class="alert alert-info">No elections available at the moment.</div></div>
        <?php else: ?>
            <?php foreach ($elections as $election): ?>
                <?php if ($election['status'] === 'active'): ?>
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Faculty of Science (Department: CS)
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($election['title']); ?></div>
                                    
                                    <div class="mt-3 small text-muted">
                                        <i class="fas fa-calendar-alt"></i> End Date: <?php echo date('M d, Y', strtotime($election['end_date'])); ?>
                                    </div>
                                    <div class="mb-2 small text-muted">
                                        <i class="fas fa-hourglass-half"></i> Remaining: <?php echo $election['remaining_days']; ?> Days
                                    </div>

                                    <div class="row no-gutters align-items-center mt-3">
                                        <div class="col-auto">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Participation</div>
                                            <div class="h6 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $election['participation']; ?>%</div>
                                        </div>
                                        <div class="col">
                                            <div class="progress progress-sm mr-2">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $election['participation']; ?>%" aria-valuenow="<?php echo $election['participation']; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-xs text-muted mt-1">Total Votes: <?php echo $election['total_votes']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <hr>
                            <a href="vote.php?election_id=<?php echo $election['id']; ?>" class="btn btn-primary btn-block">
                                Vote Now
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
