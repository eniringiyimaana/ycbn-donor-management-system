<?php
/**
 * YCBN DMS - Funding Opportunities
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Opportunity (for view/edit modal)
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
    
    if (!hasPermission('opportunities_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $opportunity = Database::selectOne("SELECT * FROM funding_opportunities WHERE id = ?", [$id]);
    
    if ($opportunity) {
        echo json_encode(['success' => true, 'opportunity' => $opportunity]);
    } else {
        echo json_encode(['error' => 'Opportunity not found']);
    }
    exit;
}

// Handle Update Opportunity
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
    
    if (!hasPermission('opportunities_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid opportunity ID']);
        exit;
    }
    
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'funder' => sanitize($_POST['funder'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'eligibility_criteria' => sanitize($_POST['eligibility_criteria'] ?? ''),
        'min_amount' => !empty($_POST['min_amount']) ? (float)$_POST['min_amount'] : null,
        'max_amount' => !empty($_POST['max_amount']) ? (float)$_POST['max_amount'] : null,
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'deadline' => $_POST['deadline'] ?? date('Y-m-d', strtotime('+30 days')),
        'application_url' => sanitize($_POST['application_url'] ?? ''),
        'documents_required' => sanitize($_POST['documents_required'] ?? ''),
        'status' => $_POST['status'] ?? 'researching',
        'notes' => sanitize($_POST['notes'] ?? '')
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
            "UPDATE funding_opportunities SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'opportunities', $id, 'opportunity', ['title' => $data['title']]);
        echo json_encode(['success' => true, 'message' => 'Opportunity updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update opportunity: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Delete Opportunity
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
    
    if (!hasPermission('opportunities_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid opportunity ID']);
        exit;
    }
    
    try {
        Database::execute("DELETE FROM funding_opportunities WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'opportunities', $id, 'opportunity', []);
        echo json_encode(['success' => true, 'message' => 'Opportunity deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete opportunity: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('opportunities_view');

// Handle Add Opportunity form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('opportunities_create')) {
    requireCsrfToken();
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'funder' => sanitize($_POST['funder'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'eligibility_criteria' => sanitize($_POST['eligibility_criteria'] ?? ''),
        'min_amount' => !empty($_POST['min_amount']) ? (float)$_POST['min_amount'] : null,
        'max_amount' => !empty($_POST['max_amount']) ? (float)$_POST['max_amount'] : null,
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'deadline' => $_POST['deadline'] ?? date('Y-m-d', strtotime('+30 days')),
        'application_url' => sanitize($_POST['application_url'] ?? ''),
        'documents_required' => sanitize($_POST['documents_required'] ?? ''),
        'status' => $_POST['status'] ?? 'researching',
        'notes' => sanitize($_POST['notes'] ?? ''),
        'created_by' => currentUserId()
    ];
    try {
        $fields = array_keys($data); $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO funding_opportunities (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'opportunities', $id, 'opportunity', ['title' => $data['title']]);
        setFlash('success', 'Opportunity registered'); 
        redirect(APP_URL . '/opportunities.php');
    } catch (Exception $e) { 
        setFlash('error', 'Failed: ' . $e->getMessage());
        redirect(APP_URL . '/opportunities.php');
    }
}

$page = (int)($_GET['page'] ?? 1);
$opportunities = Database::paginate("SELECT * FROM funding_opportunities ORDER BY deadline ASC", [], $page);

$pageTitle = 'Funding Opportunities';
$pageActions = hasPermission('opportunities_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOppModal"><i class="bi bi-plus-lg me-2"></i>Add Opportunity</button>' : '';
require_once __DIR__ . '/includes/page-start.php';
?>

<style>
/* Fix for modal */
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
<thead><tr><th>Title</th><th>Funder</th><th>Deadline</th><th>Amount Range</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($opportunities['data'] as $o): 
    $daysUntil = (strtotime($o['deadline']) - time()) / 86400;
    $deadlineClass = $daysUntil < 14 ? 'text-red fw-bold' : ($daysUntil < 30 ? 'text-yellow' : '');
