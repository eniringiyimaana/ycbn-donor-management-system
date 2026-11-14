<?php
/**
 * YCBN DMS - Sidebar Navigation
 */
if (!defined('YCBN_DMS')) define('YCBN_DMS', true);
?>
<!-- Sidebar -->
<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <img src="<?= ASSETS_URL ?>/images/logo-gold.png" alt="YCBN" class="sidebar-logo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="sidebar-logo-fallback" style="display:none">YCBN</div>
            <span class="sidebar-brand-text"><?= e(APP_SHORT_NAME) ?></span>
        </a>
        <button class="sidebar-close d-lg-none" id="sidebarClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    
    <div class="sidebar-nav">
        <ul class="nav flex-column">
            <?php foreach ($navItems as $item): ?>
                <?php 
                $isActive = false;
                $itemPage = basename($item['url'], '.php');
                if ($itemPage === $currentPage) $isActive = true;
                if (!empty($item['submenu'])) {
                    foreach ($item['submenu'] as $sub) {
                        if (basename($sub['url'], '.php') === $currentPage) $isActive = true;
                    }
                }
                $hasSubmenu = !empty($item['submenu']);
                $submenuId = 'submenu-' . preg_replace('/[^a-z]/', '', strtolower($item['label']));
                ?>
                <li class="nav-item <?= $hasSubmenu ? 'has-submenu' : '' ?> <?= $isActive ? 'active' : '' ?>">
                    <a class="nav-link <?= $hasSubmenu ? 'submenu-toggle' : '' ?>" 
                       href="<?= $hasSubmenu ? '#' . $submenuId : e($item['url']) ?>"
                       <?= $hasSubmenu ? 'data-bs-toggle="collapse"' : '' ?>>
                        <i class="bi <?= e($item['icon']) ?> nav-icon"></i>
                        <span class="nav-label"><?= e($item['label']) ?></span>
                        <?php if ($hasSubmenu): ?>
                            <i class="bi bi-chevron-down submenu-chevron ms-auto"></i>
                        <?php endif; ?>
                    </a>
                    <?php if ($hasSubmenu): ?>
                        <div class="collapse <?= $isActive ? 'show' : '' ?>" id="<?= $submenuId ?>">
                            <ul class="nav submenu-nav">
                                <?php foreach ($item['submenu'] as $sub): ?>
                                    <?php $subActive = basename($sub['url'], '.php') === $currentPage; ?>
                                    <li class="nav-item <?= $subActive ? 'active' : '' ?>">
                                        <a class="nav-link" href="<?= e($sub['url']) ?>">
                                            <span class="nav-label"><?= e($sub['label']) ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar" style="background-color: <?= e(getAvatarColor($currentUserData['full_name'] ?? '')) ?>">
                <?= e(getInitials($currentUserData['full_name'] ?? 'U')) ?>
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= e($currentUserData['full_name'] ?? 'User') ?></div>
                <div class="sidebar-user-role"><?= e($currentUserData['role_name'] ?? '') ?></div>
            </div>
        </div>
        <a href="logout.php" class="sidebar-logout">
            <i class="bi bi-box-arrow-left"></i>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</nav>
