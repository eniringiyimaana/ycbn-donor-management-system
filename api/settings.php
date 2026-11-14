<?php
/**
 * YCBN DMS - Settings API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/audit.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    jsonResponse(['error' => 'Unauthorized'], 401);
}

$action = sanitize($_GET['action'] ?? '');

switch ($action) {
    case 'theme':
        requireCsrfToken();
        $theme = sanitize($_POST['theme'] ?? 'dark');
        
        if (!in_array($theme, ['dark', 'light', 'system'])) {
            jsonResponse(['error' => 'Invalid theme'], 400);
        }
        
        updateSetting('app_theme', $theme);
        logAction(currentUserId(), 'settings_change', 'settings', null, null, ['theme' => $theme]);
        
        jsonResponse(['success' => true, 'message' => 'Theme updated', 'theme' => $theme]);
        break;
        
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}