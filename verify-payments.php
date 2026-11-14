<?php
/**
 * YCBN DMS - Payment Verification
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('donations_verify');

// Handle verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();
    $action = $_POST['verify_action'] ?? '';
    $ids = (array)($_POST['donation_ids'] ?? []);
    
    if ($ids) {
        require_once __DIR__ . '/includes/audit.php';
        foreach ($ids as $id) {
            if ($action === 'verify') {
                Database::execute("UPDATE donations SET status = 'verified', verified_by = ?, verified_at = NOW() WHERE id = ? AND status = 'pending'", [currentUserId(), (int)$id]);
                logAction(currentUserId(), 'verify', 'donations', (int)$id, 'donation', []);
            } elseif ($action === 'reject') {
                Database::execute("UPDATE donations SET status = 'rejected', verified_by = ?, verified_at = NOW() WHERE id = ? AND status = 'pending'", [currentUserId(), (int)$id]);
                logAction(currentUserId(), 'reject', 'donations', (int)$id, 'donation', []);
            }
        }
        setFlash('success', count($ids) . ' donation(s) ' . ($action === 'verify' ? 'verified' : 'rejected'));
        redirect(APP_URL . '/verify-payments.php');
    }
}

$page = (int)($_GET['page'] ?? 1);
$donations = Database::paginate(
    "SELECT d.*, CONCAT(COALESCE(dr.first_name,''),' ',COALESCE(dr.last_name,''),COALESCE(dr.organization_name,'')) as donor_name, c.name as campaign_name
     FROM donations d
     LEFT JOIN donors dr ON d.donor_id = dr.id
     LEFT JOIN campaigns c ON d.campaign_id = c.id
     WHERE d.status = 'pending'
     ORDER BY d.created_at DESC",
    [], $page
);

$pageTitle = 'Verify Payments';
require_once __DIR__ . '/includes/page-start.php';
?>

<form method="POST" id="verifyForm">
    <?= csrfField() ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="color:var(--text-primary)">Pending Verifications (<?= $donations['total'] ?>)</h5>
        <div class="d-flex gap-2">
            <button type="submit" name="verify_action" value="verify" class="btn btn-primary" onclick="return confirm('Verify selected donations?')"><i class="bi bi-check-lg me-2"></i>Verify Selected</button>
            <button type="submit" name="verify_action" value="reject" class="btn btn-danger" onclick="return confirm('Reject selected donations?')"><i class="bi bi-x-lg me-2"></i>Reject Selected</button>
        </div>
    </div>
    
    <div class="table-container"><div class="table-responsive">
    <table class="table">
        <thead><tr><th><input type="checkbox" class="form-check-input" id="selectAll"></th><th>Receipt #</th><th>Donor</th><th class="text-end">Amount</th><th>Method</th><th>Date</th><th>Details</th></tr></thead>
        <tbody>
        <?php foreach ($donations['data'] as $d): ?>
        <tr>
            <td><input type="checkbox" class="form-check-input donation-check" name="donation_ids[]" value="<?= $d['id'] ?>"></td>
            <td><?= e($d['receipt_number']) ?></td>
            <td><?= e($d['donor_name']) ?></td>
            <td class="text-end"><?= formatCurrency((float)$d['amount'], $d['currency']) ?></td>
            <td><?= paymentMethodBadge($d['payment_method']) ?></td>
            <td><?= formatDate($d['created_at']) ?></td>
            <td style="font-size:12px;color:var(--text-muted)"><?= $d['bank_name'] ? 'Bank: '.e($d['bank_name']) : '' ?> <?= $d['transaction_reference'] ? 'Ref: '.e($d['transaction_reference']) : '' ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($donations['data'])): ?><tr><td colspan="7" class="text-center text-muted py-4">No pending verifications</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div></div>
</form>
<?php echo pagination($donations, 'verify-payments.php'); ?>

<script>$('#selectAll').on('change', function() { $('.donation-check').prop('checked', $(this).is(':checked')); });</script>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
