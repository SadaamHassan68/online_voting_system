<?php
$role = $_SESSION['user_role'] ?? 'guest';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    /* Professional Sidebar Styles */
    :root {
        --sidebar-width: 280px;
        --sidebar-gradient: linear-gradient(180deg, #4f46e5 0%, #7c3aed 100%); /* Indigo to Violet vertical */
        --sidebar-text: rgba(255, 255, 255, 0.85);
        --sidebar-active-bg: rgba(255, 255, 255, 0.15);
        --sidebar-hover-bg: rgba(255, 255, 255, 0.05);
    }

    #sidebar {
        min-width: var(--sidebar-width);
        max-width: var(--sidebar-width);
        min-height: 100vh;
        background: var(--sidebar-gradient);
        color: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        position: relative;
    }

    .sidebar-header {
        padding: 2rem 1.5rem;
        background: rgba(0, 0, 0, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .sidebar-brand-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .sidebar-brand-text {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .sidebar-menu {
        padding: 1.5rem 1rem;
        flex-grow: 1;
        overflow-y: auto;
    }

    .menu-category {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 0.75rem;
        margin-top: 1.5rem;
        padding-left: 1rem;
        font-weight: 600;
    }

    .menu-category:first-child {
        margin-top: 0;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.85rem 1rem;
        color: var(--sidebar-text);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.2s ease;
        margin-bottom: 0.25rem;
        font-weight: 500;
    }

    .nav-link i {
        width: 24px;
        text-align: center;
        margin-right: 12px;
        font-size: 1.1rem;
        opacity: 0.8;
        transition: transform 0.2s ease;
    }

    .nav-link:hover {
        background: var(--sidebar-hover-bg);
        color: white;
        transform: translateX(5px);
    }

    .nav-link:hover i {
        transform: scale(1.1);
        opacity: 1;
    }

    .nav-link.active {
        background: var(--sidebar-active-bg);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        font-weight: 600;
    }

    .nav-link.active i {
        color: #fff;
        opacity: 1;
    }

    .sidebar-footer {
        padding: 1.5rem;
        background: rgba(0, 0, 0, 0.1);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .user-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4e73df;
        font-weight: bold;
    }

    .user-details {
        flex-grow: 1;
        overflow: hidden;
    }

    .user-name {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-role-label {
        display: block;
        font-size: 0.7rem;
        opacity: 0.7;
    }

    .logout-btn {
        color: rgba(255, 100, 100, 0.9);
        transition: color 0.2s;
    }

    .logout-btn:hover {
        color: #ff6b6b;
    }

    /* Scrollbar */
    .sidebar-menu::-webkit-scrollbar {
        width: 5px;
    }
    .sidebar-menu::-webkit-scrollbar-track {
        background: transparent;
    }
    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }
    .sidebar-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    @media (max-width: 768px) {
        #sidebar {
            display: none; /* Mobile handling usually via toggler, assuming layout wrapper handles active class */
        }
        #sidebar.active {
            display: flex;
            min-width: 100%;
            max-width: 100%;
        }
    }
</style>

<nav id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand-icon">
            <i class="fas fa-vote-yea"></i>
        </div>
        <div class="sidebar-brand-text">
            <span>VoteSecure</span>
            <small style="display: block; font-size: 0.65rem; opacity: 0.7; font-weight: normal;">Admin Panel</small>
        </div>
    </div>

    <div class="sidebar-menu">
        <?php if ($role === 'admin'): ?>
            <div class="menu-category">Core</div>
            <a href="/voting/views/admin/dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            
            <div class="menu-category">Management</div>
            <a href="/voting/views/admin/manage_elections.php" class="nav-link <?php echo $current_page == 'manage_elections.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i> <span>Elections</span>
            </a>
            <a href="/voting/views/admin/manage_candidates.php" class="nav-link <?php echo $current_page == 'manage_candidates.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> <span>Candidates</span>
            </a>
            <a href="/voting/views/admin/departments.php" class="nav-link <?php echo $current_page == 'departments.php' ? 'active' : ''; ?>">
                <i class="fas fa-building"></i> <span>Departments</span>
            </a>
            <a href="/voting/views/admin/manage_students.php" class="nav-link <?php echo $current_page == 'manage_students.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate"></i> <span>Students</span>
            </a>
            <a href="#" class="nav-link text-muted" style="opacity: 0.6; cursor: not-allowed;" title="Coming Soon">
                <i class="fas fa-users-cog"></i> <span>Users</span>
            </a>

            <div class="menu-category">Analytics</div>
            <a href="/voting/views/admin/reports.php" class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> <span>Results & Reports</span>
            </a>
            <a href="/voting/views/admin/audit_logs.php" class="nav-link <?php echo $current_page == 'audit_logs.php' ? 'active' : ''; ?>">
                <i class="fas fa-history"></i> <span>Audit Logs</span>
            </a>

        <?php elseif ($role === 'student'): ?>
            <div class="menu-category">Menu</div>
            <a href="/voting/views/student/home.php" class="nav-link <?php echo $current_page == 'home.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> <span>Home</span>
            </a>
            <a href="/voting/views/student/dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-vote-yea"></i> <span>Vote</span>
            </a>
            <a href="/voting/views/student/results.php" class="nav-link <?php echo $current_page == 'results.php' ? 'active' : ''; ?>">
                <i class="fas fa-poll"></i> <span>Results</span>
            </a>
            <a href="/voting/views/student/how_it_works.php" class="nav-link <?php echo $current_page == 'how_it_works.php' ? 'active' : ''; ?>">
                <i class="fas fa-info-circle"></i> <span>Guide</span>
            </a>

        <?php else: ?>
            <div class="menu-category">Account</div>
            <a href="/voting/public/login.php" class="nav-link">
                <i class="fas fa-sign-in-alt"></i> <span>Login</span>
            </a>
        <?php endif; ?>
    </div>

    <?php if ($role !== 'guest'): ?>
        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">
                    <?php 
                        $nameParts = explode(' ', $_SESSION['user_name'] ?? 'User');
                        echo strtoupper(substr($nameParts[0], 0, 1));
                    ?>
                </div>
                <div class="user-details">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span>
                    <span class="user-role-label"><?php echo ucfirst($role); ?></span>
                </div>
                <a href="/voting/public/logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    <?php endif; ?>
</nav>
