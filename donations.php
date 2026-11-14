<?php
/**
 * YCBN DMS - Donation Management
 * Record, view, verify donations
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Verify Donation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify') {
    require_once __DIR__ . '/includes/config.php';
    require_once __DIR__ . '/includes/database.php';
    require_once __DIR__ . '/includes/security.php';
    require_once __DIR__ . '/includes/auth.php';
    require_once __DIR__ . '/includes/rbac.php';
    require_once __DIR__ . '/includes/audit.php';
    
    header('Content-Type: application/json');
    
    if (!isLoggedIn()) {
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    if (!hasPermission('donations_verify')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid donation ID']);
        exit;
    }
    
    try {
        $donation = Database::selectOne("SELECT * FROM donations WHERE id = ? AND status = 'pending'", [$id]);
        if (!$donation) {
            echo json_encode(['error' => 'Donation not found or already verified']);
            exit;
        }
        
        Database::execute(
            "UPDATE donations SET status = 'verified', verified_by = ?, verified_at = NOW() WHERE id = ?",
            [currentUserId(), $id]
        );
        
        if ($donation['campaign_id']) {
            Database::execute(
                "UPDATE campaigns SET amount_raised = amount_raised + ? WHERE id = ?",
                [$donation['amount'], $donation['campaign_id']]
            );
        }
        
        logAction(currentUserId(), 'verify', 'donations', $id, 'donation', ['amount' => $donation['amount']]);
        echo json_encode(['success' => true, 'message' => 'Donation verified successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to verify donation: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Reject Donation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reject') {
    require_once __DIR__ . '/includes/config.php';
    require_once __DIR__ . '/includes/database.php';
    require_once __DIR__ . '/includes/security.php';
    require_once __DIR__ . '/includes/auth.php';
    require_once __DIR__ . '/includes/rbac.php';
    require_once __DIR__ . '/includes/audit.php';
    
    header('Content-Type: application/json');
    
    if (!isLoggedIn()) {
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    if (!hasPermission('donations_verify')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid donation ID']);
        exit;
    }
    
    try {
        Database::execute(
            "UPDATE donations SET status = 'rejected', verified_by = ?, verified_at = NOW() WHERE id = ? AND status = 'pending'",
            [currentUserId(), $id]
        );
        logAction(currentUserId(), 'reject', 'donations', $id, 'donation', []);
        echo json_encode(['success' => true, 'message' => 'Donation rejected successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to reject donation: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('donations_view');

// Handle form submission (Record Donation)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('donations_create')) {
    requireCsrfToken();
    
    $receiptNumber = generateReceiptNumber();
    while (Database::selectOne("SELECT id FROM donations WHERE receipt_number = ?", [$receiptNumber])) {
        $receiptNumber = generateReceiptNumber();
    }
    
    $data = [
        'receipt_number' => $receiptNumber,
        'donor_id' => (int)($_POST['donor_id'] ?? 0),
        'amount' => (float)($_POST['amount'] ?? 0),
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'donation_type' => $_POST['donation_type'] ?? 'one_time',
        'payment_method' => $_POST['payment_method'] ?? 'cash',
        'campaign_id' => !empty($_POST['campaign_id']) ? (int)$_POST['campaign_id'] : null,
        'notes' => sanitize($_POST['notes'] ?? ''),
        'status' => 'pending',
        'created_by' => currentUserId()
    ];
    
    // Payment method specific fields
    if ($data['payment_method'] === 'bank_transfer') {
        $data['bank_name'] = sanitize($_POST['bank_name'] ?? '');
        $data['account_number'] = sanitize($_POST['account_number'] ?? '');
        $data['transaction_reference'] = sanitize($_POST['transaction_reference'] ?? '');
    } elseif ($data['payment_method'] === 'mobile_money') {
        $data['mobile_money_provider'] = sanitize($_POST['mobile_money_provider'] ?? '');
        $data['mobile_money_number'] = sanitize($_POST['mobile_money_number'] ?? '');
    } elseif ($data['payment_method'] === 'cheque') {
        $data['cheque_number'] = sanitize($_POST['cheque_number'] ?? '');
        $data['bank_name'] = sanitize($_POST['cheque_bank_name'] ?? '');
        $data['cheque_date'] = $_POST['cheque_date'] ?: null;
    }
    
    try {
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $sql = "INSERT INTO donations (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $id = Database::insert($sql, array_values($data));
        
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'donations', $id, 'donation', ['amount' => $data['amount'], 'donor_id' => $data['donor_id']]);
        
        setFlash('success', 'Donation recorded successfully. Receipt: ' . $receiptNumber);
        redirect(APP_URL . '/donations.php');
    } catch (Exception $e) {
        setFlash('error', 'Failed to record donation: ' . $e->getMessage());
        redirect(APP_URL . '/donations.php');
    }
}

// Get donations list
$page = (int)($_GET['page'] ?? 1);
$status = sanitize($_GET['status'] ?? '');
$method = sanitize($_GET['method'] ?? '');
$type = sanitize($_GET['type'] ?? '');

$where = ['1=1'];
$params = [];
if ($status) { $where[] = "d.status = ?"; $params[] = $status; }
if ($method) { $where[] = "d.payment_method = ?"; $params[] = $method; }
if ($type) { $where[] = "d.donation_type = ?"; $params[] = $type; }
$whereClause = implode(' AND ', $where);

$donations = Database::paginate(
    "SELECT d.*, CONCAT(COALESCE(dr.first_name,''),' ',COALESCE(dr.last_name,''),COALESCE(dr.organization_name,'')) as donor_name, c.name as campaign_name
     FROM donations d
     LEFT JOIN donors dr ON d.donor_id = dr.id
     LEFT JOIN campaigns c ON d.campaign_id = c.id
     WHERE {$whereClause}
     ORDER BY d.created_at DESC",
    $params, $page
);

$donors = Database::select("SELECT id, first_name, last_name, organization_name, email FROM donors WHERE is_active = 1 ORDER BY first_name, organization_name");
$campaigns = Database::select("SELECT id, name FROM campaigns WHERE status IN ('active','draft') ORDER BY name");

$pageTitle = 'Donations';
$pageActions = hasPermission('donations_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recordDonationModal"><i class="bi bi-plus-lg me-2"></i>Record Donation</button>' : '';

require_once __DIR__ . '/includes/page-start.php';
?>

<style>
/* Fix for Select2 in Bootstrap Modal */
.select2-container--bootstrap-5 .select2-dropdown {
    z-index: 1060 !important;
}

