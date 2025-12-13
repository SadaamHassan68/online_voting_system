<?php
require_once __DIR__ . '/../../config/app_config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/middleware/AdminMiddleware.php';
require_once __DIR__ . '/../../app/controllers/DashboardController.php';

require_admin();

$dashboard = new DashboardController($pdo);
$stats = $dashboard->getAdminStats();

require_once __DIR__ . '/../layout/header.php';
?>

<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<style>
    :root {
        --dash-primary: #6366f1;
        --dash-success: #10b981;
        --dash-info: #3b82f6;
        --dash-warning: #f59e0b;
    }

    .welcome-banner {
        background: var(--primary-gradient);
        border-radius: 1rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zl-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z" fill="%23ffffff" fill-opacity="0.1" fill-rule="evenodd"/></svg>');
        opacity: 0.6;
    }

    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        height: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-main);
        margin-top: 0.25rem;
    }

    .stat-trend {
        font-size: 0.8rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .trend-up { color: var(--success-color); }
    .trend-neutral { color: var(--text-muted); }

    /* Specific Card Accents */
    .border-l-primary { border-left: 4px solid var(--dash-primary); }
    .border-l-success { border-left: 4px solid var(--dash-success); }
    .border-l-info { border-left: 4px solid var(--dash-info); }
    .border-l-warning { border-left: 4px solid var(--dash-warning); }

    .icon-bg-primary { background: rgba(99, 102, 241, 0.1); color: var(--dash-primary); }
    .icon-bg-success { background: rgba(16, 185, 129, 0.1); color: var(--dash-success); }
    .icon-bg-info { background: rgba(59, 130, 246, 0.1); color: var(--dash-info); }
    .icon-bg-warning { background: rgba(245, 158, 11, 0.1); color: var(--dash-warning); }

    .content-card {
        background: white;
        border-radius: 1rem;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .content-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chart-container {
        position: relative;
        height: 350px;
        width: 100%;
        padding: 1rem;
    }

    .table-modern thead th {
        border-top: none;
        border-bottom: 2px solid #f3f4f6;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
        font-weight: 600;
        padding: 1rem;
    }

    .table-modern td {
        vertical-align: middle;
        padding: 1rem;
        border-bottom: 1px solid #f3f4f6;
        color: var(--text-main);
        font-weight: 500;
    }

    .badge-modern {
        padding: 0.35em 0.8em;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>

<div id="content">
    <!-- Navbar Toggle (Visible on Mobile) -->
    <nav class="navbar navbar-light mb-4 d-md-none">
        <button type="button" id="sidebarCollapse" class="btn btn-primary">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Welcome Section -->
    <div class="welcome-banner">
        <div class="position-relative z-1">
            <h2 class="fw-bold mb-1">Hello, Admin! 👋</h2>
            <p class="mb-0 opacity-75">Here's what's happening in your voting system today.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-5">
        <!-- Active Elections -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-l-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Active Elections</div>
                        <div class="stat-value"><?php echo number_format($stats['active_elections']); ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>Live Now</span>
                        </div>
                    </div>
                    <div class="stat-icon icon-bg-primary">
                        <i class="fas fa-vote-yea"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-l-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Voters</div>
                        <div class="stat-value"><?php echo number_format($stats['students']); ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-user-plus"></i>
                            <span>Registered</span>
                        </div>
                    </div>
                    <div class="stat-icon icon-bg-success">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Participation -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-l-info">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Participation</div>
                        <div class="stat-value"><?php echo $stats['participation_rate']; ?>%</div>
                        <div class="progress mt-2" style="height: 6px; width: 100px;">
                            <div class="progress-bar bg-info" style="width: <?php echo $stats['participation_rate']; ?>%"></div>
                        </div>
                    </div>
                    <div class="stat-icon icon-bg-info">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending (Example Metric) -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card border-l-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Pending Verifications</div>
                        <div class="stat-value"><?php echo number_format($stats['pending_verifications'] ?? 0); ?></div>
                        <div class="stat-trend trend-neutral">
                            <i class="fas fa-clock"></i>
                            <span>Action Required</span>
                        </div>
                    </div>
                    <div class="stat-icon icon-bg-warning">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables Section -->
    <div class="row g-4">
        <!-- Chart -->
        <div class="col-lg-8">
            <div class="content-card h-100">
                <div class="content-header">
                    <h5 class="mb-0 fw-bold">Voter Turnout Analytics</h5>
                    <button class="btn btn-sm btn-light text-muted"><i class="fas fa-download me-1"></i> Export</button>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="turnoutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4">
            <div class="content-card h-100">
                <div class="content-header">
                    <h5 class="mb-0 fw-bold">Recent Elections</h5>
                    <a href="#" class="btn btn-sm btn-link text-decoration-none p-0">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($stats['recent_elections'])): ?>
                                    <?php foreach($stats['recent_elections'] as $ele): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-semibold text-dark"><?php echo htmlspecialchars($ele['title']); ?></span>
                                                <small class="text-muted extra-small">ID: #<?php echo $ele['id']; ?></small>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($ele['status'] == 'active'): ?>
                                                <span class="badge-modern bg-success bg-opacity-10 text-success">
                                                    <i class="fas fa-circle extra-small me-1"></i>Active
                                                </span>
                                            <?php elseif ($ele['status'] == 'closed'): ?>
                                                <span class="badge-modern bg-secondary bg-opacity-10 text-secondary">Closed</span>
                                            <?php else: ?>
                                                <span class="badge-modern bg-warning bg-opacity-10 text-warning">Scheduled</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">No recent elections found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById("turnoutChart").getContext('2d');
        
        // Gradient for Chart
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)'); // Indigo
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "Voter Turnout",
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: "#6366f1",
                    pointBackgroundColor: "#fff",
                    pointBorderColor: "#6366f1",
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.4,
                    data: [0, 50, 100, 150, 200, 250, 300, 280, 320, 350, 380, 400] // Mock data
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 13 },
                        bodyFont: { size: 14 },
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        grid: {
                            borderDash: [5, 5],
                            color: '#e2e8f0'
                        },
                        beginAtZero: true
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Sidebar Toggler
        // Assuming the sidebar.php script or main layout script handles this. 
        // If not, we can add simple toggle logic here if needed.
        const sidebarCollapse = document.getElementById('sidebarCollapse');
        if(sidebarCollapse) {
            sidebarCollapse.addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('active');
            });
        }
    });
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>