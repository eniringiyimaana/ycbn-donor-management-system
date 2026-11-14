<?php
/**
 * YCBN DMS - Backup Management
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('backup_manage');

// Find mysqldump executable
function findMysqldump() {
    // Check common XAMPP locations
    $paths = [
        'C:\\xampp\\mysql\\bin\\mysqldump.exe',
        'C:\\xampp_lite_8_5\\mysql\\bin\\mysqldump.exe',
        'C:\\xampp_lite\\mysql\\bin\\mysqldump.exe',
        'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
        'C:\\Program Files\\MySQL\\MySQL Server 5.7\\bin\\mysqldump.exe',
        '/usr/bin/mysqldump',
        '/usr/local/bin/mysqldump',
        '/opt/lampp/bin/mysqldump'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }
    
    // Try using 'where' command on Windows
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        exec('where mysqldump 2>nul', $output, $returnCode);
        if ($returnCode === 0 && !empty($output)) {
            return $output[0];
        }
    }
    
    // Try using 'which' command on Linux/Mac
    exec('which mysqldump 2>/dev/null', $output, $returnCode);
    if ($returnCode === 0 && !empty($output)) {
        return $output[0];
    }
    
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $filename = 'ycbn_backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = UPLOAD_BACKUPS . '/' . $filename;
        
        // Ensure backup directory exists
        if (!is_dir(UPLOAD_BACKUPS)) {
            mkdir(UPLOAD_BACKUPS, 0755, true);
        }
        
        try {
            $mysqldumpPath = findMysqldump();
            
            if (!$mysqldumpPath) {
                // Fallback: Use PHP to create backup (slower but works without mysqldump)
                $backupContent = createPhpBackup();
                if ($backupContent !== false) {
                    file_put_contents($filepath, $backupContent);
                    $fileSize = filesize($filepath);
                    Database::execute(
                        "INSERT INTO backups (filename, file_path, file_size, backup_type, status, created_by) VALUES (?, ?, ?, 'manual', 'success', ?)",
                        [$filename, $filepath, $fileSize, currentUserId()]
                    );
                    require_once __DIR__ . '/includes/audit.php';
                    logAction(currentUserId(), 'backup', 'backup', null, null, ['filename' => $filename]);
                    setFlash('success', 'Backup created successfully (PHP method)');
                    redirect(APP_URL . '/backups.php');
                } else {
                    setFlash('error', 'Backup failed: Could not find mysqldump and PHP backup method failed. Please install mysqldump or check your MySQL configuration.');
                    redirect(APP_URL . '/backups.php');
                }
            }
            
            // Build command with proper path
            $cmd = sprintf('"%s" -h%s -u%s %s > "%s" 2>&1',
                $mysqldumpPath,
                DB_HOST,
                DB_USER,
                DB_NAME,
                $filepath
            );
            
            // Add password if set
            if (DB_PASS) {
                $cmd = str_replace('-u' . DB_USER, '-u' . DB_USER . ' -p' . DB_PASS, $cmd);
            }
            
            exec($cmd, $output, $returnCode);
            
            if ($returnCode === 0 && file_exists($filepath) && filesize($filepath) > 0) {
                $fileSize = filesize($filepath);
                Database::execute(
                    "INSERT INTO backups (filename, file_path, file_size, backup_type, status, created_by) VALUES (?, ?, ?, 'manual', 'success', ?)",
                    [$filename, $filepath, $fileSize, currentUserId()]
                );
                require_once __DIR__ . '/includes/audit.php';
                logAction(currentUserId(), 'backup', 'backup', null, null, ['filename' => $filename]);
                setFlash('success', 'Backup created successfully');
            } else {
                // Try PHP fallback if mysqldump fails
                $backupContent = createPhpBackup();
                if ($backupContent !== false) {
                    file_put_contents($filepath, $backupContent);
                    $fileSize = filesize($filepath);
                    Database::execute(
                        "INSERT INTO backups (filename, file_path, file_size, backup_type, status, created_by) VALUES (?, ?, ?, 'manual', 'success', ?)",
                        [$filename, $filepath, $fileSize, currentUserId()]
                    );
                    require_once __DIR__ . '/includes/audit.php';
                    logAction(currentUserId(), 'backup', 'backup', null, null, ['filename' => $filename]);
                    setFlash('success', 'Backup created successfully (PHP fallback method)');
                } else {
                    setFlash('error', 'Backup failed. Please ensure mysqldump is available or check MySQL connection.');
                }
            }
        } catch (Exception $e) {
            setFlash('error', 'Backup failed: ' . $e->getMessage());
        }
        redirect(APP_URL . '/backups.php');
    }
    
    if ($action === 'delete' && !empty($_POST['id'])) {
        $backup = Database::selectOne("SELECT * FROM backups WHERE id = ?", [(int)$_POST['id']]);
        if ($backup && file_exists($backup['file_path'])) {
            unlink($backup['file_path']);
        }
        Database::execute("DELETE FROM backups WHERE id = ?", [(int)$_POST['id']]);
        setFlash('success', 'Backup deleted'); 
        redirect(APP_URL . '/backups.php');
    }
}

// PHP Backup Function (Fallback when mysqldump is not available)
function createPhpBackup() {
    try {
        $tables = Database::select("SHOW TABLES");
        if (empty($tables)) {
            return false;
        }
        
        $output = "-- YCBN DMS Database Backup\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $output .= "-- Host: " . DB_HOST . "\n";
        $output .= "-- Database: " . DB_NAME . "\n";
        $output .= "-- ------------------------------------------------------\n\n";
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach ($tables as $row) {
            $table = reset($row);
            
            // Get table structure
            $createTable = Database::selectOne("SHOW CREATE TABLE `$table`");
            if ($createTable) {
                $createSql = reset($createTable);
                $output .= "\n-- --------------------------------------------------------\n";
                $output .= "-- Table structure for `$table`\n";
                $output .= "-- --------------------------------------------------------\n\n";
                $output .= "DROP TABLE IF EXISTS `$table`;\n";
                $output .= $createSql . ";\n\n";
            }
            
            // Get table data
            $data = Database::select("SELECT * FROM `$table`");
            if (!empty($data)) {
                $output .= "--\n-- Dumping data for table `$table`\n--\n\n";
                
                foreach ($data as $row) {
                    $values = array_map(function($val) {
                        if ($val === null) return 'NULL';
                        return "'" . addslashes($val) . "'";
                    }, array_values($row));
                    
                    $output .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
                }
                $output .= "\n";
            }
        }
        
        $output .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
        
        return $output;
    } catch (Exception $e) {
        error_log("PHP Backup failed: " . $e->getMessage());
        return false;
    }
}

$page = (int)($_GET['page'] ?? 1);
$backups = Database::paginate(
    "SELECT b.*, u.full_name as created_by_name 
     FROM backups b 
     LEFT JOIN users u ON b.created_by = u.id 
     ORDER BY b.created_at DESC", 
    [], 
    $page
);

$pageTitle = 'Backup & Restore';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= Database::count('backups') ?></div><div class="stat-label">Total Backups</div></div></div>
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= formatFileSize((int)Database::selectOne("SELECT COALESCE(SUM(file_size),0) as total FROM backups")['total']) ?></div><div class="stat-label">Total Size</div></div></div>
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= Database::count('backups', "status='success'") ?></div><div class="stat-label">Successful</div></div></div>
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= Database::count('backups', "backup_type='manual'") ?></div><div class="stat-label">Manual</div></div></div>
</div>

<div class="card mb-4"><div class="card-body">
    <h5 class="card-title">Create Backup</h5>
    <p style="color:var(--text-muted);font-size:13px;">Create a manual backup of the entire database. This may take a few moments.</p>
    <form method="POST" class="d-inline">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create">
        <button type="submit" class="btn btn-primary"><i class="bi bi-database-fill-add me-2"></i>Create Backup Now</button>
    </form>
    <small class="d-block mt-2 text-muted">
        <i class="bi bi-info-circle"></i> 
        <?php 
        $mysqldumpPath = findMysqldump();
        if ($mysqldumpPath) {
            echo 'Using: ' . basename($mysqldumpPath);
        } else {
            echo 'Using PHP fallback method (slower but works without mysqldump)';
        }
        ?>
    </small>
</div></div>

<div class="table-container"><div class="table-responsive">
<table class="table datatable">
<thead><tr><th>Filename</th><th>Type</th><th>Size</th><th>Status</th><th>Created</th><th>By</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($backups['data'] as $b): ?>
<tr>
    <td><i class="bi bi-file-earmark-zip me-2 text-gold"></i><?= e($b['filename']) ?></td>
    <td><?= statusBadge($b['backup_type']) ?></td>
    <td><?= formatFileSize((int)$b['file_size']) ?></td>
    <td><?= statusBadge($b['status']) ?></td>
    <td><?= formatDateTime($b['created_at']) ?></td>
    <td><?= e($b['created_by_name'] ?? 'System') ?></td>
    <td>
        <div class="d-flex gap-1">
            <?php if ($b['status'] === 'success' && file_exists($b['file_path'])): ?>
            <a href="<?= UPLOADS_URL ?>/backups/<?= e($b['filename']) ?>" class="btn-icon" download title="Download"><i class="bi bi-download"></i></a>
            <?php endif; ?>
            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this backup?');">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                <button type="submit" class="btn-icon" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
            </form>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($backups, 'backups.php'); ?>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>