?>
<tr>
    <td><?= e($o['title']) ?></td>
    <td><?= e($o['funder']) ?></td>
    <td class="<?= $deadlineClass ?>"><?= formatDate($o['deadline']) ?></td>
    <td><?= $o['min_amount'] || $o['max_amount'] ? formatCurrency((float)($o['min_amount'] ?? 0)) . ' - ' . formatCurrency((float)($o['max_amount'] ?? 0)) : 'N/A' ?></td>
    <td><?= statusBadge($o['status']) ?></td>
    <td>
        <div class="d-flex gap-1">
            <button class="btn-icon view-opportunity-btn" data-id="<?= $o['id'] ?>" title="View"><i class="bi bi-eye"></i></button>
            <?php if (hasPermission('opportunities_edit')): ?>
            <button class="btn-icon edit-opportunity-btn" data-id="<?= $o['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></button>
            <?php endif; ?>
            <?php if (hasPermission('opportunities_delete')): ?>
            <button class="btn-icon delete-opportunity-btn" data-id="<?= $o['id'] ?>" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($opportunities, 'opportunities.php'); ?>

<!-- ============================================
     ADD OPPORTUNITY MODAL
     ============================================ -->
<div class="modal fade" id="addOppModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Funding Opportunity</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Opportunity Title *</label><input type="text" name="title" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Funder/Organization *</label><input type="text" name="funder" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Deadline *</label><input type="text" name="deadline" class="form-control datepicker" required></div>
                        <div class="col-md-4"><label class="form-label">Min Amount</label><input type="number" name="min_amount" class="form-control" step="0.01" min="0"></div>
                        <div class="col-md-4"><label class="form-label">Max Amount</label><input type="number" name="max_amount" class="form-control" step="0.01" min="0"></div>
                        <div class="col-md-4"><label class="form-label">Currency</label><select name="currency" class="form-select"><?php foreach (getCurrencies() as $code=>$label): ?><option value="<?= $code ?>" <?= $code==='USD'?'selected':'' ?>><?= $code ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label">Application URL</label><input type="url" name="application_url" class="form-control" placeholder="https://"></div>
                        <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="researching">Researching</option><option value="applying">Applying</option><option value="submitted">Submitted</option></select></div>
                        <div class="col-md-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                        <div class="col-md-12"><label class="form-label">Eligibility Criteria</label><textarea name="eligibility_criteria" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-12"><label class="form-label">Documents Required</label><textarea name="documents_required" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Opportunity</button></div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     VIEW OPPORTUNITY MODAL
     ============================================ -->
<div class="modal fade" id="viewOpportunityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Funding Opportunity Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewOpportunityContent">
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
     EDIT OPPORTUNITY MODAL
     ============================================ -->
