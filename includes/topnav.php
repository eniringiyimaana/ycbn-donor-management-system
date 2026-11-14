<?php
/**
 * YCBN DMS - Top Navigation Bar
 */
if (!defined('YCBN_DMS')) define('YCBN_DMS', true);

// Get org name from settings
$orgName = getSetting('org_name', 'Youth Capacity Building Network');
?>
<!-- Top Navigation -->
<header class="topnav">
    <div class="topnav-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="dashboard.php"><i class="bi bi-house-door"></i></a></li>
                <?php if (isset($pageTitle)): ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($pageTitle) ?></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
    
    <div class="topnav-center">
        <span class="org-name"><?= e($orgName) ?></span>
    </div>
    
    <div class="topnav-right">
        <!-- Global Search -->
        <div class="search-box">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="search-input" id="globalSearch" placeholder="Search donors, campaigns..." autocomplete="off">
            <div class="search-results" id="searchResults"></div>
        </div>
        
        <!-- Notifications -->
        <div class="dropdown">
            <button class="btn-icon notification-btn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell"></i>
                <span class="notification-dot"></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                <div class="notification-header">
                    <span>Notifications</span>
                    <a href="#" class="mark-all-read">Mark all read</a>
                </div>
                <div class="notification-list">
                    <div class="notification-item">
                        <div class="notification-icon bg-gold"><i class="bi bi-heart"></i></div>
                        <div class="notification-content">
                            <div class="notification-text">New donation received from John Smith</div>
                            <div class="notification-time">5 min ago</div>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon bg-blue"><i class="bi bi-megaphone"></i></div>
                        <div class="notification-content">
                            <div class="notification-text">Youth Scholarship Fund reached 64% of goal</div>
                            <div class="notification-time">1 hour ago</div>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon bg-red"><i class="bi bi-exclamation-triangle"></i></div>
                        <div class="notification-content">
                            <div class="notification-text">Grant report due in 3 days - UNICEF Ghana</div>
                            <div class="notification-time">2 hours ago</div>
                        </div>
                    </div>
                </div>
                <div class="notification-footer">
                    <a href="#">View all notifications</a>
                </div>
            </div>
        </div>

        
        
        <!-- User Dropdown -->
        <div class="dropdown">
            <button class="user-dropdown-btn" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar-sm" style="background-color: <?= e(getAvatarColor($currentUserData['full_name'] ?? '')) ?>">
                    <?= e(getInitials($currentUserData['full_name'] ?? 'U')) ?>
                </div>
                <span class="user-name d-none d-md-inline"><?= e(explode(' ', $currentUserData['full_name'] ?? 'User')[0]) ?></span>
                <i class="bi bi-chevron-down ms-1 small"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                <li class="dropdown-header">
                    <div class="dropdown-user-name"><?= e($currentUserData['full_name'] ?? 'User') ?></div>
                    <div class="dropdown-user-role"><?= e($currentUserData['role_name'] ?? '') ?></div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i> My Profile</a></li>
                <li><a class="dropdown-item" href="change-password.php"><i class="bi bi-shield-lock me-2"></i> Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</header>
