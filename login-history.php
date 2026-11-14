<?php
/**
 * YCBN DMS - Login History
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('users_view');

$page = (int)($_GET['page'] ?? 1);
$history = Database::paginate("SELECT lh.*, u.full_name, u.email FROM login_history lh LEFT JOIN users u ON lh.user_id = u.id ORDER BY lh.created_at DESC", [], $page, 50);

$pageTitle = 'Login History';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="table-container"><div class="table-responsive">
<table class="table datatable">
<thead><tr><th>User</th><th>Action</th><th>IP Address</th><th>User Agent</th><th>Time</th></tr></thead>
<tbody>
<?php foreach ($history['data'] as $h): ?>
<tr>
    <td><?= $h['full_name'] ? e($h['full_name']) : '<span class="text-muted">Unknown</span>' ?></td>
    <td><?= statusBadge($h['action']) ?></td>
    <td><code style="font-size:11px;color:var(--text-muted);"><?= e($h['ip_address'] ?? 'N/A') ?></code></td>
    <td style="font-size:11px;color:var(--text-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;"><?= e(truncate($h['user_agent'] ?? '', 50)) ?></td>
    <td><?= formatDateTime($h['created_at']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($history, 'login-history.php'); ?>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