<div class="modal fade" id="editOpportunityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Funding Opportunity</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editOpportunityContent" style="overflow:visible;">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditOpportunity">Save Changes</button>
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
            
            // Initialize datepickers
            if (typeof flatpickr !== 'undefined') {
                $('.datepicker').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: true
                });
            }
            
            // ============================================
            // VIEW OPPORTUNITY
            // ============================================
            $(document).on('click', '.view-opportunity-btn', function(e) {
                e.preventDefault();
                var oppId = $(this).data('id');
                
                if (!oppId) {
                    showToast('error', 'Invalid opportunity ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('viewOpportunityModal'));
                var content = $('#viewOpportunityContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + oppId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.opportunity) {
                            var o = response.opportunity;
                            var amountRange = 'N/A';
                            if (o.min_amount || o.max_amount) {
                                amountRange = formatCurrency(parseFloat(o.min_amount || 0)) + ' - ' + formatCurrency(parseFloat(o.max_amount || 0));
                            }
                            
                            content.html(`
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <h5>${escapeHtml(o.title)}</h5>
                                        <p><strong>Funder:</strong> ${escapeHtml(o.funder)}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Deadline</label>
                                        <p class="fw-medium">${new Date(o.deadline).toLocaleDateString()}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Status</label>
                                        <p>${statusBadge(o.status)}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Amount Range</label>
                                        <p class="fw-medium">${amountRange}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Currency</label>
                                        <p class="fw-medium">${escapeHtml(o.currency)}</p>
                                    </div>
                                    ${o.application_url ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Application URL</label>
                                        <p><a href="${escapeHtml(o.application_url)}" target="_blank">${escapeHtml(o.application_url)}</a></p>
                                    </div>
                                    ` : ''}
                                    ${o.description ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Description</label>
                                        <p>${escapeHtml(o.description)}</p>
                                    </div>
                                    ` : ''}
                                    ${o.eligibility_criteria ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Eligibility Criteria</label>
                                        <p>${escapeHtml(o.eligibility_criteria)}</p>
                                    </div>
                                    ` : ''}
                                    ${o.documents_required ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Documents Required</label>
                                        <p>${escapeHtml(o.documents_required)}</p>
                                    </div>
                                    ` : ''}
                                    ${o.notes ? `
                                    <div class="col-md-12">
                                        <label class="text-muted small">Notes</label>
                                        <p>${escapeHtml(o.notes)}</p>
                                    </div>
                                    ` : ''}
                                </div>
                            `);
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load opportunity data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load opportunity data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // EDIT OPPORTUNITY
            // ============================================
            $(document).on('click', '.edit-opportunity-btn', function(e) {
                e.preventDefault();
                var oppId = $(this).data('id');
                
                if (!oppId) {
                    showToast('error', 'Invalid opportunity ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editOpportunityModal'));
                var content = $('#editOpportunityContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + oppId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.opportunity) {
                            var o = response.opportunity;
                            
                            var statusOptions = '';
                            var statuses = ['researching', 'applying', 'submitted', 'awarded', 'not_awarded'];
                            statuses.forEach(function(s) {
                                var selected = o.status === s ? 'selected' : '';
                                var label = s.charAt(0).toUpperCase() + s.slice(1).replace('_', ' ');
                                statusOptions += '<option value="' + s + '" ' + selected + '>' + label + '</option>';
                            });
                            
                            var currencyOptions = '';
                            <?php foreach (getCurrencies() as $code => $label): ?>
                                var selected = o.currency === '<?= $code ?>' ? 'selected' : '';
                                currencyOptions += '<option value="<?= $code ?>" ' + selected + '><?= $code ?></option>';
                            <?php endforeach; ?>
                            
                            content.html(`
                                <form id="editOpportunityForm" method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${(typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${o.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Opportunity Title *</label>
                                            <input type="text" name="title" class="form-control" value="${escapeHtml(o.title)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Funder/Organization *</label>
                                            <input type="text" name="funder" class="form-control" value="${escapeHtml(o.funder)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Deadline *</label>
                                            <input type="text" name="deadline" class="form-control datepicker" value="${o.deadline}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Min Amount</label>
                                            <input type="number" name="min_amount" class="form-control" step="0.01" min="0" value="${o.min_amount || ''}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Max Amount</label>
                                            <input type="number" name="max_amount" class="form-control" step="0.01" min="0" value="${o.max_amount || ''}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Currency</label>
                                            <select name="currency" class="form-select">
                                                ${currencyOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Application URL</label>
                                            <input type="url" name="application_url" class="form-control" value="${escapeHtml(o.application_url || '')}" placeholder="https://">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                ${statusOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" rows="3">${escapeHtml(o.description || '')}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Eligibility Criteria</label>
                                            <textarea name="eligibility_criteria" class="form-control" rows="2">${escapeHtml(o.eligibility_criteria || '')}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Documents Required</label>
                                            <textarea name="documents_required" class="form-control" rows="2">${escapeHtml(o.documents_required || '')}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" rows="2">${escapeHtml(o.notes || '')}</textarea>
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
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load opportunity data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load opportunity data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT OPPORTUNITY
            // ============================================
            $(document).on('click', '#saveEditOpportunity', function() {
                var form = $('#editOpportunityForm');
                if (form.length) {
                    if (form[0].checkValidity()) {
                        var formData = form.serialize();
                        
                        $.ajax({
                            url: window.location.pathname,
                            type: 'POST',
                            data: formData,
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    showToast('success', response.message || 'Opportunity updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update opportunity');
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
            // DELETE OPPORTUNITY
            // ============================================
            $(document).on('click', '.delete-opportunity-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete opportunity "' + name + '"? This action cannot be undone.')) {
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
                                showToast('success', response.message || 'Opportunity deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete opportunity');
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
            
            function formatCurrency(amount) {
                return '$' + parseFloat(amount || 0).toFixed(2);
            }
            
            function statusBadge(status) {
                var classes = {
                    'researching': 'badge-blue',
                    'applying': 'badge-purple',
                    'submitted': 'badge-green',
                    'awarded': 'badge-gold',
                    'not_awarded': 'badge-red'
                };
                var labels = {
                    'researching': 'Researching',
                    'applying': 'Applying',
                    'submitted': 'Submitted',
                    'awarded': 'Awarded',
                    'not_awarded': 'Not Awarded'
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