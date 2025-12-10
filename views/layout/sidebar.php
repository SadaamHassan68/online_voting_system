<?php
$role = $_SESSION['user_role'] ?? 'guest';
?>

<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h3>Voting System</h3>
    </div>

    <ul class="list-unstyled components">
        <?php if ($role === 'admin'): ?>

            <li><a href="/voting/views/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="/voting/views/admin/manage_elections.php"><i class="fas fa-calendar-check"></i> Elections</a></li>


            <li><a href="/voting/views/admin/manage_candidates.php"><i class="fas fa-user-tie"></i> Candidates</a></li>
            <li><a href="/voting/views/admin/reports.php"><i class="fas fa-chart-pie"></i> Results</a></li>
            
            <!-- Placeholders for requested Thesis segments -->
            <li><a href="/voting/views/admin/departments.php"><i class="fas fa-building"></i> Departments</a></li>

            <li><a href="/voting/views/admin/manage_students.php"><i class="fas fa-user-graduate"></i> Students</a></li>
            <li><a href="#" class="text-muted"><i class="fas fa-users-cog"></i> Users</a></li>
            
            <li><a href="/voting/views/admin/audit_logs.php"><i class="fas fa-history"></i> Audit Logs</a></li>
        <?php elseif ($role === 'student'): ?>
            <li><a href="/voting/views/student/dashboard.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="/voting/views/student/dashboard.php"><i class="fas fa-vote-yea"></i> Vote</a></li>
            <li><a href="/voting/views/student/results.php"><i class="fas fa-poll"></i> Results</a></li>
            <li><a href="/voting/views/student/how_it_works.php"><i class="fas fa-info-circle"></i> How It Works</a></li>
        <?php else: ?>
            <li><a href="/voting/public/login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
        <?php endif; ?>
        
        <?php if ($role !== 'guest'): ?>
            <li><a href="/voting/public/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        <?php endif; ?>
    </ul>
</nav>