.select2-container--bootstrap-5 .select2-selection {
    background: rgba(255,255,255,0.04) !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
    border-radius: 8px !important;
}

.modal .select2-container--bootstrap-5 .select2-dropdown {
    z-index: 1060 !important;
}

/* Ensure modal doesn't clip dropdown */
.modal {
    overflow: visible !important;
}

.modal-dialog {
    overflow: visible !important;
}

.modal-body {
    overflow: visible !important;
}

.modal-content {
    overflow: visible !important;
}

/* Fix for select2 in modal body */
.select2-container {
    z-index: 1060 !important;
}

/* Ensure dropdown appears above modal */
.select2-dropdown {
    z-index: 1060 !important;
}
</style>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select"><option value="">All</option><option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option><option value="verified" <?= $status==='verified'?'selected':'' ?>>Verified</option><option value="rejected" <?= $status==='rejected'?'selected':'' ?>>Rejected</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select name="method" class="form-select"><option value="">All</option><option value="cash" <?= $method==='cash'?'selected':'' ?>>Cash</option><option value="bank_transfer" <?= $method==='bank_transfer'?'selected':'' ?>>Bank Transfer</option><option value="mobile_money" <?= $method==='mobile_money'?'selected':'' ?>>Mobile Money</option><option value="cheque" <?= $method==='cheque'?'selected':'' ?>>Cheque</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select"><option value="">All</option><option value="one_time" <?= $type==='one_time'?'selected':'' ?>>One-time</option><option value="recurring" <?= $type==='recurring'?'selected':'' ?>>Recurring</option><option value="in_kind" <?= $type==='in_kind'?'selected':'' ?>>In-kind</option></select>
            </div>
            <div class="col-md-3"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-2"></i>Filter</button></div>
        </form>
    </div>
</div>

