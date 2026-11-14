<?php
/**
 * YCBN DMS - Communications API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';

header('Content-Type: application/json');
if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorized'], 401); }

$action = sanitize($_REQUEST['action'] ?? '');

switch ($action) {
    case 'get':
        requirePermission('communications_view');
        $id = (int)($_GET['id'] ?? 0);
        $comm = Database::selectOne("SELECT * FROM communications WHERE id = ?", [$id]);
        jsonResponse(['success' => true, 'comm' => $comm]);
        break;
        
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
