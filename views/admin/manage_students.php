<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';
require_once __DIR__ . '/../../app/helpers/validation.php';

require_admin();

$userModel = new User($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf_token($_POST['csrf_token'])) {
        $sid = sanitize_input($_POST['student_id']);
        $name = sanitize_input($_POST['full_name']);
        $pass = $_POST['password'];
        
        try {
            if ($userModel->register($sid, $pass, $name)) {
                $success = "Student added successfully.";
            } else {
                $error = "Failed to add student.";
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    } else {
        $error = "CSRF Error";
    }
}

$students = $userModel->getAllStudents();
$totalStudents = count($students);

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div id="content">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Student Management</h1>
            <p class="mb-0 text-muted">Register and manage student accounts</p>
        </div>
        
        <!-- Quick Stats -->
        <div class="mt-3 mt-md-0">
            <div class="d-flex align-items-center gap-3">
                <div class="text-center px-3 py-2 bg-light rounded-3">
                    <div class="text-primary fw-bold fs-4"><?php echo $totalStudents; ?></div>
                    <div class="text-muted small">Total Students</div>
                </div>
                <button class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="fas fa-user-plus me-2"></i> Add Student
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="alert-container mb-4">
        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <span><?php echo $error; ?></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2"></i>
                    <span><?php echo $success; ?></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <!-- Add Student Form Card -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0 pt-4">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-user-plus text-primary me-2"></i> Register New Student
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" id="addStudentForm">
                        <?php echo csrf_field(); ?>
                        
                        <div class="mb-4">
                            <label class="form-label text-dark fw-medium mb-2">
                                <i class="fas fa-id-card text-primary me-1"></i> Student ID *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-hashtag text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0" 
                                       name="student_id" 
                                       required
                                       placeholder="e.g., STU2024001"
                                       pattern="[A-Za-z0-9]+"
                                       title="Alphanumeric characters only">
                            </div>
                            <div class="form-text text-muted small mt-1">Unique student identifier</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-dark fw-medium mb-2">
                                <i class="fas fa-user text-primary me-1"></i> Full Name *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-user-circle text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control border-start-0" 
                                       name="full_name" 
                                       required
                                       placeholder="John Doe">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-dark fw-medium mb-2">
                                <i class="fas fa-key text-primary me-1"></i> Password *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-start-0" 
                                       id="passwordInput"
                                       name="password" 
                                       required
                                       placeholder="••••••••"
                                       minlength="8">
                                <button class="input-group-text border-start-0 bg-light" type="button" id="togglePassword">
                                    <i class="fas fa-eye text-muted"></i>
                                </button>
                            </div>
                            <div class="form-text text-muted small mt-1">Minimum 8 characters</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar" id="passwordStrength" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill py-3">
                                <i class="fas fa-save me-2"></i> Register Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Student List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-4">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-users text-primary me-2"></i> Student Directory
                    </h5>
                    <div class="d-flex gap-2">
                        <div class="position-relative">
                            <input type="text" 
                                   class="form-control form-control-sm rounded-pill" 
                                   id="searchStudents" 
                                   placeholder="Search students..."
                                   style="padding-left: 2.5rem; width: 200px;">
                            <i class="fas fa-search position-absolute" 
                               style="left: 1rem; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill" type="button" 
                                    data-bs-toggle="dropdown">
                                <i class="fas fa-filter"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end shadow">
                                <a class="dropdown-item" href="#" onclick="sortTable('student_id')">
                                    <i class="fas fa-sort-alpha-down me-2"></i> Sort by ID
                                </a>
                                <a class="dropdown-item" href="#" onclick="sortTable('full_name')">
                                    <i class="fas fa-sort-alpha-down me-2"></i> Sort by Name
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" onclick="resetView()">
                                    <i class="fas fa-redo me-2"></i> Reset View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <?php if(empty($students)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-user-graduate fa-3x text-gray-200"></i>
                            </div>
                            <h5 class="text-gray-600 mb-2">No Students Registered</h5>
                            <p class="text-muted mb-4">Start by registering your first student</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="studentsTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 ps-4 fw-medium text-muted">Student ID</th>
                                        <th class="border-0 fw-medium text-muted">Full Name</th>
                                        <th class="border-0 fw-medium text-muted">Status</th>
                                        <th class="border-0 fw-medium text-muted">Joined Date</th>
                                        <th class="border-0 pe-4 fw-medium text-muted text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                    <tr class="student-row" data-search="<?php echo strtolower(htmlspecialchars($student['student_id'] . ' ' . $student['full_name'])); ?>">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-placeholder me-3">
                                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                                                         style="width: 40px; height: 40px; font-weight: bold;">
                                                        <?php echo strtoupper(substr($student['full_name'], 0, 1)); ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span class="fw-bold text-dark d-block"><?php echo htmlspecialchars($student['student_id']); ?></span>
                                                    <small class="text-muted">ID: <?php echo $student['id']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark"><?php echo htmlspecialchars($student['full_name']); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                                                <i class="fas fa-circle small me-1"></i> Active
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-muted small">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo date('M d, Y', strtotime($student['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" 
                                                        onclick="viewStudent(<?php echo $student['id']; ?>)"
                                                        data-bs-toggle="tooltip" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3 ms-1"
                                                        onclick="editStudent(<?php echo $student['id']; ?>)"
                                                        data-bs-toggle="tooltip" title="Edit Student">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-1"
                                                        onclick="confirmDelete(<?php echo $student['id']; ?>)"
                                                        data-bs-toggle="tooltip" title="Delete Student">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Table Footer -->
                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center py-3 px-4">
                            <div class="text-muted small">
                                Showing <?php echo $totalStudents; ?> student<?php echo $totalStudents != 1 ? 's' : ''; ?>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="exportStudents()">
                                    <i class="fas fa-download me-1"></i> Export List
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    .card {
        border-radius: 1rem;
    }
    
    .card-header {
        border-radius: 1rem 1rem 0 0 !important;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
    
    .form-control, .form-select {
        border-radius: 0.5rem;
        border: 1px solid #dee2e6;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
    }
    
    .form-control.border-start-0:focus {
        box-shadow: none;
        border-color: #dee2e6;
    }
    
    .student-row {
        transition: background-color 0.15s;
        border-bottom: 1px solid #f1f3f4;
    }
    
    .student-row:hover {
        background-color: #f8f9fa;
    }
    
    .student-row:last-child {
        border-bottom: 0;
    }
    
    .avatar-placeholder .rounded-circle {
        transition: all 0.2s;
    }
    
    .student-row:hover .avatar-placeholder .rounded-circle {
        transform: scale(1.05);
        background-color: rgba(102, 126, 234, 0.15) !important;
    }
    
    /* Progress bar for password strength */
    .progress {
        background-color: #e9ecef;
        border-radius: 2px;
    }
    
    .progress-bar {
        background-color: #28a745;
        border-radius: 2px;
        transition: width 0.3s ease;
    }
    
    /* Table styles */
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
        vertical-align: middle;
    }
    
    .table tbody tr:last-child td {
        border-bottom: 0;
    }
    
    /* Search input */
    #searchStudents {
        border: 1px solid #dee2e6;
        transition: all 0.2s;
    }
    
    #searchStudents:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        width: 250px !important;
    }
    
    /* Badge styles */
    .badge.bg-opacity-10 {
        background-color: rgba(var(--bs-success-rgb), 0.1) !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Password toggle visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye text-muted"></i>' : '<i class="fas fa-eye-slash text-muted"></i>';
        });
    }
    
    // Password strength indicator
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (password.length >= 12) strength += 15;
            if (/[A-Z]/.test(password)) strength += 20;
            if (/[a-z]/.test(password)) strength += 20;
            if (/[0-9]/.test(password)) strength += 20;
            if (/[^A-Za-z0-9]/.test(password)) strength += 20;
            
            const strengthBar = document.getElementById('passwordStrength');
            strengthBar.style.width = Math.min(strength, 100) + '%';
            
            // Update color based on strength
            if (strength < 40) {
                strengthBar.style.backgroundColor = '#dc3545';
            } else if (strength < 70) {
                strengthBar.style.backgroundColor = '#ffc107';
            } else {
                strengthBar.style.backgroundColor = '#28a745';
            }
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchStudents');
    const studentRows = document.querySelectorAll('.student-row');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            studentRows.forEach(row => {
                const searchData = row.getAttribute('data-search');
                if (searchData.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Form validation
    const form = document.getElementById('addStudentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const password = document.getElementById('passwordInput').value;
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long');
                document.getElementById('passwordInput').focus();
                return false;
            }
            return true;
        });
    }
});

// Student management functions
function viewStudent(id) {
    alert('View student details for ID: ' + id);
    // Implement modal or redirect to view page
}

function editStudent(id) {
    alert('Edit student with ID: ' + id);
    // Implement edit functionality
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
        alert('Delete student with ID: ' + id);
        // Implement delete functionality
        // window.location.href = '/delete-student.php?id=' + id;
    }
}

function sortTable(column) {
    alert('Sort by ' + column);
    // Implement sorting logic
}

function resetView() {
    const searchInput = document.getElementById('searchStudents');
    if (searchInput) searchInput.value = '';
    
    const studentRows = document.querySelectorAll('.student-row');
    studentRows.forEach(row => {
        row.style.display = '';
    });
}

function exportStudents() {
    alert('Exporting student list...');
    // Implement export functionality
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>