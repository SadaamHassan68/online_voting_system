<?php
require_once __DIR__ . '/../config/app_config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
require_once __DIR__ . '/../app/models/Department.php';

$deptModel = new Department($pdo);
$departments = $deptModel->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Secure Voting System</title>
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
        :root {
            /* Modern Indigo Theme */
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            --secondary-gradient: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
            --success-color: #10b981;
            --dark-bg: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.98);
            --shadow-lg: 0 25px 60px rgba(0, 0, 0, 0.15);
            --shadow-sm: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--secondary-gradient);
            opacity: 0.1;
            z-index: -1;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
            animation: slideUp 0.8s ease-out;
        }
        
        .register-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--primary-gradient);
        }
        
        .header-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            background: var(--secondary-gradient);
            border-radius: 20px;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3);
        }
        
        .logo-wrapper i {
            font-size: 32px;
            color: white;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            background: var(--secondary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #6c757d;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .alert-container {
            margin-bottom: 1.5rem;
            animation: fadeInDown 0.5s ease-out;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.25rem;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-label .required {
            color: #e53e3e;
        }
        
        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within {
            border-color: #4facfe;
            box-shadow: 0 5px 20px rgba(79, 172, 254, 0.1);
        }
        
        .input-group-text {
            background: #f8f9fa;
            border: none;
            color: #6c757d;
            padding: 0.75rem 1rem;
            min-width: 45px;
            justify-content: center;
        }
        
        .form-control, .form-select {
            border: none;
            padding: 0.75rem;
            font-size: 1rem;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            background: transparent;
        }
        
        .form-control::placeholder {
            color: #adb5bd;
        }
        
        .form-select {
            cursor: pointer;
        }
        
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }
        
        .strength-bar {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            margin-top: 0.25rem;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            background: #dc3545;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        .btn-register {
            background: var(--primary-gradient);
            border: none;
            padding: 0.875rem;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            margin-top: 1rem;
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.3);
            width: 100%;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }
        
        .btn-register:active {
            transform: translateY(0);
        }
        
        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
        }
        
        .login-link a {
            color: #4facfe;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .login-link a:hover {
            color: #667eea;
            text-decoration: underline;
        }
        
        .terms {
            font-size: 0.85rem;
            color: #6c757d;
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .terms a {
            color: #4facfe;
            text-decoration: none;
        }
        
        .footer {
            text-align: center;
            margin-top: 2rem;
            color: #adb5bd;
            font-size: 0.85rem;
        }
        
        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 576px) {
            .register-card {
                padding: 2rem 1.5rem;
            }
            
            .logo-wrapper {
                width: 60px;
                height: 60px;
            }
            
            .logo-wrapper i {
                font-size: 28px;
            }
            
            .page-title {
                font-size: 1.75rem;
            }
        }
        
        /* Loading animation */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }
        
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
        
        /* Password validation */
        .password-hint {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        
        .validation-check {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
        
        .validation-check i {
            font-size: 0.9rem;
        }
        
        .validation-check.valid {
            color: #28a745;
        }
        
        .validation-check.invalid {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="header-section">
                <div class="logo-wrapper">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1 class="page-title">Create Account</h1>
                <p class="page-subtitle">Join our secure voting community</p>
            </div>
            
            <div class="alert-container">
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        <?php echo htmlspecialchars($_GET['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            </div>

            <form id="registerForm" action="<?php echo APP_URL; ?>/public/index.php?action=register" method="POST" novalidate>
                <?php echo csrf_field(); ?>
                
                <div class="form-section">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-person"></i>
                            Full Name
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   name="full_name" 
                                   required 
                                   placeholder="Enter your full name"
                                   autocomplete="name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-person-badge"></i>
                            Student ID
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-card-heading"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   name="student_id" 
                                   required 
                                   placeholder="e.g., STU20240001"
                                   pattern="[A-Za-z0-9]+"
                                   title="Alphanumeric characters only"
                                   autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-building"></i>
                            Department
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-building-fill"></i>
                            </span>
                            <select class="form-select" name="department_id" required>
                                <option value="" selected disabled>Select your department</option>
                                <?php foreach($departments as $dept): ?>
                                    <option value="<?php echo $dept['id']; ?>">
                                        <?php echo htmlspecialchars($dept['name']); ?> (<?php echo htmlspecialchars($dept['code']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-key"></i>
                            Password
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   placeholder="Create a strong password"
                                   minlength="8"
                                   autocomplete="new-password">
                            <span class="input-group-text cursor-pointer" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                        <div class="password-hint">
                            Must be at least 8 characters with letters and numbers
                        </div>
                        <div class="strength-bar">
                            <div class="strength-fill" id="passwordStrength"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-key-fill"></i>
                            Confirm Password
                            <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" 
                                   class="form-control" 
                                   id="confirmPassword" 
                                   name="confirm_password" 
                                   required 
                                   placeholder="Re-enter your password"
                                   autocomplete="new-password">
                        </div>
                        <div class="validation-check" id="passwordMatch">
                            <i class="bi bi-x-circle"></i>
                            <span>Passwords must match</span>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-register" id="submitBtn">
                        <span>Create Account</span>
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
                
                <div class="terms">
                    By registering, you agree to our 
                    <a href="<?php echo APP_URL; ?>/public/terms.php">Terms of Service</a> 
                    and 
                    <a href="<?php echo APP_URL; ?>/public/privacy.php">Privacy Policy</a>
                </div>
            </form>
            
            <div class="login-link">
                <p>Already have an account? 
                    <a href="<?php echo APP_URL; ?>/public/login.php" class="fw-semibold">Sign in here</a>
                </p>
            </div>
            
            <div class="footer">
                <p>&copy; <?php echo date('Y'); ?> Secure Voting System. All rights reserved.</p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const passwordMatch = document.getElementById('passwordMatch');
        const passwordStrength = document.getElementById('passwordStrength');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.getElementById('registerForm');
        
        // Password strength checker
        password.addEventListener('input', function() {
            const pass = this.value;
            let strength = 0;
            
            // Length check
            if (pass.length >= 8) strength += 25;
            if (pass.length >= 12) strength += 15;
            
            // Complexity checks
            if (/[A-Z]/.test(pass)) strength += 20;
            if (/[a-z]/.test(pass)) strength += 20;
            if (/[0-9]/.test(pass)) strength += 20;
            if (/[^A-Za-z0-9]/.test(pass)) strength += 20;
            
            // Update strength bar
            passwordStrength.style.width = Math.min(strength, 100) + '%';
            
            // Update color based on strength
            if (strength < 40) {
                passwordStrength.style.background = '#dc3545';
            } else if (strength < 70) {
                passwordStrength.style.background = '#ffc107';
            } else {
                passwordStrength.style.background = '#28a745';
            }
        });
        
        // Password match checker
        function checkPasswordMatch() {
            if (password.value && confirmPassword.value) {
                if (password.value === confirmPassword.value) {
                    passwordMatch.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>Passwords match</span>';
                    passwordMatch.classList.remove('invalid');
                    passwordMatch.classList.add('valid');
                    return true;
                } else {
                    passwordMatch.innerHTML = '<i class="bi bi-x-circle-fill"></i><span>Passwords do not match</span>';
                    passwordMatch.classList.remove('valid');
                    passwordMatch.classList.add('invalid');
                    return false;
                }
            }
            return false;
        }
        
        password.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
        
        // Password visibility toggle
        const togglePassword = document.getElementById('togglePassword');
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });
        
        // Form submission
        form.addEventListener('submit', function(e) {
            // Prevent form submission if passwords don't match
            if (!checkPasswordMatch()) {
                e.preventDefault();
                confirmPassword.focus();
                return;
            }
            
            // Check password strength
            if (password.value.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long');
                password.focus();
                return;
            }
            
            // Show loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });
        
        // Real-time validation
        const inputs = document.querySelectorAll('.form-control, .form-select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    this.parentElement.classList.add('validated');
                }
            });
            
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>
</html>