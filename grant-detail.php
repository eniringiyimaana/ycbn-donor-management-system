<?php
/**
 * YCBN DMS - Grant Detail
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('grants_view');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(APP_URL . '/grants.php');

$grant = Database::selectOne("SELECT * FROM grants WHERE id = ?", [$id]);
if (!$grant) { setFlash('error', 'Grant not found'); redirect(APP_URL . '/grants.php'); }

$daysLeft = $grant['next_reporting_deadline'] ? ceil((strtotime($grant['next_reporting_deadline']) - time()) / 86400) : null;
$totalDays = (strtotime($grant['end_date']) - strtotime($grant['start_date'])) / 86400;
$elapsedDays = (time() - strtotime($grant['start_date'])) / 86400;
$timeProgress = min(100, max(0, round(($elapsedDays / max(1, $totalDays)) * 100)));

$pageTitle = e($grant['title']);
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div><h3 style="color:var(--text-primary);font-weight:300;"><?= e($grant['title']) ?></h3><p class="mb-0" style="color:var(--text-muted)"><?= e($grant['funder']) ?></p></div>
                <?= statusBadge($grant['status']) ?>
            </div>
            <p style="color:var(--text-secondary)"><?= nl2br(e($grant['description'] ?? '')) ?></p>
            
            <div class="mt-4"><h6 style="color:var(--gold-primary);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Grant Period</h6>
                <div class="d-flex justify-content-between mb-1"><small style="color:var(--text-muted)"><?= formatDate($grant['start_date']) ?></small><small style="color:var(--text-muted)"><?= formatDate($grant['end_date']) ?></small></div>
                <div class="progress" style="height:8px;"><div class="progress-bar" style="width:<?= $timeProgress ?>%"></div></div>
                <small class="mt-1 d-block" style="color:var(--text-muted)"><?= $timeProgress ?>% elapsed (<?= max(0, ceil($totalDays - $elapsedDays)) ?> days remaining)</small>
            </div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-4"><div class="card-body">
            <h6 class="card-title">Grant Details</h6>
            <div class="mt-3"><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Amount</span><span style="color:var(--gold-primary);font-weight:500;font-family:var(--font-mono);font-size:18px;"><?= formatCurrency((float)$grant['amount'], $grant['currency']) ?></span></div><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Type</span><span style="color:var(--text-primary)"><?= ucwords(str_replace('_', ' ', $grant['grant_type'])) ?></span></div><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Reporting</span><span style="color:var(--text-primary)"><?= $grant['reporting_frequency'] ? ucwords(str_replace('_', ' ', $grant['reporting_frequency'])) : 'None' ?></span></div><?php if ($daysLeft !== null): ?><div class="d-flex justify-content-between"><span style="color:var(--text-muted)">Next Report</span><span style="color:<?= $daysLeft<=7?'var(--danger)':($daysLeft<=30?'var(--warning)':'var(--success)') ?>;font-weight:500;"><?= formatDate($grant['next_reporting_deadline']) ?> (<?= $daysLeft ?>d)</span></div><?php endif; ?></div>
        </div></div>
        <?php if ($grant['grant_agreement']): ?><div class="card"><div class="card-body"><h6 class="card-title">Agreement</h6><a href="<?= UPLOADS_URL ?>/<?= e($grant['grant_agreement']) ?>" class="btn btn-sm btn-secondary w-100 mt-2" target="_blank"><i class="bi bi-file-earmark-pdf me-2"></i>View Agreement</a></div></div><?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
