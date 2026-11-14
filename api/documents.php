<?php
/**
 * YCBN DMS - Documents API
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
    case 'delete':
        requirePermission('documents_delete');
        requireCsrfToken();
        $id = (int)($_POST['id'] ?? 0);
        $doc = Database::selectOne("SELECT * FROM documents WHERE id = ?", [$id]);
        if ($doc) {
            $fullPath = UPLOADS_PATH . '/' . $doc['file_path'];
            if (file_exists($fullPath)) unlink($fullPath);
            Database::execute("DELETE FROM documents WHERE id = ?", [$id]);
            logAction(currentUserId(), 'delete', 'documents', $id, 'document', ['title' => $doc['title']]);
            jsonResponse(['success' => true, 'message' => 'Document deleted']);
        } else {
            jsonResponse(['error' => 'Document not found'], 404);
        }
        break;
        
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
