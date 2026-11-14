<?php
/**
 * YCBN DMS - Fundraising Campaign Management
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('campaigns_view');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasPermission('campaigns_create')) {
    requireCsrfToken();
    $data = [
        'name' => sanitize($_POST['name'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'goal_amount' => (float)($_POST['goal_amount'] ?? 0),
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
        'end_date' => $_POST['end_date'] ?? date('Y-m-d', strtotime('+1 year')),
        'status' => $_POST['status'] ?? 'draft',
        'created_by' => currentUserId()
    ];
    
    // Handle banner upload
    if (!empty($_FILES['banner_image']['tmp_name'])) {
        $upload = secureUpload($_FILES['banner_image'], UPLOAD_CAMPAIGNS, ALLOWED_IMAGE_TYPES);
        if ($upload['success']) $data['banner_image'] = basename($upload['path']);
    }
    
    try {
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO campaigns (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'campaigns', $id, 'campaign', ['name' => $data['name']]);
        setFlash('success', 'Campaign created successfully');
        redirect(APP_URL . '/campaigns.php');
    } catch (Exception $e) {
        setFlash('error', 'Failed: ' . $e->getMessage());
    }
}

$page = (int)($_GET['page'] ?? 1);
$status = sanitize($_GET['status'] ?? '');
$where = ['1=1']; $params = [];
if ($status) { $where[] = "status = ?"; $params[] = $status; }
$whereClause = implode(' AND ', $where);

$campaigns = Database::paginate("SELECT c.*, (SELECT COUNT(*) FROM donations WHERE campaign_id = c.id) as donor_count FROM campaigns c WHERE {$whereClause} ORDER BY created_at DESC", $params, $page);

$pageTitle = 'Campaigns';
$pageActions = hasPermission('campaigns_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCampaignModal"><i class="bi bi-plus-lg me-2"></i>Create Campaign</button>' : '';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="card mb-4"><div class="card-body"><form method="GET" class="row g-3 align-items-end"><div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All</option><option value="active" <?= $status==='active'?'selected':'' ?>>Active</option><option value="draft" <?= $status==='draft'?'selected':'' ?>>Draft</option><option value="paused" <?= $status==='paused'?'selected':'' ?>>Paused</option><option value="closed" <?= $status==='closed'?'selected':'' ?>>Closed</option></select></div><div class="col-md-2"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-2"></i>Filter</button></div></form></div></div>

<div class="row g-4">
    <?php foreach ($campaigns['data'] as $c): 
        $progress = $c['goal_amount'] > 0 ? min(100, round(($c['amount_raised'] / $c['goal_amount']) * 100)) : 0;
        $daysLeft = max(0, (strtotime($c['end_date']) - time()) / 86400);
    ?>
    <div class="col-xl-4 col-lg-6">
        <div class="campaign-card h-100">
            <div class="campaign-banner"><i class="bi bi-megaphone campaign-banner-icon"></i></div>
            <div class="campaign-body">
                <div class="campaign-title">
                    <span><?= e($c['name']) ?></span>
                    <?= statusBadge($c['status']) ?>
                </div>
                <div class="progress mb-2"><div class="progress-bar" style="width:<?= $progress ?>"></div></div>
                <div class="d-flex justify-content-between mb-2"><small style="color:var(--text-muted)"><?= $progress ?>% of goal</small><small style="color:var(--text-muted)"><?= formatCurrency((float)$c['amount_raised']) ?> / <?= formatCurrency((float)$c['goal_amount']) ?></small></div>
                <div class="campaign-stats"><span><i class="bi bi-people me-1"></i><?= $c['donor_count'] ?> donors</span><span><i class="bi bi-clock me-1"></i><?= ceil($daysLeft) ?> days left</span></div>
                <div class="mt-3"><a href="campaign-detail.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-secondary w-100">View Details</a></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($campaigns['data'])): ?>
    <div class="col-12 text-center py-5"><i class="bi bi-megaphone" style="font-size:48px;color:var(--text-muted)"></i><p class="mt-3" style="color:var(--text-muted)">No campaigns found</p></div>
    <?php endif; ?>
</div>
<?php echo pagination($campaigns, 'campaigns.php?status=' . urlencode($status)); ?>

<!-- Create Campaign Modal -->
<div class="modal fade" id="addCampaignModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Create Campaign</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <?= csrfField() ?>
        <div class="modal-body"><div class="row g-3">
            <div class="col-md-12"><label class="form-label">Campaign Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-12"><label class="form-label">Description</label><textarea name="description" class="form-control summernote" rows="3"></textarea></div>
            <div class="col-md-4"><label class="form-label">Goal Amount *</label><input type="number" name="goal_amount" class="form-control" step="0.01" min="0" required></div>
            <div class="col-md-4"><label class="form-label">Currency</label><select name="currency" class="form-select"><?php foreach (getCurrencies() as $code=>$label): ?><option value="<?= $code ?>" <?= $code==='USD'?'selected':'' ?>><?= $code ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="draft">Draft</option><option value="active">Active</option><option value="paused">Paused</option></select></div>
            <div class="col-md-6"><label class="form-label">Start Date *</label><input type="text" name="start_date" class="form-control datepicker" required></div>
            <div class="col-md-6"><label class="form-label">End Date *</label><input type="text" name="end_date" class="form-control datepicker" required></div>
            <div class="col-md-12"><label class="form-label">Banner Image</label><input type="file" name="banner_image" class="form-control" accept="image/*"></div>
        </div></div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Create Campaign</button></div>
    </form>
</div></div></div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
