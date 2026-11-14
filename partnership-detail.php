<?php
/**
 * YCBN DMS - Partnership Detail
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('partners_view');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(APP_URL . '/partners.php');

$partner = Database::selectOne("SELECT * FROM partnerships WHERE id = ?", [$id]);
if (!$partner) { setFlash('error', 'Partnership not found'); redirect(APP_URL . '/partners.php'); }

$daysLeft = $partner['end_date'] ? ceil((strtotime($partner['end_date']) - time()) / 86400) : null;

$pageTitle = e($partner['organization_name']);
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <div class="text-center mb-3"><div class="mx-auto d-flex align-items-center justify-content-center" style="width:60px;height:60px;border-radius:12px;background:linear-gradient(135deg,rgba(197,160,89,0.2),rgba(96,165,250,0.2));"><i class="bi bi-handshake" style="font-size:28px;color:var(--gold-primary)"></i></div></div>
            <h4 class="text-center" style="color:var(--text-primary);font-weight:400;"><?= e($partner['organization_name']) ?></h4>
            <p class="text-center"><?= statusBadge($partner['partnership_type']) ?> <?= statusBadge($partner['status']) ?></p>
            
            <div class="mt-4"><h6 style="color:var(--gold-primary);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--border-subtle);padding-bottom:8px;">Contact</h6>
            <div class="mb-2"><i class="bi bi-person me-2 text-gold"></i><?= e($partner['contact_person']) ?> <?= $partner['position'] ? '('.e($partner['position']).')' : '' ?></div>
            <div class="mb-2"><i class="bi bi-envelope me-2 text-gold"></i><?= e($partner['email']) ?></div>
            <?php if ($partner['phone']): ?><div class="mb-2"><i class="bi bi-telephone me-2 text-gold"></i><?= e($partner['phone']) ?></div><?php endif; ?>
            <?php if ($partner['website']): ?><div class="mb-2"><i class="bi bi-link-45deg me-2 text-gold"></i><a href="<?= e($partner['website']) ?>" target="_blank">Website</a></div><?php endif; ?>
            <?php if ($partner['address']): ?><div class="mb-0"><i class="bi bi-geo-alt me-2 text-gold"></i><?= nl2br(e($partner['address'])) ?></div><?php endif; ?></div>
            
            <div class="mt-4"><h6 style="color:var(--gold-primary);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--border-subtle);padding-bottom:8px;">Agreement Period</h6>
            <div class="d-flex justify-content-between mb-1"><span style="color:var(--text-muted)">Start</span><span style="color:var(--text-primary)"><?= formatDate($partner['start_date']) ?></span></div>
            <div class="d-flex justify-content-between mb-1"><span style="color:var(--text-muted)">End</span><span style="color:<?= $daysLeft !== null && $daysLeft <= 30 ? 'var(--danger)' : 'var(--text-primary)' ?>;font-weight:500;"><?= formatDate($partner['end_date']) ?></span></div>
            <?php if ($daysLeft !== null): ?><div class="d-flex justify-content-between"><span style="color:var(--text-muted)">Remaining</span><span style="color:<?= $daysLeft <= 30 ? 'var(--danger)' : 'var(--success)' ?>;font-weight:500;"><?= $daysLeft ?> days</span></div><?php endif; ?></div>
            
            <?php if ($partner['mou_file']): ?><a href="<?= UPLOADS_URL ?>/<?= e($partner['mou_file']) ?>" class="btn btn-sm btn-secondary w-100 mt-4" target="_blank"><i class="bi bi-file-earmark-pdf me-2"></i>View MoU</a><?php endif; ?>
        </div></div>
    </div>
    <div class="col-lg-8">
        <?php if ($partner['notes']): ?><div class="card mb-4"><div class="card-body"><h5 class="card-title">Notes</h5><p style="color:var(--text-secondary)"><?= nl2br(e($partner['notes'])) ?></p></div></div><?php endif; ?>
        <div class="card"><div class="card-body"><h5 class="card-title">Collaboration Timeline</h5><div class="timeline mt-3"><div class="timeline-item success"><div class="timeline-content"><div class="timeline-title">Partnership Started</div><div class="timeline-text">Agreement signed with <?= e($partner['organization_name']) ?></div><div class="timeline-time"><?= formatDate($partner['start_date']) ?></div></div></div><div class="timeline-item info"><div class="timeline-content"><div class="timeline-title">Partnership Registered</div><div class="timeline-text">Added to YCBN DMS</div><div class="timeline-time"><?= formatDate($partner['created_at']) ?></div></div></div></div></div></div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
