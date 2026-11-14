<?php
/**
 * YCBN DMS - Donor Profile
 * View donor details, donation history, communications
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('donors_view');

$donorId = (int)($_GET['id'] ?? 0);
if (!$donorId) {
    redirect(APP_URL . '/donors.php');
}

$donor = Database::selectOne(
    "SELECT d.*, COALESCE(SUM(dn.amount), 0) as total_donated, COUNT(dn.id) as donation_count, MAX(dn.created_at) as last_donation_date, AVG(dn.amount) as avg_donation
     FROM donors d
     LEFT JOIN donations dn ON d.id = dn.donor_id AND dn.status = 'verified'
     WHERE d.id = ?
     GROUP BY d.id",
    [$donorId]
);

if (!$donor) {
    setFlash('error', 'Donor not found');
    redirect(APP_URL . '/donors.php');
}

$donations = Database::select(
    "SELECT * FROM donations WHERE donor_id = ? ORDER BY created_at DESC LIMIT 10",
    [$donorId]
);

$pageTitle = e(($donor['donor_type'] === 'individual' ? $donor['first_name'] . ' ' . $donor['last_name'] : $donor['organization_name']));
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-4">
    <!-- Left Column - Donor Info -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;border-radius:16px;background-color:<?= e(getAvatarColor($donor['first_name'] . ' ' . $donor['last_name'] . $donor['organization_name'])) ?>;color:#fff;font-size:28px;font-weight:600;">
                    <?= e(getInitials($donor['first_name'] . ' ' . $donor['last_name'] . $donor['organization_name'])) ?>
                </div>
                <h4 style="color:var(--text-primary);font-weight:400;">
                    <?= $donor['donor_type'] === 'individual' ? e($donor['first_name'] . ' ' . $donor['last_name']) : e($donor['organization_name']) ?>
                </h4>
                <p class="mb-2"><?= statusBadge($donor['donor_type']) ?></p>
                <p class="mb-0" style="color:var(--text-muted);font-size:12px;">Donor since <?= formatDate($donor['created_at']) ?></p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title">Contact Information</h6>
                <div class="mb-2"><i class="bi bi-envelope me-2 text-gold"></i><?= e($donor['email']) ?></div>
                <?php if ($donor['phone']): ?><div class="mb-2"><i class="bi bi-telephone me-2 text-gold"></i><?= e($donor['phone']) ?></div><?php endif; ?>
                <?php if ($donor['address']): ?><div class="mb-2"><i class="bi bi-geo-alt me-2 text-gold"></i><?= nl2br(e($donor['address'])) ?></div><?php endif; ?>
                <?php if ($donor['country']): ?><div class="mb-2"><i class="bi bi-globe me-2 text-gold"></i><?= e($donor['country']) ?></div><?php endif; ?>
                <?php if ($donor['website']): ?><div class="mb-2"><i class="bi bi-link-45deg me-2 text-gold"></i><a href="<?= e($donor['website']) ?>" target="_blank"><?= e($donor['website']) ?></a></div><?php endif; ?>
                <div class="mb-0"><i class="bi bi-chat me-2 text-gold"></i><?= e(ucfirst($donor['preferred_communication'])) ?></div>
            </div>
        </div>
        
        <?php if ($donor['notes']): ?>
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title">Notes</h6>
                <p class="mb-0" style="color:var(--text-muted);font-size:13px;"><?= nl2br(e($donor['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Right Column -->
    <div class="col-lg-8">
        <!-- Quick Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card card h-100">
                    <div class="stat-value"><?= formatCurrency((float)$donor['total_donated']) ?></div>
                    <div class="stat-label">Total Donated</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card card h-100">
                    <div class="stat-value"><?= (int)$donor['donation_count'] ?></div>
                    <div class="stat-label">Donations</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card card h-100">
                    <div class="stat-value"><?= formatCurrency((float)$donor['avg_donation']) ?></div>
                    <div class="stat-label">Average</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card card h-100">
                    <div class="stat-value"><?= $donor['last_donation_date'] ? timeAgo($donor['last_donation_date']) : 'Never' ?></div>
                    <div class="stat-label">Last Donation</div>
                </div>
            </div>
        </div>
        
        <!-- Donation History -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Donation History</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Method</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $d): ?>
                            <tr>
                                <td><a href="receipt.php?id=<?= $d['id'] ?>"><?= e($d['receipt_number']) ?></a></td>
                                <td><?= formatCurrency((float)$d['amount'], $d['currency']) ?></td>
                                <td><?= statusBadge($d['donation_type'], 'donation') ?></td>
                                <td><?= paymentMethodBadge($d['payment_method']) ?></td>
                                <td><?= formatDate($d['created_at']) ?></td>
                                <td><?= statusBadge($d['status']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($donations)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">No donations recorded yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
