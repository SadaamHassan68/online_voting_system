<?php
require_once __DIR__ . '/../config/app_config.php';
require_once __DIR__ . '/../app/helpers/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Voting System</title>
    <!-- Fonts & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/voting/public/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-body">

    <div class="login-card animated fadeIn">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold text-primary"><i class="fas fa-vote-yea"></i> Vote</h2>
            <p class="text-muted">Secure Online Voting System</p>
        </div>
        
        <form action="/voting/public/index.php?action=login" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="mb-3">
                <label for="student_id" class="form-label">Student ID / Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" class="form-control" id="student_id" name="student_id" required autofocus placeholder="Enter your ID">
                </div>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
                </div>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg shadow-sm">Login <i class="fas fa-sign-in-alt ml-2"></i></button>
            </div>
            
            <div class="text-center mt-3">
                <p>Don't have an account? <a href="register.php" class="fw-bold">Register here</a></p>
            </div>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">&copy; <?php echo date('Y'); ?> Voting System</small>
        </div>
    </div>
    
</body>
</html>
