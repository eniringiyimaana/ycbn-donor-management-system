<?php
/**
 * YCBN DMS - Database Cleanup Script
 * WARNING: This script will delete ALL dummy/test data from the database.
 * Only system-critical data (users, roles, permissions, settings) will be preserved.
 * 
 * USAGE: Run this script from the browser or command line.
 * After running, delete this file for security.
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || currentUserRoleId() !== 1) {
    die('<div style="color:red;padding:20px;font-family:Arial;text-align:center;">
        <h2>Access Denied</h2>
        <p>You must be logged in as a System Administrator to run this script.</p>
        <p><a href="login.php">Login as Administrator</a></p>
    </div>');
}

// Check if this is a POST request (confirmation)
$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';

// Get counts before deletion
$counts = [
    'donors' => Database::count('donors'),
    'donations' => Database::count('donations'),
    'campaigns' => Database::count('campaigns'),
    'partnerships' => Database::count('partnerships'),
    'funding_opportunities' => Database::count('funding_opportunities'),
    'proposals' => Database::count('proposals'),
    'grants' => Database::count('grants'),
    'communications' => Database::count('communications'),
    'events' => Database::count('events'),
    'event_participants' => Database::count('event_participants'),
    'event_sponsors' => Database::count('event_sponsors'),
    'documents' => Database::count('documents'),
    'audit_logs' => Database::count('audit_logs'),
    'login_history' => Database::count('login_history'),
    'backups' => Database::count('backups'),
];

$success = false;
$error = null;
$deletedFiles = 0;

if ($confirmed) {
    require_once __DIR__ . '/includes/audit.php';
    
    try {
        // Start transaction
        Database::beginTransaction();
        
        // ============================================
        // DELETE DATA FROM CHILD TABLES FIRST (Foreign Key constraints)
        // ============================================
        
        // 1. Delete event data
        Database::execute("DELETE FROM event_participants");
        Database::execute("DELETE FROM event_sponsors");
        Database::execute("DELETE FROM events");
        
        // 2. Delete communication data
        Database::execute("DELETE FROM communication_recipients");
        Database::execute("DELETE FROM communications");
        
        // 3. Delete proposal data
        Database::execute("DELETE FROM proposals");
        
        // 4. Delete grant data
        Database::execute("DELETE FROM grants");
        
        // 5. Delete funding opportunity data
        Database::execute("DELETE FROM funding_opportunities");
        
        // 6. Delete partnership data
        Database::execute("DELETE FROM partnerships");
        
        // 7. Delete donation data
        Database::execute("DELETE FROM donations");
        
        // 8. Delete campaign data
        Database::execute("DELETE FROM campaigns");
        
        // 9. Delete donor data
        Database::execute("DELETE FROM donors");
        
        // 10. Delete document data
        Database::execute("DELETE FROM documents");
        
        // 11. Delete audit logs (keep only the last 7 days)
        Database::execute("DELETE FROM audit_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)");
        
        // 12. Delete login history (keep only the last 30 days)
        Database::execute("DELETE FROM login_history WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        
        // 13. Delete backups (keep only the last 5)
        $backups = Database::select("SELECT id, file_path FROM backups ORDER BY created_at DESC LIMIT 5 OFFSET 5");
        foreach ($backups as $backup) {
            // Delete the actual file
            if ($backup['file_path'] && file_exists($backup['file_path'])) {
                if (unlink($backup['file_path'])) {
                    $deletedFiles++;
                }
            }
            Database::execute("DELETE FROM backups WHERE id = ?", [$backup['id']]);
        }
        
        // ============================================
        // RESET AUTO_INCREMENT COUNTERS
        // ============================================
        
        $tables = [
            'donors', 'donations', 'campaigns', 'partnerships',
            'funding_opportunities', 'proposals', 'grants',
            'communications', 'events', 'event_participants',
            'event_sponsors', 'documents', 'backups'
        ];
        
        foreach ($tables as $table) {
            try {
                Database::execute("ALTER TABLE `$table` AUTO_INCREMENT = 1");
            } catch (Exception $e) {
                // Some tables might not exist or have different structures, ignore
            }
        }
        
        // Log the cleanup action
        logAction(currentUserId(), 'database_cleanup', 'settings', null, null, [
            'deleted_records' => $counts,
            'deleted_files' => $deletedFiles,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        
        // Commit transaction
        Database::commit();
        
        $success = true;
        
    } catch (Exception $e) {
        // Only rollback if there's an active transaction
        try {
            if (Database::inTransaction()) {
                Database::rollBack();
            }
        } catch (Exception $rollbackError) {
            // Ignore rollback errors
        }
        $error = $e->getMessage();
    }
}

// Re-count after deletion (if successful)
$newCounts = [];
if ($success) {
    $newCounts = [
        'donors' => Database::count('donors'),
        'donations' => Database::count('donations'),
        'campaigns' => Database::count('campaigns'),
        'partnerships' => Database::count('partnerships'),
        'funding_opportunities' => Database::count('funding_opportunities'),
        'proposals' => Database::count('proposals'),
        'grants' => Database::count('grants'),
        'communications' => Database::count('communications'),
        'events' => Database::count('events'),
        'event_participants' => Database::count('event_participants'),
        'event_sponsors' => Database::count('event_sponsors'),
        'documents' => Database::count('documents'),
        'audit_logs' => Database::count('audit_logs'),
        'login_history' => Database::count('login_history'),
        'backups' => Database::count('backups'),
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Cleanup - <?= e(APP_SHORT_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #1e1e1e;
            color: #c5c5c5;
            padding: 40px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .card {
            background: rgba(36,36,36,0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 20px;
        }
        .card-title {
            color: #e8e8e8;
            font-weight: 400;
            font-size: 24px;
        }
        .danger-box {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.2);
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .danger-box h3 {
            color: #f87171;
            margin-top: 0;
        }
        .record-count {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
            margin: 20px 0;
        }
        .record-item {
            background: rgba(255,255,255,0.04);
            padding: 12px 16px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .record-item .label {
            color: #888;
            font-size: 13px;
        }
        .record-item .count {
            color: #e8e8e8;
            font-weight: 600;
            font-size: 18px;
        }
        .btn {
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-danger {
            background: linear-gradient(135deg, #f87171, #dc2626);
            color: #fff;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(248,113,113,0.3);
        }
        .btn-danger:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        .btn-secondary {
            background: rgba(255,255,255,0.08);
            color: #c5c5c5;
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.15);
        }
        .btn-success {
            background: linear-gradient(135deg, #4ade80, #22c55e);
            color: #1e1e1e;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(74,222,128,0.3);
        }
        .text-green { color: #4ade80; }
        .text-red { color: #f87171; }
        .text-gold { color: #c5a059; }
        .mt-3 { margin-top: 16px; }
        .mb-3 { margin-bottom: 16px; }
        .text-center { text-align: center; }
        .warning-icon {
            font-size: 64px;
            color: #f87171;
            display: block;
            margin: 0 auto 16px;
        }
        .preserved-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 8px;
            margin: 16px 0;
        }
        .preserved-item {
            background: rgba(74,222,128,0.08);
            padding: 8px 12px;
            border-radius: 6px;
            color: #4ade80;
            font-size: 13px;
            text-align: center;
        }
        .preserved-item i {
            margin-right: 6px;
        }
        .comparison-table {
            width: 100%;
            margin: 16px 0;
            border-collapse: collapse;
        }
        .comparison-table th,
        .comparison-table td {
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .comparison-table th {
            color: #888;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .comparison-table td {
            color: #c5c5c5;
        }
        .comparison-table .before {
            color: #f87171;
        }
        .comparison-table .after {
            color: #4ade80;
        }
        .comparison-table .deleted {
            color: #f87171;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <!-- Success Message -->
            <div class="card text-center">
                <i class="bi bi-check-circle" style="font-size:64px;color:#4ade80;"></i>
                <h2 class="text-green" style="margin:16px 0;">Database Cleaned Successfully!</h2>
                <p style="color:#888;">All dummy/test data has been removed from the database.</p>
                
                <div style="margin:20px 0;">
                    <h4 style="color:#e8e8e8;font-weight:400;">Records Deleted</h4>
                    <table class="comparison-table">
                        <thead>
                            <tr>
                                <th>Table</th>
                                <th>Before</th>
                                <th>After</th>
                                <th>Deleted</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalBefore = 0;
                            $totalAfter = 0;
                            $totalDeleted = 0;
                            foreach ($counts as $table => $before): 
                                $after = $newCounts[$table] ?? 0;
                                $deleted = $before - $after;
                                $totalBefore += $before;
                                $totalAfter += $after;
                                $totalDeleted += $deleted;
                            ?>
                            <tr>
                                <td><?= ucwords(str_replace('_', ' ', $table)) ?></td>
                                <td class="before"><?= number_format($before) ?></td>
                                <td class="after"><?= number_format($after) ?></td>
                                <td class="deleted"><?= number_format($deleted) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr style="font-weight:600;">
                                <td><strong>TOTAL</strong></td>
                                <td class="before"><?= number_format($totalBefore) ?></td>
                                <td class="after"><?= number_format($totalAfter) ?></td>
                                <td class="deleted"><?= number_format($totalDeleted) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($deletedFiles > 0): ?>
                <p style="color:#888;font-size:13px;">
                    <i class="bi bi-file-earmark-zip me-2"></i>
                    <?= $deletedFiles ?> backup file(s) were deleted from the server.
                </p>
                <?php endif; ?>
                
                <div style="margin-top:20px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                    <a href="dashboard.php" class="btn btn-success"><i class="bi bi-house me-2"></i>Go to Dashboard</a>
                    <a href="settings.php" class="btn btn-secondary"><i class="bi bi-gear me-2"></i>Go to Settings</a>
                </div>
                
                <div style="margin-top:16px;padding:12px;background:rgba(251,191,36,0.08);border-radius:8px;border:1px solid rgba(251,191,36,0.15);">
                    <p style="color:#fbbf24;font-size:13px;margin:0;">
                        <i class="bi bi-shield-check me-2"></i>
                        <strong>Security Notice:</strong> Please delete the <code>cleanup-database.php</code> file now for security.
                    </p>
                </div>
            </div>
        <?php elseif (isset($error)): ?>
            <!-- Error Message -->
            <div class="card text-center">
                <i class="bi bi-exclamation-triangle" style="font-size:64px;color:#f87171;"></i>
                <h2 style="color:#f87171;margin:16px 0;">Error Occurred</h2>
                <p style="color:#888;"><?= e($error) ?></p>
                <div style="margin-top:20px;">
                    <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-house me-2"></i>Go to Dashboard</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Confirmation Form -->
            <div class="card">
                <i class="bi bi-exclamation-triangle warning-icon"></i>
                <h1 class="card-title text-center" style="color:#f87171;">Database Cleanup</h1>
                <p class="text-center" style="color:#888;font-size:16px;">
                    This script will <strong style="color:#f87171;">permanently delete</strong> all dummy/test data from your database.
                    <br>Only system-critical data will be preserved.
                </p>
                
                <!-- What will be deleted -->
                <div class="danger-box">
                    <h3><i class="bi bi-trash me-2"></i>Data to be Deleted</h3>
                    <div class="record-count">
                        <?php foreach ($counts as $table => $count): ?>
                            <div class="record-item">
                                <span class="label"><?= ucwords(str_replace('_', ' ', $table)) ?></span>
                                <span class="count text-red"><?= number_format($count) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p style="color:#666;font-size:13px;margin-top:8px;">
                        <i class="bi bi-info-circle"></i> 
                        Total: <strong style="color:#f87171;"><?= number_format(array_sum($counts)) ?></strong> records will be deleted
                    </p>
                </div>
                
                <!-- What will be preserved -->
                <div style="background:rgba(74,222,128,0.05);border:1px solid rgba(74,222,128,0.15);border-radius:12px;padding:16px;margin-bottom:20px;">
                    <h4 style="color:#4ade80;margin:0 0 12px 0;font-size:16px;">
                        <i class="bi bi-shield-check me-2"></i>Data to be Preserved
                    </h4>
                    <div class="preserved-list">
                        <div class="preserved-item"><i class="bi bi-people"></i>Users</div>
                        <div class="preserved-item"><i class="bi bi-shield-lock"></i>Roles</div>
                        <div class="preserved-item"><i class="bi bi-key"></i>Permissions</div>
                        <div class="preserved-item"><i class="bi bi-gear"></i>Settings</div>
                        <div class="preserved-item"><i class="bi bi-clock-history"></i>Audit Logs (7 days)</div>
                        <div class="preserved-item"><i class="bi bi-clock-history"></i>Login History (30 days)</div>
                        <div class="preserved-item"><i class="bi bi-database"></i>Backups (last 5)</div>
                    </div>
                </div>
                
                <!-- Warning -->
                <div style="background:rgba(251,191,36,0.08);border:1px solid rgba(251,191,36,0.15);border-radius:12px;padding:16px;margin-bottom:20px;">
                    <p style="color:#fbbf24;margin:0;font-size:14px;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone! Please ensure you have a backup before proceeding.
                    </p>
                </div>
                
                <!-- Confirmation Form -->
                <form method="POST">
                    <div class="text-center" style="margin-top:20px;">
                        <label style="display:block;margin-bottom:16px;color:#888;">
                            <input type="checkbox" id="confirmCheck" required style="margin-right:8px;">
                            I understand that this action is irreversible and I have a backup
                        </label>
                        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                            <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-x-lg me-2"></i>Cancel</a>
                            <button type="submit" name="confirm" value="yes" class="btn btn-danger" id="deleteBtn" disabled>
                                <i class="bi bi-trash me-2"></i>Delete All Test Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="card" style="text-align:center;padding:16px;">
                <p style="color:#666;font-size:13px;margin:0;">
                    <i class="bi bi-info-circle me-2"></i>
                    After running this script, please delete the <code>cleanup-database.php</code> file for security.
                </p>
            </div>
            
            <script>
                document.getElementById('confirmCheck').addEventListener('change', function() {
                    document.getElementById('deleteBtn').disabled = !this.checked;
                });
            </script>
        <?php endif; ?>
    </div>
</body>
</html>