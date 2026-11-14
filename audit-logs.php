<?php
/**
 * YCBN DMS - Audit Logs
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('audit_view');

$action = sanitize($_GET['action'] ?? '');
$module = sanitize($_GET['module'] ?? '');
$dateFrom = sanitize($_GET['date_from'] ?? '');
$dateTo = sanitize($_GET['date_to'] ?? '');
$page = (int)($_GET['page'] ?? 1);

$logs = getAuditLogs($action ?: null, $module ?: null, null, $dateFrom ?: null, $dateTo ?: null, $page, 25);
$stats = getAuditStats();

$pageTitle = 'Audit Logs';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="stat-card card h-100"><div class="stat-value"><?= $stats['total_today'] ?></div><div class="stat-label">Actions Today</div></div></div>
    <div class="col-md-2"><div class="stat-card card h-100"><div class="stat-value"><?= $stats['failed_logins'] ?></div><div class="stat-label">Failed Logins</div></div></div>
    <div class="col-md-2"><div class="stat-card card h-100"><div class="stat-value"><?= $stats['creations'] ?></div><div class="stat-label">Creations</div></div></div>
    <div class="col-md-2"><div class="stat-card card h-100"><div class="stat-value"><?= $stats['updates'] ?></div><div class="stat-label">Updates</div></div></div>
    <div class="col-md-2"><div class="stat-card card h-100"><div class="stat-value"><?= $stats['deletions'] ?></div><div class="stat-label">Deletions</div></div></div>
</div>

<div class="card mb-4"><div class="card-body"><form method="GET" class="row g-3 align-items-end">
    <div class="col-md-3"><label class="form-label">Action</label><select name="action" class="form-select"><option value="">All</option><option value="login" <?= $action==='login'?'selected':'' ?>>Login</option><option value="logout" <?= $action==='logout'?'selected':'' ?>>Logout</option><option value="create" <?= $action==='create'?'selected':'' ?>>Create</option><option value="update" <?= $action==='update'?'selected':'' ?>>Update</option><option value="delete" <?= $action==='delete'?'selected':'' ?>>Delete</option><option value="failed_login" <?= $action==='failed_login'?'selected':'' ?>>Failed Login</option></select></div>
    <div class="col-md-3"><label class="form-label">Module</label><select name="module" class="form-select"><option value="">All</option><option value="auth" <?= $module==='auth'?'selected':'' ?>>Auth</option><option value="donors" <?= $module==='donors'?'selected':'' ?>>Donors</option><option value="donations" <?= $module==='donations'?'selected':'' ?>>Donations</option><option value="campaigns" <?= $module==='campaigns'?'selected':'' ?>>Campaigns</option><option value="grants" <?= $module==='grants'?'selected':'' ?>>Grants</option><option value="settings" <?= $module==='settings'?'selected':'' ?>>Settings</option></select></div>
    <div class="col-md-2"><label class="form-label">From</label><input type="text" name="date_from" class="form-control datepicker" value="<?= e($dateFrom) ?>"></div>
    <div class="col-md-2"><label class="form-label">To</label><input type="text" name="date_to" class="form-control datepicker" value="<?= e($dateTo) ?>"></div>
    <div class="col-md-2"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-2"></i>Filter</button></div>
</form></div></div>

<div class="table-container"><div class="table-responsive">
<table class="table datatable">
<thead><tr><th>Timestamp</th><th>User</th><th>Action</th><th>Module</th><th>Description</th><th>IP Address</th></tr></thead>
<tbody>
<?php foreach ($logs['data'] as $log): 
    $desc = json_decode($log['description'] ?? '{}', true);
?>
<tr>
    <td><?= formatDateTime($log['created_at']) ?></td>
    <td><?= $log['user_name'] ? e($log['user_name']) : '<span class="text-muted">System</span>' ?></td>
    <td><?= statusBadge($log['action']) ?></td>
    <td><span class="badge badge-blue"><?= e(ucfirst($log['module'])) ?></span></td>
    <td style="font-size:12px;"><?= e(truncate(is_array($desc) ? json_encode($desc) : ($log['description'] ?? ''), 60)) ?></td>
    <td><code style="font-size:11px;color:var(--text-muted);"><?= e($log['ip_address'] ?? 'N/A') ?></code></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($logs, 'audit-logs.php?action=' . urlencode($action) . '&module=' . urlencode($module) . '&date_from=' . urlencode($dateFrom) . '&date_to=' . urlencode($dateTo)); ?>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
