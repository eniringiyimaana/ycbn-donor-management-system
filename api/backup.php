<?php
/**
 * YCBN DMS - Backup API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';

header('Content-Type: application/json');
if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorized'], 401); }
requirePermission('backup_manage');

$action = sanitize($_REQUEST['action'] ?? '');

switch ($action) {
    case 'create':
        requireCsrfToken();
        $filename = 'ycbn_backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = UPLOAD_BACKUPS . '/' . $filename;
        $cmd = sprintf('mysqldump -h%s -u%s %s > %s 2>&1', escapeshellarg(DB_HOST), escapeshellarg(DB_USER), escapeshellarg(DB_NAME), escapeshellarg($filepath));
        if (DB_PASS) $cmd = str_replace('-u' . escapeshellarg(DB_USER), '-u' . escapeshellarg(DB_USER) . ' -p' . escapeshellarg(DB_PASS), $cmd);
        exec($cmd, $output, $returnCode);
        if ($returnCode === 0 && file_exists($filepath)) {
            Database::execute("INSERT INTO backups (filename, file_path, file_size, backup_type, status, created_by) VALUES (?, ?, ?, 'manual', 'success', ?)", [$filename, $filepath, filesize($filepath), currentUserId()]);
            jsonResponse(['success' => true, 'message' => 'Backup created']);
        } else {
            jsonResponse(['error' => 'Backup failed. Ensure mysqldump is installed.']);
        }
        break;
        
    case 'delete':
        requireCsrfToken();
        $id = (int)($_POST['id'] ?? 0);
        $backup = Database::selectOne("SELECT * FROM backups WHERE id = ?", [$id]);
        if ($backup && file_exists($backup['file_path'])) unlink($backup['file_path']);
        Database::execute("DELETE FROM backups WHERE id = ?", [$id]);
        jsonResponse(['success' => true, 'message' => 'Backup deleted']);
        break;
        
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
