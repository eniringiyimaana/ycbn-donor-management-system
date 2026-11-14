<?php
/**
 * YCBN DMS - Proposal Management
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Proposal (for view/edit modal)
if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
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
    
    if (!hasPermission('proposals_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $proposal = Database::selectOne(
        "SELECT p.*, o.title as opportunity_title, o.funder 
         FROM proposals p 
         LEFT JOIN funding_opportunities o ON p.opportunity_id = o.id 
         WHERE p.id = ?", 
        [$id]
    );
    
    if ($proposal) {
        echo json_encode(['success' => true, 'proposal' => $proposal]);
    } else {
        echo json_encode(['error' => 'Proposal not found']);
    }
    exit;
}

// Handle Update Proposal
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
    
    if (!hasPermission('proposals_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid proposal ID']);
        exit;
    }
    
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'opportunity_id' => !empty($_POST['opportunity_id']) ? (int)$_POST['opportunity_id'] : null,
        'status' => $_POST['status'] ?? 'draft',
        'amount_requested' => !empty($_POST['amount_requested']) ? (float)$_POST['amount_requested'] : null,
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'submission_date' => $_POST['submission_date'] ?: null,
        'notes' => sanitize($_POST['notes'] ?? '')
    ];
    
    // Handle file upload
    if (!empty($_FILES['proposal_document']['tmp_name'])) {
        $upload = secureUpload($_FILES['proposal_document'], UPLOAD_PROPOSALS, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) {
            $data['proposal_document'] = 'proposals/' . basename($upload['path']);
        }
    }
    
    try {
        $setParts = [];
        $params = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        
        Database::execute(
            "UPDATE proposals SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'proposals', $id, 'proposal', ['title' => $data['title']]);
        echo json_encode(['success' => true, 'message' => 'Proposal updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update proposal: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Delete Proposal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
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
    
    if (!hasPermission('proposals_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid proposal ID']);
        exit;
    }
    
    try {
        // Get file path before deleting
        $proposal = Database::selectOne("SELECT proposal_document FROM proposals WHERE id = ?", [$id]);
        if ($proposal && $proposal['proposal_document']) {
            $filePath = UPLOADS_PATH . '/' . $proposal['proposal_document'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        Database::execute("DELETE FROM proposals WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'proposals', $id, 'proposal', []);
        echo json_encode(['success' => true, 'message' => 'Proposal deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete proposal: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('proposals_view');

// Handle Add Proposal form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('proposals_create')) {
    requireCsrfToken();
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'opportunity_id' => !empty($_POST['opportunity_id']) ? (int)$_POST['opportunity_id'] : null,
        'status' => $_POST['status'] ?? 'draft',
        'amount_requested' => !empty($_POST['amount_requested']) ? (float)$_POST['amount_requested'] : null,
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'submission_date' => $_POST['submission_date'] ?: null,
        'notes' => sanitize($_POST['notes'] ?? ''),
        'created_by' => currentUserId()
    ];
    if (!empty($_FILES['proposal_document']['tmp_name'])) {
        $upload = secureUpload($_FILES['proposal_document'], UPLOAD_PROPOSALS, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) $data['proposal_document'] = 'proposals/' . basename($upload['path']);
    }
    try {
        $fields = array_keys($data); $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO proposals (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'proposals', $id, 'proposal', ['title' => $data['title']]);
        setFlash('success', 'Proposal created'); 
        redirect(APP_URL . '/proposals.php');
    } catch (Exception $e) { 
        setFlash('error', 'Failed: ' . $e->getMessage());
        redirect(APP_URL . '/proposals.php');
    }
}

$page = (int)($_GET['page'] ?? 1);
$proposals = Database::paginate(
    "SELECT p.*, o.title as opportunity_title, o.funder 
     FROM proposals p 
     LEFT JOIN funding_opportunities o ON p.opportunity_id = o.id 
     ORDER BY p.created_at DESC", 
    [], 
    $page
);
$opportunities = Database::select("SELECT id, title, funder FROM funding_opportunities WHERE status IN ('researching','applying','submitted') ORDER BY deadline");

$pageTitle = 'Proposals';
$pageActions = hasPermission('proposals_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProposalModal"><i class="bi bi-plus-lg me-2"></i>Create Proposal</button>' : '';
require_once __DIR__ . '/includes/page-start.php';
?>

<style>
/* Fix for Select2 in Modal */
.select2-container--bootstrap-5 .select2-dropdown {
    z-index: 1060 !important;
}
.select2-container {
    z-index: 1060 !important;
}
.select2-dropdown {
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
</style>

<div class="table-container"><div class="table-responsive">
<table class="table datatable">
<thead><tr><th>Title</th><th>Opportunity</th><th>Status</th><th>Amount Requested</th><th>Submission Date</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($proposals['data'] as $p): ?>
<tr>
    <td><?= e($p['title']) ?></td>
    <td><?= e($p['opportunity_title'] ?? 'N/A') ?> <?= $p['funder'] ? '<br><small class="text-muted">'.e($p['funder']).'</small>' : '' ?></td>
    <td><?= statusBadge($p['status']) ?></td>
    <td><?= $p['amount_requested'] ? formatCurrency((float)$p['amount_requested'], $p['currency']) : 'N/A' ?></td>
    <td><?= formatDate($p['submission_date']) ?></td>
    <td>
        <div class="d-flex gap-1">
            <button class="btn-icon view-proposal-btn" data-id="<?= $p['id'] ?>" title="View"><i class="bi bi-eye"></i></button>
            <?php if (hasPermission('proposals_edit')): ?>
            <button class="btn-icon edit-proposal-btn" data-id="<?= $p['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></button>
            <?php endif; ?>
            <?php if (hasPermission('proposals_delete')): ?>
            <button class="btn-icon delete-proposal-btn" data-id="<?= $p['id'] ?>" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($proposals, 'proposals.php'); ?>

<!-- ============================================
     ADD PROPOSAL MODAL
     ============================================ -->
<div class="modal fade" id="addProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Create Proposal</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required></div>
                        <div class="col-md-6">
                            <label class="form-label">Linked Opportunity</label>
                            <select name="opportunity_id" class="form-select select2" style="width:100%;">
                                <option value="">None</option>
                                <?php foreach ($opportunities as $o): ?>
                                <option value="<?= $o['id'] ?>"><?= e(truncate($o['title'], 40)) ?> - <?= e($o['funder']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="draft">Draft</option><option value="submitted">Submitted</option><option value="under_review">Under Review</option><option value="approved">Approved</option><option value="rejected">Rejected</option></select></div>
                        <div class="col-md-4"><label class="form-label">Amount Requested</label><input type="number" name="amount_requested" class="form-control" step="0.01" min="0"></div>
                        <div class="col-md-4"><label class="form-label">Currency</label><select name="currency" class="form-select"><?php foreach (getCurrencies() as $code=>$label): ?><option value="<?= $code ?>" <?= $code==='USD'?'selected':'' ?>><?= $code ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label">Submission Date</label><input type="text" name="submission_date" class="form-control datepicker"></div>
                        <div class="col-md-12"><label class="form-label">Proposal Document</label><input type="file" name="proposal_document" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg"></div>
                        <div class="col-md-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Proposal</button></div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     VIEW PROPOSAL MODAL
     ============================================ -->
<div class="modal fade" id="viewProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proposal Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewProposalContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     EDIT PROPOSAL MODAL
     ============================================ -->
<div class="modal fade" id="editProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Proposal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editProposalContent" style="overflow:visible;">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditProposal">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT
     ============================================ -->
<script>
// Pass PHP variables to JavaScript
var UPLOADS_URL = '<?= e(UPLOADS_URL) ?>';

// Wait for jQuery and DOM to be ready
(function() {
    function init() {
        if (typeof jQuery === 'undefined') {
            setTimeout(init, 100);
            return;
        }
        
        $(document).ready(function() {
            
            // Initialize Select2 with dropdownParent fix for Add Modal
            $('#addProposalModal .select2').each(function() {
                var $this = $(this);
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
            
            // Initialize datepickers
            if (typeof flatpickr !== 'undefined') {
                $('.datepicker').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: true
                });
            }
            
            // ============================================
            // VIEW PROPOSAL
            // ============================================
            $(document).on('click', '.view-proposal-btn', function(e) {
                e.preventDefault();
                var propId = $(this).data('id');
                
                if (!propId) {
                    showToast('error', 'Invalid proposal ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('viewProposalModal'));
                var content = $('#viewProposalContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + propId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.proposal) {
                            var p = response.proposal;
                            
                            content.html(`
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <h5>${escapeHtml(p.title)}</h5>
                                        <p><strong>Status:</strong> ${statusBadge(p.status)}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Linked Opportunity</label>
                                        <p class="fw-medium">${escapeHtml(p.opportunity_title || 'N/A')}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Funder</label>
                                        <p class="fw-medium">${escapeHtml(p.funder || 'N/A')}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Amount Requested</label>
                                        <p class="fw-medium">${p.amount_requested ? formatCurrency(parseFloat(p.amount_requested), p.currency) : 'N/A'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Submission Date</label>
                                        <p class="fw-medium">${p.submission_date ? new Date(p.submission_date).toLocaleDateString() : 'N/A'}</p>
                                    </div>
                                    ${p.proposal_document ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Proposal Document</label>
                                        <p><a href="${UPLOADS_URL}/${p.proposal_document}" target="_blank"><i class="bi bi-file-earmark-pdf me-2"></i>View Document</a></p>
                                    </div>
                                    ` : ''}
                                    ${p.notes ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Notes</label>
                                        <p>${escapeHtml(p.notes)}</p>
                                    </div>
                                    ` : ''}
                                </div>
                            `);
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load proposal data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load proposal data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // EDIT PROPOSAL
            // ============================================
            $(document).on('click', '.edit-proposal-btn', function(e) {
                e.preventDefault();
                var propId = $(this).data('id');
                
                if (!propId) {
                    showToast('error', 'Invalid proposal ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editProposalModal'));
                var content = $('#editProposalContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + propId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.proposal) {
                            var p = response.proposal;
                            
                            var statusOptions = '';
                            var statuses = ['draft', 'submitted', 'under_review', 'approved', 'rejected'];
                            statuses.forEach(function(s) {
                                var selected = p.status === s ? 'selected' : '';
                                var label = s.charAt(0).toUpperCase() + s.slice(1).replace('_', ' ');
                                statusOptions += '<option value="' + s + '" ' + selected + '>' + label + '</option>';
                            });
                            
                            var opportunityOptions = '<option value="">None</option>';
                            <?php foreach ($opportunities as $o): ?>
                                var selected = p.opportunity_id == <?= $o['id'] ?> ? 'selected' : '';
                                opportunityOptions += '<option value="<?= $o['id'] ?>" ' + selected + '><?= e(truncate($o['title'], 40)) ?> - <?= e($o['funder']) ?></option>';
                            <?php endforeach; ?>
                            
                            var currencyOptions = '';
                            <?php foreach (getCurrencies() as $code => $label): ?>
                                var selected = p.currency === '<?= $code ?>' ? 'selected' : '';
                                currencyOptions += '<option value="<?= $code ?>" ' + selected + '><?= $code ?></option>';
                            <?php endforeach; ?>
                            
                            var docHtml = '';
                            if (p.proposal_document) {
                                docHtml = `
                                    <div class="col-md-12">
                                        <div class="alert alert-info" style="background:rgba(59,130,246,0.1);border-color:rgba(59,130,246,0.2);color:var(--text-secondary);">
                                            <i class="bi bi-file-earmark-pdf me-2"></i>
                                            Current Document: <a href="${UPLOADS_URL}/${p.proposal_document}" target="_blank">${p.proposal_document}</a>
                                        </div>
                                        <label class="form-label">Replace Document (Optional)</label>
                                        <input type="file" name="proposal_document" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg">
                                    </div>
                                `;
                            } else {
                                docHtml = `
                                    <div class="col-md-12">
                                        <label class="form-label">Proposal Document</label>
                                        <input type="file" name="proposal_document" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg">
                                    </div>
                                `;
                            }
                            
                            content.html(`
                                <form id="editProposalForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${(typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${p.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Title *</label>
                                            <input type="text" name="title" class="form-control" value="${escapeHtml(p.title)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Linked Opportunity</label>
                                            <select name="opportunity_id" class="form-select select2" style="width:100%;">
                                                ${opportunityOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                ${statusOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Amount Requested</label>
                                            <input type="number" name="amount_requested" class="form-control" step="0.01" min="0" value="${p.amount_requested || ''}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Currency</label>
                                            <select name="currency" class="form-select">
                                                ${currencyOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Submission Date</label>
                                            <input type="text" name="submission_date" class="form-control datepicker" value="${p.submission_date || ''}">
                                        </div>
                                        ${docHtml}
                                        <div class="col-md-12">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" rows="2">${escapeHtml(p.notes || '')}</textarea>
                                        </div>
                                    </div>
                                </form>
                            `);
                            
                            // Re-initialize Select2 for edit modal
                            $('#editProposalModal .select2').each(function() {
                                var $this = $(this);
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
                            
                            // Re-initialize datepicker
                            if (typeof flatpickr !== 'undefined') {
                                $('.datepicker').flatpickr({
                                    dateFormat: 'Y-m-d',
                                    allowInput: true
                                });
                            }
                            
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load proposal data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load proposal data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT PROPOSAL
            // ============================================
            $(document).on('click', '#saveEditProposal', function() {
                var form = $('#editProposalForm');
                if (form.length) {
                    if (form[0].checkValidity()) {
                        var formData = new FormData(form[0]);
                        
                        $.ajax({
                            url: window.location.pathname,
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    showToast('success', response.message || 'Proposal updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update proposal');
                                }
                            },
                            error: function(xhr) {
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
            // DELETE PROPOSAL
            // ============================================
            $(document).on('click', '.delete-proposal-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete proposal "' + name + '"? This action cannot be undone.')) {
                    $.ajax({
                        url: window.location.pathname,
                        type: 'POST',
                        data: {
                            action: 'delete',
                            id: id,
                            csrf_token: (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message || 'Proposal deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete proposal');
                            }
                        },
                        error: function(xhr) {
                            showToast('error', 'An error occurred. Please try again.');
                        }
                    });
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
            
            function formatCurrency(amount, currency) {
                currency = currency || 'USD';
                var symbol = '$';
                if (currency === 'EUR') symbol = '€';
                else if (currency === 'GBP') symbol = '£';
                else if (currency === 'GHS') symbol = 'GH₵';
                else if (currency === 'NGN') symbol = '₦';
                return symbol + parseFloat(amount || 0).toFixed(2);
            }
            
            function statusBadge(status) {
                var classes = {
                    'draft': 'badge-gray',
                    'submitted': 'badge-blue',
                    'under_review': 'badge-purple',
                    'approved': 'badge-green',
                    'rejected': 'badge-red'
                };
                var labels = {
                    'draft': 'Draft',
                    'submitted': 'Submitted',
                    'under_review': 'Under Review',
                    'approved': 'Approved',
                    'rejected': 'Rejected'
                };
                var cls = classes[status] || 'badge-gray';
                var label = labels[status] || status;
                return '<span class="badge ' + cls + '">' + label + '</span>';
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