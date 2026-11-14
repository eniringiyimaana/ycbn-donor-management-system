<?php
/**
 * YCBN DMS - Campaign Detail
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Campaign (for edit modal)
if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
    // Load only what's needed for AJAX
    require_once __DIR__ . '/includes/config.php';
    require_once __DIR__ . '/includes/database.php';
    require_once __DIR__ . '/includes/security.php';
    require_once __DIR__ . '/includes/auth.php';
    require_once __DIR__ . '/includes/rbac.php';
    
    header('Content-Type: application/json');
    
    if (!isLoggedIn()) {
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    if (!hasPermission('campaigns_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $campaign = Database::selectOne("SELECT * FROM campaigns WHERE id = ?", [$id]);
    
    if ($campaign) {
        echo json_encode(['success' => true, 'campaign' => $campaign]);
    } else {
        echo json_encode(['error' => 'Campaign not found']);
    }
    exit;
}

// Handle Update Campaign
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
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
    
    if (!hasPermission('campaigns_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid campaign ID']);
        exit;
    }
    
    $data = [
        'name' => sanitize($_POST['name'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'goal_amount' => (float)($_POST['goal_amount'] ?? 0),
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
        'end_date' => $_POST['end_date'] ?? date('Y-m-d', strtotime('+1 year')),
        'status' => $_POST['status'] ?? 'draft'
    ];
    
    try {
        $setParts = [];
        $params = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        
        Database::execute(
            "UPDATE campaigns SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'campaigns', $id, 'campaign', ['name' => $data['name']]);
        echo json_encode(['success' => true, 'message' => 'Campaign updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update campaign: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('campaigns_view');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(APP_URL . '/campaigns.php');

$campaign = Database::selectOne("SELECT c.*, (SELECT COUNT(*) FROM donations WHERE campaign_id = c.id) as donor_count FROM campaigns c WHERE c.id = ?", [$id]);
if (!$campaign) { setFlash('error', 'Campaign not found'); redirect(APP_URL . '/campaigns.php'); }

$donations = Database::select("SELECT d.*, dr.first_name, dr.last_name, dr.organization_name FROM donations d JOIN donors dr ON d.donor_id = dr.id WHERE d.campaign_id = ? ORDER BY d.created_at DESC LIMIT 10", [$id]);
$progress = $campaign['goal_amount'] > 0 ? min(100, round(($campaign['amount_raised'] / $campaign['goal_amount']) * 100)) : 0;
$daysLeft = max(0, ceil((strtotime($campaign['end_date']) - time()) / 86400));

$pageTitle = e($campaign['name']);
require_once __DIR__ . '/includes/page-start.php';
?>

<style>
/* Fix for Select2 in Modal */
.select2-container--bootstrap-5 .select2-dropdown {
    z-index: 1060 !important;
}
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
.select2-container {
    z-index: 1060 !important;
}
.select2-dropdown {
    z-index: 1060 !important;
}
</style>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="campaign-banner" style="height:180px;background:linear-gradient(135deg,rgba(197,160,89,0.3),rgba(96,165,250,0.2));display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-megaphone" style="font-size:64px;color:rgba(197,160,89,0.4);"></i>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div><h3 style="color:var(--text-primary);font-weight:300;"><?= e($campaign['name']) ?></h3><?= statusBadge($campaign['status']) ?></div>
                    <?php if (hasPermission('campaigns_edit')): ?>
                    <button class="btn btn-sm btn-secondary edit-campaign-btn" data-id="<?= $campaign['id'] ?>">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <?php endif; ?>
                </div>
                <p style="color:var(--text-secondary);"><?= nl2br(e($campaign['description'] ?? '')) ?></p>
                
                <div class="mt-4"><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)"><?= $progress ?>% of goal</span><span style="color:var(--text-primary);font-weight:500;"><?= formatCurrency((float)$campaign['amount_raised']) ?> / <?= formatCurrency((float)$campaign['goal_amount']) ?></span></div><div class="progress" style="height:12px;"><div class="progress-bar" style="width:<?= $progress ?>%"></div></div></div>
            </div>
        </div>
        
        <div class="card"><div class="card-body"><h5 class="card-title">Recent Donations</h5>
            <div class="table-responsive"><table class="table"><thead><tr><th>Donor</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
            <tbody><?php foreach ($donations as $d): ?><tr><td><?= e($d['first_name'].' '.$d['last_name'].$d['organization_name']) ?></td><td><?= formatCurrency((float)$d['amount'], $d['currency']) ?></td><td><?= formatDate($d['created_at']) ?></td><td><?= statusBadge($d['status']) ?></td></tr><?php endforeach; ?></tbody>
            </table></div>
        </div></div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4"><div class="card-body">
            <h6 class="card-title">Campaign Stats</h6>
            <div class="mt-3"><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Goal</span><span style="color:var(--text-primary)"><?= formatCurrency((float)$campaign['goal_amount']) ?></span></div><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Raised</span><span style="color:var(--gold-primary);font-weight:500;"><?= formatCurrency((float)$campaign['amount_raised']) ?></span></div><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Donors</span><span style="color:var(--text-primary)"><?= $campaign['donor_count'] ?></span></div><div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Days Left</span><span style="color:<?= $daysLeft<14?'var(--danger)':'var(--success)' ?>;font-weight:500;"><?= $daysLeft ?></span></div><div class="d-flex justify-content-between"><span style="color:var(--text-muted)">Period</span><span style="color:var(--text-primary)"><?= formatDate($campaign['start_date']) ?> - <?= formatDate($campaign['end_date']) ?></span></div></div>
        </div></div>
    </div>
