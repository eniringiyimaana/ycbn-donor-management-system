<?php
/**
 * YCBN DMS - Grant Management
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Grant (for edit modal)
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
    
    if (!hasPermission('grants_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $grant = Database::selectOne("SELECT * FROM grants WHERE id = ?", [$id]);
    
    if ($grant) {
        echo json_encode(['success' => true, 'grant' => $grant]);
    } else {
        echo json_encode(['error' => 'Grant not found']);
    }
    exit;
}

// Handle Update Grant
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
    
    if (!hasPermission('grants_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid grant ID']);
        exit;
    }
    
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'funder' => sanitize($_POST['funder'] ?? ''),
        'amount' => (float)($_POST['amount'] ?? 0),
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'grant_type' => $_POST['grant_type'] ?? 'restricted',
        'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
        'end_date' => $_POST['end_date'] ?? date('Y-m-d', strtotime('+1 year')),
        'reporting_frequency' => $_POST['reporting_frequency'] ?: null,
        'next_reporting_deadline' => $_POST['next_reporting_deadline'] ?: null,
        'description' => sanitize($_POST['description'] ?? ''),
        'status' => $_POST['status'] ?? 'active'
    ];
    
    // Handle file upload
    if (!empty($_FILES['grant_agreement']['tmp_name'])) {
        $upload = secureUpload($_FILES['grant_agreement'], UPLOAD_AGREEMENTS, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) {
            $data['grant_agreement'] = 'agreements/' . basename($upload['path']);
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
            "UPDATE grants SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'grants', $id, 'grant', ['title' => $data['title']]);
        echo json_encode(['success' => true, 'message' => 'Grant updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update grant: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Delete Grant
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
    
    if (!hasPermission('grants_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid grant ID']);
        exit;
    }
    
    try {
        // Get file path before deleting
        $grant = Database::selectOne("SELECT grant_agreement FROM grants WHERE id = ?", [$id]);
        if ($grant && $grant['grant_agreement']) {
            $filePath = UPLOADS_PATH . '/' . $grant['grant_agreement'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        Database::execute("DELETE FROM grants WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'grants', $id, 'grant', []);
        echo json_encode(['success' => true, 'message' => 'Grant deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete grant: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('grants_view');

// Handle Add Grant form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('grants_create')) {
    requireCsrfToken();
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'funder' => sanitize($_POST['funder'] ?? ''),
        'amount' => (float)($_POST['amount'] ?? 0),
        'currency' => sanitize($_POST['currency'] ?? 'USD'),
        'grant_type' => $_POST['grant_type'] ?? 'restricted',
        'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
        'end_date' => $_POST['end_date'] ?? date('Y-m-d', strtotime('+1 year')),
        'reporting_frequency' => $_POST['reporting_frequency'] ?: null,
        'next_reporting_deadline' => $_POST['next_reporting_deadline'] ?: null,
        'description' => sanitize($_POST['description'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
        'created_by' => currentUserId()
    ];
    if (!empty($_FILES['grant_agreement']['tmp_name'])) {
        $upload = secureUpload($_FILES['grant_agreement'], UPLOAD_AGREEMENTS, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) $data['grant_agreement'] = 'agreements/' . basename($upload['path']);
    }
    try {
        $fields = array_keys($data); $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO grants (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'grants', $id, 'grant', ['title' => $data['title']]);
        setFlash('success', 'Grant registered'); 
        redirect(APP_URL . '/grants.php');
    } catch (Exception $e) { 
        setFlash('error', 'Failed: ' . $e->getMessage());
        redirect(APP_URL . '/grants.php');
    }
}

$page = (int)($_GET['page'] ?? 1);
$grants = Database::paginate(
    "SELECT g.*, DATEDIFF(g.next_reporting_deadline, CURDATE()) as days_to_deadline 
     FROM grants g 
     ORDER BY g.created_at DESC", 
    [], 
    $page
);

$pageTitle = 'Grants';
$pageActions = hasPermission('grants_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGrantModal"><i class="bi bi-plus-lg me-2"></i>Register Grant</button>' : '';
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
<thead><tr><th>Grant Title</th><th>Funder</th><th>Amount</th><th>Period</th><th>Next Report</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($grants['data'] as $g): 
    $deadlineClass = '';
    if ($g['next_reporting_deadline'] && $g['days_to_deadline'] <= 7 && $g['days_to_deadline'] > 0) $deadlineClass = 'text-red fw-bold';
    elseif ($g['next_reporting_deadline'] && $g['days_to_deadline'] <= 30) $deadlineClass = 'text-yellow';
?>
<tr>
    <td><?= e($g['title']) ?></td>
    <td><?= e($g['funder']) ?></td>
    <td><?= formatCurrency((float)$g['amount'], $g['currency']) ?></td>
    <td><?= formatDate($g['start_date']) ?> - <?= formatDate($g['end_date']) ?></td>
    <td class="<?= $deadlineClass ?>"><?= $g['next_reporting_deadline'] ? formatDate($g['next_reporting_deadline']) . ' (' . ceil($g['days_to_deadline']) . 'd)' : 'N/A' ?></td>
    <td><?= statusBadge($g['status']) ?></td>
    <td>
        <div class="d-flex gap-1">
            <a href="grant-detail.php?id=<?= $g['id'] ?>" class="btn-icon" title="View"><i class="bi bi-eye"></i></a>
            <?php if (hasPermission('grants_edit')): ?>
            <button class="btn-icon edit-grant-btn" data-id="<?= $g['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></button>
            <?php endif; ?>
            <?php if (hasPermission('grants_delete')): ?>
            <button class="btn-icon delete-grant-btn" data-id="<?= $g['id'] ?>" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($grants, 'grants.php'); ?>

<!-- ============================================
     ADD GRANT MODAL
     ============================================ -->
<div class="modal fade" id="addGrantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Register Grant</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Grant Title *</label><input type="text" name="title" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Funder *</label><input type="text" name="funder" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Amount *</label><input type="number" name="amount" class="form-control" step="0.01" min="0" required></div>
                        <div class="col-md-3"><label class="form-label">Currency</label><select name="currency" class="form-select"><?php foreach (getCurrencies() as $code=>$label): ?><option value="<?= $code ?>" <?= $code==='USD'?'selected':'' ?>><?= $code ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label">Grant Type *</label><select name="grant_type" class="form-select"><option value="restricted">Restricted</option><option value="unrestricted">Unrestricted</option><option value="project_specific">Project Specific</option></select></div>
                        <div class="col-md-4"><label class="form-label">Start Date *</label><input type="text" name="start_date" class="form-control datepicker" required></div>
                        <div class="col-md-4"><label class="form-label">End Date *</label><input type="text" name="end_date" class="form-control datepicker" required></div>
                        <div class="col-md-6"><label class="form-label">Reporting Frequency</label><select name="reporting_frequency" class="form-select"><option value="">None</option><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="bi_annual">Bi-Annual</option><option value="annual">Annual</option></select></div>
                        <div class="col-md-6"><label class="form-label">Next Reporting Deadline</label><input type="text" name="next_reporting_deadline" class="form-control datepicker"></div>
                        <div class="col-md-12"><label class="form-label">Grant Agreement</label><input type="file" name="grant_agreement" class="form-control" accept=".pdf,.doc,.docx"></div>
                        <div class="col-md-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Register Grant</button></div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     EDIT GRANT MODAL
     ============================================ -->
<div class="modal fade" id="editGrantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Grant</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editGrantContent" style="overflow:visible;">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditGrant">Save Changes</button>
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
            
            // Initialize datepickers
            if (typeof flatpickr !== 'undefined') {
                $('.datepicker').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: true
                });
            }
            
            // ============================================
            // EDIT GRANT - Load data into modal
            // ============================================
            $(document).on('click', '.edit-grant-btn', function(e) {
                e.preventDefault();
                var grantId = $(this).data('id');
                
                if (!grantId) {
                    showToast('error', 'Invalid grant ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editGrantModal'));
                var content = $('#editGrantContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + grantId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.grant) {
                            var g = response.grant;
                            
                            // Build status options
                            var statusOptions = '';
                            var statuses = ['active', 'completed', 'suspended', 'closed'];
                            statuses.forEach(function(s) {
                                var selected = g.status === s ? 'selected' : '';
                                var label = s.charAt(0).toUpperCase() + s.slice(1);
                                statusOptions += '<option value="' + s + '" ' + selected + '>' + label + '</option>';
                            });
                            
                            // Build grant type options
                            var typeOptions = '';
                            var types = ['restricted', 'unrestricted', 'project_specific'];
                            types.forEach(function(t) {
                                var selected = g.grant_type === t ? 'selected' : '';
                                var label = t.charAt(0).toUpperCase() + t.slice(1).replace('_', ' ');
                                typeOptions += '<option value="' + t + '" ' + selected + '>' + label + '</option>';
                            });
                            
                            // Build currency options
                            var currencyOptions = '';
                            <?php foreach (getCurrencies() as $code => $label): ?>
                                var selected = g.currency === '<?= $code ?>' ? 'selected' : '';
                                currencyOptions += '<option value="<?= $code ?>" ' + selected + '><?= $code ?></option>';
                            <?php endforeach; ?>
                            
                            // Build reporting frequency options
                            var freqOptions = '';
                            var freqs = ['', 'monthly', 'quarterly', 'bi_annual', 'annual'];
                            var freqLabels = {'': 'None', 'monthly': 'Monthly', 'quarterly': 'Quarterly', 'bi_annual': 'Bi-Annual', 'annual': 'Annual'};
                            freqs.forEach(function(f) {
                                var selected = g.reporting_frequency === f ? 'selected' : '';
                                freqOptions += '<option value="' + f + '" ' + selected + '>' + (freqLabels[f] || f) + '</option>';
                            });
                            
                            // Build agreement file section
                            var agreementHtml = '';
                            if (g.grant_agreement) {
                                agreementHtml = `
                                    <div class="col-md-12">
                                        <div class="alert alert-info" style="background:rgba(59,130,246,0.1);border-color:rgba(59,130,246,0.2);color:var(--text-secondary);">
                                            <i class="bi bi-file-earmark-pdf me-2"></i>
                                            Current Agreement: <a href="${UPLOADS_URL}/${g.grant_agreement}" target="_blank">${g.grant_agreement}</a>
                                        </div>
                                        <label class="form-label">Replace Agreement (Optional)</label>
                                        <input type="file" name="grant_agreement" class="form-control" accept=".pdf,.doc,.docx">
                                    </div>
                                `;
                            } else {
                                agreementHtml = `
                                    <div class="col-md-12">
                                        <label class="form-label">Grant Agreement</label>
                                        <input type="file" name="grant_agreement" class="form-control" accept=".pdf,.doc,.docx">
                                    </div>
                                `;
                            }
                            
                            content.html(`
                                <form id="editGrantForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${(typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${g.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Grant Title *</label>
                                            <input type="text" name="title" class="form-control" value="${escapeHtml(g.title)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Funder *</label>
                                            <input type="text" name="funder" class="form-control" value="${escapeHtml(g.funder)}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Amount *</label>
                                            <input type="number" name="amount" class="form-control" step="0.01" min="0" value="${g.amount}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Currency</label>
                                            <select name="currency" class="form-select">
                                                ${currencyOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Grant Type *</label>
                                            <select name="grant_type" class="form-select" required>
                                                ${typeOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Start Date *</label>
                                            <input type="text" name="start_date" class="form-control datepicker" value="${g.start_date}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">End Date *</label>
                                            <input type="text" name="end_date" class="form-control datepicker" value="${g.end_date}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Reporting Frequency</label>
                                            <select name="reporting_frequency" class="form-select">
                                                ${freqOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Next Reporting Deadline</label>
                                            <input type="text" name="next_reporting_deadline" class="form-control datepicker" value="${g.next_reporting_deadline || ''}">
                                        </div>
                                        ${agreementHtml}
                                        <div class="col-md-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" rows="3">${escapeHtml(g.description || '')}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                ${statusOptions}
                                            </select>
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
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load grant data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load grant data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT GRANT
            // ============================================
            $(document).on('click', '#saveEditGrant', function() {
                var form = $('#editGrantForm');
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
                                    showToast('success', response.message || 'Grant updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update grant');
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
            // DELETE GRANT
            // ============================================
            $(document).on('click', '.delete-grant-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete grant "' + name + '"? This action cannot be undone.')) {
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
                                showToast('success', response.message || 'Grant deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete grant');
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