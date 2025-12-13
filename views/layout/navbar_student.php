<nav class="navbar navbar-expand-lg fixed-top transition-all" id="mainNav">
    <div class="container-fluid px-4">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-3" href="home.php">
            <div class="brand-icon-wrapper">
                <i class="fas fa-vote-yea"></i>
            </div>
            <div class="d-flex flex-column">
                <span class="brand-text"><?php echo defined('APP_NAME') ? APP_NAME : 'VoteSecure'; ?></span>
                <span class="brand-subtitle d-none d-sm-block">Premium Voting Platform</span>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" 
                aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
            <div class="hamburger-icon">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navContent">
            <!-- Main Links -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 p-2 p-lg-0">
                <?php 
                $current_page = basename($_SERVER['PHP_SELF']);
                $menu_items = [
                    'home.php' => ['icon' => 'fa-home', 'label' => 'Home'],
           
                    'elections.php' => ['icon' => 'fa-box-open', 'label' => 'Elections'],
                    'candidates.php' => ['icon' => 'fa-users', 'label' => 'Candidates'],
                    'results.php' => ['icon' => 'fa-poll', 'label' => 'Results'],
                    'how_it_works.php' => ['icon' => 'fa-book-reader', 'label' => 'Guide'],
                ];
                
                foreach($menu_items as $file => $item): 
                    $active = ($current_page == $file) ? 'active' : '';
                ?>
                <li class="nav-item mx-1">
                    <a class="nav-link nav-pill <?php echo $active; ?>" href="<?php echo $file; ?>">
                        <i class="fas <?php echo $item['icon']; ?>"></i>
                        <span><?php echo $item['label']; ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <!-- Right Side: Notifications & Profile -->
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0 pb-3 pb-lg-0 border-top border-lg-0 pt-3 pt-lg-0 user-actions">
                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-icon btn-glass position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-2 border-white">
                            3
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg notification-menu border-0 animated-dropdown p-0">
                        <div class="dropdown-header d-flex justify-content-between align-items-center p-3 border-bottom bg-light bg-opacity-50">
                            <h6 class="m-0 fw-bold text-dark">Notifications</h6>
                            <a href="#" class="text-decoration-none small">Mark all read</a>
                        </div>
                        <div class="notification-list" style="max-height: 300px; overflow-y: auto;">
                            <a href="#" class="dropdown-item p-3 border-bottom d-flex align-items-start gap-3">
                                <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-vote-yea"></i>
                                </div>
                                <div>
                                    <p class="mb-1 text-dark small fw-semibold">New Election Live</p>
                                    <p class="mb-0 text-muted extra-small">The Student Council Election is now open.</p>
                                    <small class="text-primary extra-small">2 mins ago</small>
                                </div>
                            </a>
                            <a href="#" class="dropdown-item p-3 border-bottom d-flex align-items-start gap-3">
                                <div class="icon-circle bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <p class="mb-1 text-dark small fw-semibold">Vote Confirmed</p>
                                    <p class="mb-0 text-muted extra-small">Your vote for ID #2024 has been recorded.</p>
                                    <small class="text-muted extra-small">1 hour ago</small>
                                </div>
                            </a>
                        </div>
                        <div class="p-2 text-center bg-light bg-opacity-50 border-top">
                            <a href="#" class="small text-decoration-none fw-semibold">View All Notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="dropdown">
                    <button class="btn btn-profile d-flex align-items-center gap-2 border-0 bg-transparent p-1 ps-lg-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-none d-lg-flex flex-column text-end me-1">
                            <span class="text-white fw-bold small lh-1"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span>
                            <span class="text-white-50 extra-small">Student</span>
                        </div>
                        <div class="avatar-wrapper">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name'] ?? 'U'); ?>&background=random&color=fff&size=40" 
                                 alt="User" class="rounded-circle border border-2 border-white shadow-sm">
                            <div class="status-indicator"></div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg profile-menu border-0 animated-dropdown mt-2 p-2">
                         <li class="d-lg-none px-3 py-2 border-bottom mb-2">
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></div>
                            <small class="text-muted">Student Account</small>
                        </li>
                        <li><a class="dropdown-item rounded-2" href="profile.php"><i class="fas fa-user-circle me-2 text-primary"></i> My Profile</a></li>
                        <li><a class="dropdown-item rounded-2" href="settings.php"><i class="fas fa-cog me-2 text-info"></i> Settings</a></li>
                        <li><hr class="dropdown-divider my-2"></li>
                        <li><a class="dropdown-item rounded-2 text-danger" href="../../public/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    /* 
     * PROFESSIONAL NAVBAR STYLES
     */
    :root {
        --nav-height: 70px;
        --nav-bg: rgba(255, 255, 255, 0.1);
        --glass-border: 1px solid rgba(255, 255, 255, 0.1);
        --glass-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        /* Use global primary gradient if available, else fallback to new theme */
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        --active-gradient: linear-gradient(to right, rgba(255,255,255,0.2), rgba(255,255,255,0.05));
    }

    /* Main Container */
    #mainNav {
        background: var(--primary-gradient);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: var(--glass-border);
        box-shadow: var(--glass-shadow);
        height: var(--nav-height);
        transition: height 0.3s ease;
    }

    @media (max-width: 991px) {
        #mainNav {
            height: auto;
        }
    }

    /* Brand */
    .brand-icon-wrapper {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .navbar-brand:hover .brand-icon-wrapper {
        transform: rotate(15deg) scale(1.1);
    }

    .brand-text {
        font-size: 1.25rem;
        font-weight: 800;
        color: white;
        letter-spacing: -0.5px;
        line-height: 1;
    }

    .brand-subtitle {
        font-size: 0.65rem;
        color: rgba(255,255,255,0.7);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
        margin-top: 2px;
    }

    /* Nav Pills */
    .nav-pill {
        color: rgba(255, 255, 255, 0.75) !important;
        font-weight: 500;
        font-size: 0.9rem;
        padding: 0.6rem 1rem !important;
        border-radius: 50px;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 2px;
    }

    .nav-pill i {
        font-size: 1rem;
        transition: transform 0.2s ease;
    }

    .nav-pill:hover {
        color: white !important;
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-1px);
    }

    .nav-pill:hover i {
        transform: scale(1.1);
    }

    .nav-pill.active {
        background: white;
        color: #4f46e5 !important; /* Indigo-600 */
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateY(-1px);
        font-weight: 700;
    }

    /* Action Buttons */
    .btn-glass {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        color: white;
        border: 1px solid rgba(255,255,255,0.1);
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-glass:hover, .btn-glass:active, .btn-glass.show {
        background: white;
        color: #764ba2;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* Profile Avatar */
    .avatar-wrapper {
        position: relative;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .avatar-wrapper:hover {
        transform: scale(1.05);
    }

    .status-indicator {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        background: #2ecc71;
        border: 2px solid #764ba2; /* Matches navbar bg */
        border-radius: 50%;
    }

    /* Dropdowns */
    .animated-dropdown {
        animation: dropDownShow 0.2s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        transform-origin: top right;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
    }

    @keyframes dropDownShow {
        0% { opacity: 0; transform: scale(0.9) translateY(-10px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    .dropdown-item {
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.2s;
        margin: 2px 0;
    }

    .dropdown-item:hover {
        background: #f0f2f5;
        transform: translateX(5px);
    }

    .dropdown-item i {
        opacity: 0.7;
    }

    .extra-small {
        font-size: 0.75rem;
    }
    
    .icon-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Mobile Stuff */
    .hamburger-icon span {
        display: block;
        width: 25px;
        height: 3px;
        margin: 5px auto;
        background-color: white;
        transition: all 0.3s ease-in-out;
        border-radius: 2px;
    }

    .navbar-toggler[aria-expanded="true"] .hamburger-icon span:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
    }
    .navbar-toggler[aria-expanded="true"] .hamburger-icon span:nth-child(2) {
        opacity: 0;
    }
    .navbar-toggler[aria-expanded="true"] .hamburger-icon span:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
    }

    @media (max-width: 991px) {
        .navbar-collapse {
            background: rgba(255,255,255,0.1);
            margin-top: 15px;
            border-radius: 12px;
            padding: 10px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-actions {
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-pill.active {
            background: rgba(255,255,255,0.2);
            color: white !important;
            box-shadow: none;
        }
    }
</style>
