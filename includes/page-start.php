<?php
/**
 * YCBN DMS - Page Start Wrapper
 * Includes sidebar, topnav, and main content area
 */
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/sidebar.php'; ?>
    
    <div class="main-content">
        <?php require_once __DIR__ . '/topnav.php'; ?>
        
        <!-- Sidebar Backdrop (mobile) -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        
        <!-- Page Content -->
        <main class="page-content">
            <div class="container-fluid">
                <?php if (isset($pageTitle) && $pageTitle !== 'Dashboard'): ?>
                <div class="page-header">
                    <h1 class="page-title"><?= e($pageTitle) ?></h1>
                    <?php if (isset($pageActions)): ?>
                    <div class="page-actions">
                        <?= $pageActions ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
