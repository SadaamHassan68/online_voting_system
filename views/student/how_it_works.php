<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';

require_login();

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <h2 class="text-primary mb-4">Voting Process Guide</h2>
            
            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2em;">1</div>
                    <h5>Login</h5>
                    <p class="small text-muted">Securely log in with your Student ID and Password.</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2em;">2</div>
                    <h5>Select Election</h5>
                    <p class="small text-muted">Go to "Vote" page and choose an active election.</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2em;">3</div>
                    <h5>Cast Vote</h5>
                    <p class="small text-muted">Select your preferred candidates and submit your vote.</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2em;">4</div>
                    <h5>View Results</h5>
                    <p class="small text-muted">Check real-time results and participation stats.</p>
                </div>
            </div>

            <hr>
            
            <h4 class="mt-4">Frequently Asked Questions</h4>
            <div class="accordion" id="faqAccordion">
                <div class="card">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne">
                                Can I change my vote?
                            </button>
                        </h5>
                    </div>
                    <div id="collapseOne" class="collapse show" data-parent="#faqAccordion">
                        <div class="card-body">
                            No. Once a vote is submitted, it is final and cannot be changed or deleted.
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingTwo">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo">
                                Is my vote secret?
                            </button>
                        </h5>
                    </div>
                    <div id="collapseTwo" class="collapse" data-parent="#faqAccordion">
                        <div class="card-body">
                            Yes. Your vote is stored with an encrypted hash ensuring anonymity and integrity.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