</div>

<!-- ============================================
     EDIT CAMPAIGN MODAL
     ============================================ -->
<div class="modal fade" id="editCampaignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Campaign</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editCampaignContent" style="overflow:visible;">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditCampaign">Save Changes</button>
            </div>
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
            
            // ============================================
            // EDIT CAMPAIGN - Load data into modal
            // ============================================
            $(document).on('click', '.edit-campaign-btn', function(e) {
                e.preventDefault();
                var campaignId = $(this).data('id');
                console.log('Edit button clicked, campaign ID:', campaignId);
                
                if (!campaignId) {
                    showToast('error', 'Invalid campaign ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editCampaignModal'));
                var content = $('#editCampaignContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                // Build the AJAX URL - use the current page with action=get
                var ajaxUrl = window.location.pathname + '?action=get&id=' + campaignId;
                console.log('AJAX URL:', ajaxUrl);
                
                $.ajax({
                    url: ajaxUrl,
                    type: 'GET',
                    dataType: 'json',
                    timeout: 10000,
                    success: function(response) {
                        console.log('AJAX Success:', response);
                        if (response.success && response.campaign) {
                            var c = response.campaign;
                            console.log('Campaign data loaded:', c);
                            
                            var statusOptions = '';
                            var statuses = ['draft', 'active', 'paused', 'closed'];
                            statuses.forEach(function(s) {
                                var selected = c.status === s ? 'selected' : '';
                                statusOptions += '<option value="' + s + '" ' + selected + '>' + s.charAt(0).toUpperCase() + s.slice(1) + '</option>';
                            });
                            
                            var currencyOptions = '';
                            <?php foreach (getCurrencies() as $code => $label): ?>
                                var selected = c.currency === '<?= $code ?>' ? 'selected' : '';
                                currencyOptions += '<option value="<?= $code ?>" ' + selected + '><?= $code ?></option>';
                            <?php endforeach; ?>
                            
                            content.html(`
                                <form id="editCampaignForm" method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${(typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${c.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Campaign Name *</label>
                                            <input type="text" name="name" class="form-control" value="${escapeHtml(c.name)}" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" rows="4">${escapeHtml(c.description || '')}</textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Goal Amount *</label>
                                            <input type="number" name="goal_amount" class="form-control" step="0.01" min="0" value="${c.goal_amount}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Currency</label>
                                            <select name="currency" class="form-select">
                                                ${currencyOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                ${statusOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Start Date *</label>
                                            <input type="text" name="start_date" class="form-control datepicker" value="${c.start_date}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">End Date *</label>
                                            <input type="text" name="end_date" class="form-control datepicker" value="${c.end_date}" required>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="alert alert-info" style="background:rgba(59,130,246,0.1);border-color:rgba(59,130,246,0.2);color:var(--text-secondary);">
                                                <i class="bi bi-info-circle"></i>
                                                <strong>Note:</strong> Amount raised (${formatCurrency(c.amount_raised)}) cannot be edited through this form.
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            `);
                            
                            // Re-initialize datepicker
                            if (typeof flatpickr !== 'undefined') {
                                $('.datepicker').flatpickr({
                                    dateFormat: 'Y-m-d',
                                    allowInput: true
                                });
                            }
                            
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load campaign data') + '</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.error('Response Text:', xhr.responseText);
                        content.html('<div class="alert alert-danger">Failed to load campaign data. Error: ' + status + '. Please check console for details.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT CAMPAIGN
            // ============================================
            $(document).on('click', '#saveEditCampaign', function() {
                var form = $('#editCampaignForm');
                if (form.length) {
                    if (form[0].checkValidity()) {
                        var formData = form.serialize();
                        console.log('Saving form data:', formData);
                        
                        $.ajax({
                            url: window.location.pathname,
                            type: 'POST',
                            data: formData,
                            dataType: 'json',
                            success: function(response) {
                                console.log('Save response:', response);
                                if (response.success) {
                                    showToast('success', response.message || 'Campaign updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update campaign');
                                }
                            },
                            error: function(xhr) {
                                console.error('Save error:', xhr.responseText);
                                showToast('error', 'An error occurred. Please try again.');
                            }
                        });
                    } else {
                        form.addClass('was-validated');
                        showToast('warning', 'Please fill in all required fields.');
                    }
                } else {
                    showToast('error', 'Form not found.');
                }
            });
            
            // ============================================
            // HELPER FUNCTIONS
            // ============================================
            function escapeHtml(text) {
                if (!text) return '';
                var div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }
            
            function formatCurrency(amount) {
                return '$' + parseFloat(amount || 0).toFixed(2);
            }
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