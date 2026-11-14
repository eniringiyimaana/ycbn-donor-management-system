<?php
/**
 * YCBN DMS - Donations API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/audit.php';

header('Content-Type: application/json');
if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorized'], 401); }

$action = sanitize($_REQUEST['action'] ?? '');

switch ($action) {
    case 'verify':
        requirePermission('donations_verify');
        requireCsrfToken();
        $id = (int)($_POST['id'] ?? 0);
        Database::execute("UPDATE donations SET status = 'verified', verified_by = ?, verified_at = NOW() WHERE id = ? AND status = 'pending'", [currentUserId(), $id]);
        logAction(currentUserId(), 'verify', 'donations', $id, 'donation', []);
        jsonResponse(['success' => true, 'message' => 'Donation verified']);
        break;
        
    case 'reject':
        requirePermission('donations_verify');
        requireCsrfToken();
        $id = (int)($_POST['id'] ?? 0);
        Database::execute("UPDATE donations SET status = 'rejected', verified_by = ?, verified_at = NOW() WHERE id = ? AND status = 'pending'", [currentUserId(), $id]);
        logAction(currentUserId(), 'reject', 'donations', $id, 'donation', []);
        jsonResponse(['success' => true, 'message' => 'Donation rejected']);
        break;
        
    case 'get':
        requirePermission('donations_view');
        $id = (int)($_GET['id'] ?? 0);
        $donation = Database::selectOne("SELECT d.*, dr.first_name, dr.last_name, dr.organization_name, dr.email as donor_email FROM donations d JOIN donors dr ON d.donor_id = dr.id WHERE d.id = ?", [$id]);
        jsonResponse(['success' => true, 'donation' => $donation]);
        break;
        
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
