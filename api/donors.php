<?php
/**
 * YCBN DMS - Donors API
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
    case 'list':
        requirePermission('donors_view');
        $search = sanitize($_GET['search'] ?? '');
        $params = [];
        $where = "is_active = 1";
        if ($search) { $where .= " AND (first_name LIKE ? OR last_name LIKE ? OR organization_name LIKE ? OR email LIKE ?)"; $p = "%$search%"; $params = [$p,$p,$p,$p]; }
        $donors = Database::select("SELECT id, first_name, last_name, organization_name, email, donor_type FROM donors WHERE {$where} ORDER BY first_name, organization_name LIMIT 50", $params);
        jsonResponse(['success' => true, 'donors' => $donors]);
        break;
        
    case 'get':
        requirePermission('donors_view');
        $id = (int)($_GET['id'] ?? 0);
        $donor = Database::selectOne("SELECT * FROM donors WHERE id = ?", [$id]);
        jsonResponse(['success' => true, 'donor' => $donor]);
        break;
        
    case 'delete':
        requirePermission('donors_delete');
        requireCsrfToken();
        $id = (int)($_POST['id'] ?? 0);
        Database::execute("UPDATE donors SET is_active = 0 WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'donors', $id, 'donor', []);
        jsonResponse(['success' => true, 'message' => 'Donor deleted']);
        break;
        
    case 'search':
        requirePermission('donors_view');
        $q = sanitize($_GET['q'] ?? '');
        if (strlen($q) < 2) { jsonResponse(['success' => true, 'results' => []]); }
        $p = "%$q%";
        $results = Database::select("SELECT id, first_name, last_name, organization_name, email, donor_type FROM donors WHERE is_active = 1 AND (first_name LIKE ? OR last_name LIKE ? OR organization_name LIKE ? OR email LIKE ?) LIMIT 10", [$p,$p,$p,$p]);
        $formatted = array_map(fn($d) => ['id' => $d['id'], 'text' => ($d['donor_type']==='individual'?$d['first_name'].' '.$d['last_name']:$d['organization_name']).' ('.$d['email'].')'], $results);
        jsonResponse(['success' => true, 'results' => $formatted]);
        break;
        
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
