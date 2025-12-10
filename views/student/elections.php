<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../app/controllers/DashboardController.php';

require_login();

// We can reuse DashboardController or make a new ElectionController method for students.
// DashboardController::getStudentElections() returns all elections with stats, which is good.
$dashboard = new DashboardController($pdo);
$elections = $dashboard->getStudentElections();

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>

    <h1 class="h3 mb-4 text-gray-800">Elections</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <ul class="nav nav-tabs card-header-tabs" id="electionTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">Active</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">Upcoming</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="closed-tab" data-bs-toggle="tab" data-bs-target="#closed" type="button" role="tab">Closed</button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="electionTabsContent">
                
                <!-- Active Elections -->
                <div class="tab-pane fade show active" id="active" role="tabpanel">
                    <div class="row">
                        <?php 
                        $hasActive = false;
                        foreach ($elections as $ele) {
                            if ($ele['status'] === 'active') {
                                $hasActive = true;
                                ?>
                                <div class="col-xl-6 col-md-6 mb-4">
                                    <div class="card border-left-success shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($ele['title']); ?></div>
                                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active</div>
                                                    <div class="mt-2 text-muted small"><i class="fas fa-clock"></i> Ends: <?php echo date('M d, Y h:i A', strtotime($ele['end_date'])); ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                            <hr>
                                            <a href="vote.php?election_id=<?php echo $ele['id']; ?>" class="btn btn-success btn-block">Vote Now</a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        if (!$hasActive) echo '<div class="col-12 text-center text-muted py-3">No active elections at the moment.</div>';
                        ?>
                    </div>
                </div>

                <!-- Pending/Upcoming Elections -->
                <div class="tab-pane fade" id="pending" role="tabpanel">
                    <div class="row">
                        <?php 
                        $hasPending = false;
                        foreach ($elections as $ele) {
                            if ($ele['status'] === 'pending') {
                                $hasPending = true;
                                ?>
                                <div class="col-xl-6 col-md-6 mb-4">
                                    <div class="card border-left-warning shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($ele['title']); ?></div>
                                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Upcoming</div>
                                                    <div class="mt-2 text-muted small"><i class="fas fa-calendar-alt"></i> Starts: <?php echo date('M d, Y h:i A', strtotime($ele['start_date'])); ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-hourglass-start fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                            <hr>
                                            <button class="btn btn-secondary btn-block" disabled>Not Started Yet</button>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        if (!$hasPending) echo '<div class="col-12 text-center text-muted py-3">No upcoming elections found.</div>';
                        ?>
                    </div>
                </div>

                <!-- Closed Elections -->
                <div class="tab-pane fade" id="closed" role="tabpanel">
                    <div class="row">
                        <?php 
                        $hasClosed = false;
                        foreach ($elections as $ele) {
                            if ($ele['status'] === 'closed') {
                                $hasClosed = true;
                                ?>
                                <div class="col-xl-6 col-md-6 mb-4">
                                    <div class="card border-left-secondary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($ele['title']); ?></div>
                                                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Closed</div>
                                                    <div class="mt-2 text-muted small"><i class="fas fa-check-circle"></i> Ended: <?php echo date('M d, Y', strtotime($ele['end_date'])); ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-archive fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                            <hr>
                                            <a href="results.php?election_id=<?php echo $ele['id']; ?>" class="btn btn-outline-primary btn-block">View Results</a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        if (!$hasClosed) echo '<div class="col-12 text-center text-muted py-3">No closed elections.</div>';
                        ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