<!-- Donations Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table datatable">
            <thead><tr><th>Receipt #</th><th>Donor</th><th class="text-end">Amount</th><th>Method</th><th>Type</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($donations['data'] as $d): ?>
                <tr>
                    <td><a href="receipt.php?id=<?= $d['id'] ?>"><?= e($d['receipt_number']) ?></a></td>
                    <td><?= e($d['donor_name']) ?></td>
                    <td class="text-end"><?= formatCurrency((float)$d['amount'], $d['currency']) ?></td>
                    <td><?= paymentMethodBadge($d['payment_method']) ?></td>
                    <td><?= statusBadge($d['donation_type'], 'donation') ?></td>
                    <td><?= formatDate($d['created_at']) ?></td>
                    <td><?= statusBadge($d['status']) ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="receipt.php?id=<?= $d['id'] ?>" class="btn-icon" title="View Receipt"><i class="bi bi-eye"></i></a>
                            <?php if ($d['status'] === 'pending' && hasPermission('donations_verify')): ?>
                            <button class="btn-icon verify-donation-btn" data-id="<?= $d['id'] ?>" title="Verify" style="color:var(--success)"><i class="bi bi-check-circle"></i></button>
                            <button class="btn-icon reject-donation-btn" data-id="<?= $d['id'] ?>" title="Reject" style="color:var(--danger)"><i class="bi bi-x-circle"></i></button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php echo pagination($donations, 'donations.php?status=' . urlencode($status) . '&method=' . urlencode($method) . '&type=' . urlencode($type)); ?>

<!-- Record Donation Modal -->
<div class="modal fade" id="recordDonationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Record Donation</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Donor *</label>
                            <select name="donor_id" class="form-select select2" required style="width:100%;">
                                <option value="">Select Donor</option>
                                <?php foreach ($donors as $dr): ?>
                                <option value="<?= $dr['id'] ?>"><?= e(($dr['first_name']?' '.$dr['first_name'].' '.$dr['last_name']:$dr['organization_name']).' ('.$dr['email'].')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Amount *</label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Currency</label>
                            <select name="currency" class="form-select"><?php foreach (getCurrencies() as $code=>$label): ?><option value="<?= $code ?>" <?= $code==='USD'?'selected':'' ?>><?= $code ?></option><?php endforeach; ?></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Donation Type *</label>
                            <select name="donation_type" class="form-select"><option value="one_time">One-time</option><option value="recurring">Recurring</option><option value="in_kind">In-kind</option></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Method *</label>
                            <select name="payment_method" class="form-select" id="paymentMethod"><option value="cash">Cash</option><option value="bank_transfer">Bank Transfer</option><option value="mobile_money">Mobile Money</option><option value="cheque">Cheque</option><option value="other">Other</option></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Campaign (Optional)</label>
                            <select name="campaign_id" class="form-select select2" style="width:100%;"><option value="">None</option><?php foreach ($campaigns as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
                        </div>
                        <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Record Donation</button></div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT
     ============================================ -->
<script>
// Wait for jQuery and DOM to be ready
(function() {
    function init() {
        if (typeof jQuery === 'undefined') {
            setTimeout(init, 100);
            return;
        }
        
        $(document).ready(function() {
            
            // Initialize Select2 with dropdownParent fix
            $('.select2').each(function() {
                var $this = $(this);
                // Check if we're in a modal
                var $modal = $this.closest('.modal');
                if ($modal.length) {
                    $this.select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        dropdownParent: $modal
                    });
                } else {
                    $this.select2({
                        theme: 'bootstrap-5',
                        width: '100%'
                    });
                }
            });
            
            // ============================================
            // VERIFY DONATION
            // ============================================
            $(document).on('click', '.verify-donation-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                
                if (confirm('Verify this donation?')) {
                    $.ajax({
                        url: window.location.href,
                        type: 'POST',
                        data: {
                            action: 'verify',
                            id: id,
                            csrf_token: (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message || 'Donation verified successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to verify donation');
                            }
                        },
                        error: function(xhr) {
                            showToast('error', 'An error occurred. Please try again.');
                        }
                    });
                }
            });
            
            // ============================================
            // REJECT DONATION
            // ============================================
            $(document).on('click', '.reject-donation-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                
                if (confirm('Reject this donation? This action cannot be undone.')) {
                    $.ajax({
                        url: window.location.href,
                        type: 'POST',
                        data: {
                            action: 'reject',
                            id: id,
                            csrf_token: (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message || 'Donation rejected successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to reject donation');
                            }
                        },
                        error: function(xhr) {
                            showToast('error', 'An error occurred. Please try again.');
                        }
                    });
                }
            });
            
        });
    }
    
    init();
})();

// Fallback showToast
if (typeof showToast === 'undefined') {
    function showToast(type, message) {
        alert(type + ': ' + message);
    }
}
</script>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>