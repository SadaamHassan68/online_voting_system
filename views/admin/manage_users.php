<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';

require_admin();

$userModel = new User($pdo);
$error = null;
$success = null;

// Handle Admin Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf()) {
        $error = "Invalid CSRF token.";
    } else {
        $username = trim($_POST['username']);
        $full_name = trim($_POST['full_name']);
        $password = $_POST['password'];
        
        // Basic validation
        if (empty($username) || empty($password) || empty($full_name)) {
            $error = "All fields are required.";
        } else {
            // Using register method with admin role. 
            // Note: User::register uses 'student_id' column, we'll use that for username.
            // Department ID is null for generic admins for now unless needed.
            $result = $userModel->register($username, $password, $full_name, null, 'admin');
            if ($result === true) {
                $success = "New administrator added successfully.";
            } else {
                $error = $result;
            }
        }
    }
}

$admins = $userModel->getAllAdmins();

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div id="content">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Admin Management</h2>
            <p class="text-muted mb-0">Manage system administrators and staff access</p>
        </div>
        <div class="mt-3 mt-md-0">
            <button class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                <i class="fas fa-user-shield me-2"></i> Add New Admin
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Admins List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">Administrators</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                        Total: <?php echo count($admins); ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 ps-4">User</th>
                                    <th class="border-0">Full Name</th>
                                    <th class="border-0">Role</th>
                                    <th class="border-0">Joined Date</th>
                                    <th class="border-0 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($admins as $admin): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-shield text-primary"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold d-block text-dark"><?php echo htmlspecialchars($admin['student_id']); ?></span>
                                                <small class="text-muted">ID: <?php echo $admin['id']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                                    <td>
                                        <span class="badge bg-primary rounded-pill px-3">Administrator</span>
                                    </td>
                                    <td class="text-muted small">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        <?php echo date('M d, Y', strtotime($admin['created_at'])); ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php if($admin['student_id'] !== 'admin' && $admin['id'] != $_SESSION['user_id']): ?>
                                            <!-- Example Delete Action (not implemented in controller but UI ready) -->
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="alert('Delete functionality to be implemented in controller.')">
                                                <i class="fas fa-trash-alt me-1"></i> Remove
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted small fst-italic">Protected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-user-plus me-2 text-primary"></i>Add New Administrator
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">USERNAME / LOGIN ID</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-badge text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" name="username" required placeholder="e.g. admin_jane">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">FULL NAME</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" name="full_name" required placeholder="e.g. Jane Doe">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">PASSWORD</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control border-start-0" name="password" required placeholder="Min 8 characters">
                        </div>
                        <div class="form-text small">This user will have full access to the admin dashboard.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold">
                            <i class="fas fa-save me-2"></i> Create Administrator
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Styling matching Manage Students */
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
    }
    
    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.15);
    }
    
    .input-group-text {
        background-color: #f8fafc;
        border-color: #e2e8f0;
    }
</style>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
