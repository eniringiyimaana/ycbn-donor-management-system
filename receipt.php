<?php
/**
 * YCBN DMS - Receipt View & Print
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('donations_view');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect(APP_URL . '/donations.php'); }

$donation = Database::selectOne(
    "SELECT d.*, dr.first_name, dr.last_name, dr.organization_name, dr.email as donor_email, dr.address as donor_address, dr.phone as donor_phone, c.name as campaign_name
     FROM donations d
     JOIN donors dr ON d.donor_id = dr.id
     LEFT JOIN campaigns c ON d.campaign_id = c.id
     WHERE d.id = ?",
    [$id]
);

if (!$donation) { setFlash('error', 'Receipt not found'); redirect(APP_URL . '/donations.php'); }

$orgSettings = getSettingsByGroup('organization');
$pageTitle = 'Receipt ' . $donation['receipt_number'];
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="receiptCard">
            <div class="card-body p-5">
                <!-- Receipt Header -->
                <div class="text-center mb-4 pb-4" style="border-bottom:2px solid var(--gold-primary);">
                    <h2 style="color:var(--gold-primary);font-weight:300;letter-spacing:0.1em;">OFFICIAL RECEIPT</h2>
                    <p class="mb-0" style="color:var(--text-muted);font-size:14px;"><?= e($orgSettings['org_name'] ?? 'Youth Capacity Building Network') ?></p>
                    <p style="color:var(--text-muted);font-size:12px;"><?= e($orgSettings['org_address'] ?? '') ?> | <?= e($orgSettings['org_phone'] ?? '') ?></p>
                </div>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <h6 style="color:var(--gold-primary);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Receipt Details</h6>
                        <table class="table table-borderless" style="font-size:13px;">
                            <tr><td style="color:var(--text-muted);width:120px;">Receipt #</td><td style="color:var(--text-primary);font-weight:500;"><?= e($donation['receipt_number']) ?></td></tr>
                            <tr><td style="color:var(--text-muted);">Date</td><td style="color:var(--text-primary);"><?= formatDateTime($donation['created_at']) ?></td></tr>
                            <tr><td style="color:var(--text-muted);">Status</td><td><?= statusBadge($donation['status']) ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 style="color:var(--gold-primary);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Donor Information</h6>
                        <table class="table table-borderless" style="font-size:13px;">
                            <tr><td style="color:var(--text-muted);width:100px;">Name</td><td style="color:var(--text-primary);font-weight:500;"><?= e($donation['first_name'] . ' ' . $donation['last_name'] . $donation['organization_name']) ?></td></tr>
                            <tr><td style="color:var(--text-muted);">Email</td><td style="color:var(--text-primary);"><?= e($donation['donor_email']) ?></td></tr>
                            <tr><td style="color:var(--text-muted);">Phone</td><td style="color:var(--text-primary);"><?= e($donation['donor_phone'] ?? 'N/A') ?></td></tr>
                        </table>
                    </div>
                </div>
                
                <!-- Donation Details -->
                <div class="mb-4 p-4" style="background:rgba(197,160,89,0.05);border-radius:12px;border:1px solid rgba(197,160,89,0.1);">
                    <div class="row g-3">
                        <div class="col-md-4 text-center">
                            <div style="color:var(--text-muted);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Amount</div>
                            <div style="color:var(--gold-primary);font-size:28px;font-weight:500;font-family:var(--font-mono);"><?= formatCurrency((float)$donation['amount'], $donation['currency']) ?></div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div style="color:var(--text-muted);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Payment Method</div>
                            <div style="color:var(--text-primary);font-size:16px;font-weight:500;"><?= ucwords(str_replace('_', ' ', $donation['payment_method'])) ?></div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div style="color:var(--text-muted);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Type</div>
                            <div style="color:var(--text-primary);font-size:16px;font-weight:500;"><?= ucwords(str_replace('_', ' ', $donation['donation_type'])) ?></div>
                        </div>
                    </div>
                    <?php if ($donation['campaign_name']): ?>
                    <div class="text-center mt-3"><span style="color:var(--text-muted);font-size:12px;">Campaign: <strong style="color:var(--text-primary);"><?= e($donation['campaign_name']) ?></strong></span></div>
                    <?php endif; ?>
                </div>
                
                <?php if ($donation['notes']): ?>
                <div class="mb-4"><h6 style="color:var(--gold-primary);font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">Notes</h6><p style="color:var(--text-muted);font-size:13px;"><?= nl2br(e($donation['notes'])) ?></p></div>
                <?php endif; ?>
                
                <!-- Footer -->
                <div class="text-center pt-4" style="border-top:1px solid var(--border-subtle);">
                    <p style="color:var(--text-muted);font-size:12px;">Thank you for your generous donation! Tax exempt status: <?= e($orgSettings['org_tax_exempt'] ?? 'N/A') ?></p>
                    <p style="color:var(--text-muted);font-size:11px;"><?= e($orgSettings['org_website'] ?? 'www.ycbn.org') ?></p>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2 mt-3 no-print">
            <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-2"></i>Print</button>
            <?php if (hasPermission('receipts_email')): ?><button class="btn btn-secondary"><i class="bi bi-envelope me-2"></i>Email Receipt</button><?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
