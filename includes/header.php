<?php
/**
 * YCBN DMS - Common Header
 * All authenticated pages include this
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/rbac.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/audit.php';

// Check authentication
requireAuth();

// Get current user data
$currentUserData = currentUser();
$navItems = getFilteredNavigation();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(generateCsrfToken()) ?>">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?><?= e(APP_SHORT_NAME) ?></title>
    <link rel="icon" type="image/x-icon" href="<?= ASSETS_URL ?>/images/favicon.ico">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <!-- Flatpickr -->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
    <!-- Summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= ASSETS_URL ?>/css/custom.css?v=<?= e(APP_VERSION) ?>" rel="stylesheet">

    <!-- Theme CSS -->
<style>
    <?= getThemeCss() ?>
</style>

<!-- Theme JavaScript for system preference -->
<script>
    // Check for system preference
    (function() {
        const theme = localStorage.getItem('app_theme');
        if (theme) {
            document.documentElement.setAttribute('data-theme', theme);
        }
        
        // Listen for system theme changes
        const darkModeMedia = window.matchMedia('(prefers-color-scheme: dark)');
        darkModeMedia.addEventListener('change', function(e) {
            const currentTheme = localStorage.getItem('app_theme');
            if (currentTheme === 'system') {
                document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
            }
        });
    })();
</script>


</head>
<body class="film-grain">
    <!-- Flash Messages -->
    <?php if ($flash): ?>
    <div class="toast-container">
        <div class="toast show" role="alert">
            <div class="toast-icon">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle-fill text-success' : ($flash['type'] === 'error' ? 'x-circle-fill text-danger' : 'info-circle-fill text-info') ?>"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title"><?= $flash['type'] === 'success' ? 'Success' : ($flash['type'] === 'error' ? 'Error' : 'Info') ?></div>
                <div class="toast-message"><?= e($flash['message']) ?></div>
            </div>
            <button type="button" class="toast-close" data-bs-dismiss="toast"><i class="bi bi-x"></i></button>
        </div>
    </div>
    <?php endif; ?>
