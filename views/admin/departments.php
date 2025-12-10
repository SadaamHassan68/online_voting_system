<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/controllers/DepartmentController.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';

require_admin();

$departmentController = new DepartmentController($pdo);
$departments = $departmentController->index();

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div id="content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Departments</h1>
    </div>

    <div class="row">
        <!-- Add Department Form -->
        <div class="col-xl-4 col-md-5 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Add New Department</h6>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo APP_URL; ?>/public/index.php?action=add_department" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Department Name</label>
                            <input type="text" class="form-control" name="name" required placeholder="e.g. Computer Science">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Department Code</label>
                            <input type="text" class="form-control" name="code" required placeholder="e.g. CS">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Department</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Departments List -->
        <div class="col-xl-8 col-md-7 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Existing Departments</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($departments)): ?>
                                    <tr><td colspan="4" class="text-center">No departments found.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($departments as $dept): ?>
                                    <tr>
                                        <td><?php echo $dept['id']; ?></td>
                                        <td><?php echo htmlspecialchars($dept['name']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($dept['code']); ?></span></td>
                                        <td>
                                            <form action="<?php echo APP_URL; ?>/public/index.php?action=delete_department" method="POST" onsubmit="return confirm('Are you sure? This might affect students linked to this department.');">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="department_id" value="<?php echo $dept['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm p-1 px-2"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
