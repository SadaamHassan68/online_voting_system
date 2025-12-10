<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';

require_login();

require_once __DIR__ . '/../layout/header.php';
?>

<div id="content" class="container-fluid p-4">
    <?php require_once __DIR__ . '/../layout/navbar_student.php'; ?>

    <!-- Hero Section -->
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm text-center" style="background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url('../../public/assets/img/hero_bg.jpg') center/cover;">
        <div class="container-fluid py-5">
            <h1 class="display-4 fw-bold text-primary">Welcome to Horn of africa University</h1>
            <p class="col-md-8 fs-4 mx-auto text-muted">Empowering students through a secure, transparent, and efficient online voting experience.</p>
            <a href="dashboard.php" class="btn btn-primary btn-lg mt-3 shadow"><i class="fas fa-vote-yea me-2"></i>Go to Elections</a>
        </div>
    </div>

    <!-- About Project Section -->
    <div class="row align-items-md-stretch">
        <div class="col-md-6 mb-4">
            <div class="h-100 p-5 bg-white rounded-3 shadow border-left-primary">
                <h2 class="text-primary mb-3">About Our Project</h2>
                <p>The <strong><?php echo APP_NAME; ?></strong> is a state-of-the-art web application developed to modernize the university's electoral process. By transitioning from manual ballots to a digital platform, we ensure:</p>
                <ul class="list-unstyled mt-4">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Security:</strong> Advanced encryption protects every vote.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Transparency:</strong> Real-time results available to all students.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Efficiency:</strong> Instant tabulation eliminates human error.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Accessibility:</strong> Vote from anywhere, anytime.</li>
                </ul>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="h-100 p-5 text-white bg-dark rounded-3 shadow" style="background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);">
                <h2>Our Mission</h2>
                <p class="fs-5">To foster a democratic culture within the university by providing a voting platform that is trustworthy, easy to use, and accessible to every student.</p>
                <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
                <p>We believe in the power of your voice. This system is designed to ensure that your voice is heard loud and clear.</p>
                <a href="how_it_works.php" class="btn btn-outline-light mt-3">Learn How It Volts</a>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
