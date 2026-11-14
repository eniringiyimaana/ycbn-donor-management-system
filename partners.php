<?php
/**
 * YCBN DMS - Partnership Management
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Partner (for edit modal)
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
    
    if (!hasPermission('partners_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $partner = Database::selectOne("SELECT * FROM partnerships WHERE id = ?", [$id]);
    
    if ($partner) {
        echo json_encode(['success' => true, 'partner' => $partner]);
    } else {
        echo json_encode(['error' => 'Partner not found']);
    }
    exit;
}

// Handle Update Partner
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
    
    if (!hasPermission('partners_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid partner ID']);
        exit;
    }
    
    $data = [
        'organization_name' => sanitize($_POST['organization_name'] ?? ''),
        'contact_person' => sanitize($_POST['contact_person'] ?? ''),
        'position' => sanitize($_POST['position'] ?? ''),
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'address' => sanitize($_POST['address'] ?? ''),
        'website' => sanitize($_POST['website'] ?? ''),
        'partnership_type' => $_POST['partnership_type'] ?? 'strategic',
        'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
        'end_date' => $_POST['end_date'] ?: null,
        'status' => $_POST['status'] ?? 'active',
        'notes' => sanitize($_POST['notes'] ?? '')
    ];
    
    // Handle MoU file upload
    if (!empty($_FILES['mou_file']['tmp_name'])) {
        $upload = secureUpload($_FILES['mou_file'], UPLOAD_MOUS, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) {
            $data['mou_file'] = 'mous/' . basename($upload['path']);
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
            "UPDATE partnerships SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'partners', $id, 'partnership', ['name' => $data['organization_name']]);
        echo json_encode(['success' => true, 'message' => 'Partner updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update partner: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Delete Partner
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
    
    if (!hasPermission('partners_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid partner ID']);
        exit;
    }
    
    try {
        Database::execute("DELETE FROM partnerships WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'partners', $id, 'partnership', []);
        echo json_encode(['success' => true, 'message' => 'Partner deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete partner: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('partners_view');

// Handle Add Partner form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('partners_create')) {
    requireCsrfToken();
    $data = [
        'organization_name' => sanitize($_POST['organization_name'] ?? ''),
        'contact_person' => sanitize($_POST['contact_person'] ?? ''),
        'position' => sanitize($_POST['position'] ?? ''),
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'address' => sanitize($_POST['address'] ?? ''),
        'website' => sanitize($_POST['website'] ?? ''),
        'partnership_type' => $_POST['partnership_type'] ?? 'strategic',
        'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
        'end_date' => $_POST['end_date'] ?: null,
        'notes' => sanitize($_POST['notes'] ?? ''),
        'created_by' => currentUserId()
    ];
    if (!empty($_FILES['mou_file']['tmp_name'])) {
        $upload = secureUpload($_FILES['mou_file'], UPLOAD_MOUS, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) $data['mou_file'] = 'mous/' . basename($upload['path']);
    }
    try {
        $fields = array_keys($data); $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO partnerships (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'partners', $id, 'partnership', ['name' => $data['organization_name']]);
        setFlash('success', 'Partner registered successfully'); 
        redirect(APP_URL . '/partners.php');
    } catch (Exception $e) { 
        setFlash('error', 'Failed: ' . $e->getMessage());
        redirect(APP_URL . '/partners.php');
    }
}

$page = (int)($_GET['page'] ?? 1);
$partners = Database::paginate("SELECT p.*, DATEDIFF(p.end_date, CURDATE()) as days_until_expiry FROM partnerships p ORDER BY p.created_at DESC", [], $page);

$pageTitle = 'Partners';
$pageActions = hasPermission('partners_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPartnerModal"><i class="bi bi-plus-lg me-2"></i>Register Partner</button>' : '';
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
<thead><tr><th>Organization</th><th>Contact Person</th><th>Type</th><th>Start Date</th><th>End Date</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($partners['data'] as $p): 
    $expiryBadge = '';
    if ($p['end_date'] && $p['days_until_expiry'] <= 30 && $p['days_until_expiry'] > 0 && $p['status'] === 'active') {
        $expiryBadge = ' <span class="badge badge-orange">' . ceil($p['days_until_expiry']) . 'd left</span>';
    }
?>
<tr>
    <td><?= e($p['organization_name']) ?><?= $expiryBadge ?></td>
    <td><?= e($p['contact_person']) ?></td>
    <td><?= statusBadge($p['partnership_type']) ?></td>
    <td><?= formatDate($p['start_date']) ?></td>
    <td><?= formatDate($p['end_date']) ?></td>
    <td><?= statusBadge($p['status']) ?></td>
    <td>
        <div class="d-flex gap-1">
            <a href="partnership-detail.php?id=<?= $p['id'] ?>" class="btn-icon" title="View"><i class="bi bi-eye"></i></a>
            <?php if (hasPermission('partners_edit')): ?>
            <button class="btn-icon edit-partner-btn" data-id="<?= $p['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></button>
            <?php endif; ?>
            <?php if (hasPermission('partners_delete')): ?>
            <button class="btn-icon delete-partner-btn" data-id="<?= $p['id'] ?>" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($partners, 'partners.php'); ?>

<!-- ============================================
     ADD PARTNER MODAL
     ============================================ -->
<div class="modal fade" id="addPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Register Partner</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Organization Name *</label><input type="text" name="organization_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Contact Person *</label><input type="text" name="contact_person" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Position</label><input type="text" name="position" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Phone *</label><input type="tel" name="phone" class="form-control" required></div>
                        <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-6"><label class="form-label">Website</label><input type="url" name="website" class="form-control" placeholder="https://"></div>
                        <div class="col-md-6"><label class="form-label">Partnership Type *</label><select name="partnership_type" class="form-select"><option value="strategic">Strategic</option><option value="funding">Funding</option><option value="implementation">Implementation</option><option value="advocacy">Advocacy</option><option value="other">Other</option></select></div>
                        <div class="col-md-6"><label class="form-label">Start Date *</label><input type="text" name="start_date" class="form-control datepicker" required></div>
                        <div class="col-md-6"><label class="form-label">End Date</label><input type="text" name="end_date" class="form-control datepicker"></div>
                        <div class="col-md-12"><label class="form-label">MoU Upload</label><input type="file" name="mou_file" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg"></div>
                        <div class="col-md-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Register Partner</button></div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     EDIT PARTNER MODAL
     ============================================ -->
<div class="modal fade" id="editPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Partner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editPartnerContent" style="overflow:visible;">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditPartner">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT
     ============================================ -->
<script>
// Pass PHP constants to JavaScript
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
            // EDIT PARTNER - Load data into modal
            // ============================================
            $(document).on('click', '.edit-partner-btn', function(e) {
                e.preventDefault();
                var partnerId = $(this).data('id');
                
                console.log('Edit button clicked, partner ID:', partnerId);
                
                if (!partnerId) {
                    showToast('error', 'Invalid partner ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editPartnerModal'));
                var content = $('#editPartnerContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + partnerId,
                    type: 'GET',
                    dataType: 'json',
                    timeout: 10000,
                    success: function(response) {
                        console.log('AJAX Success:', response);
                        if (response.success && response.partner) {
                            var p = response.partner;
                            
                            var statusOptions = '';
                            var statuses = ['active', 'expired', 'terminated'];
                            statuses.forEach(function(s) {
                                var selected = p.status === s ? 'selected' : '';
                                statusOptions += '<option value="' + s + '" ' + selected + '>' + s.charAt(0).toUpperCase() + s.slice(1) + '</option>';
                            });
                            
                            var typeOptions = '';
                            var types = ['strategic', 'funding', 'implementation', 'advocacy', 'other'];
                            types.forEach(function(t) {
                                var selected = p.partnership_type === t ? 'selected' : '';
                                typeOptions += '<option value="' + t + '" ' + selected + '>' + t.charAt(0).toUpperCase() + t.slice(1) + '</option>';
                            });
                            
                            // Build MoU section
                            var mouHtml = '';
                            if (p.mou_file) {
                                mouHtml = `
                                    <div class="col-md-12">
                                        <div class="alert alert-info" style="background:rgba(59,130,246,0.1);border-color:rgba(59,130,246,0.2);color:var(--text-secondary);">
                                            <i class="bi bi-file-earmark-pdf me-2"></i>
                                            Current MoU: <a href="${UPLOADS_URL}/${p.mou_file}" target="_blank">${p.mou_file}</a>
                                        </div>
                                        <label class="form-label">Replace MoU (Optional)</label>
                                        <input type="file" name="mou_file" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg">
                                    </div>
                                `;
                            } else {
                                mouHtml = `
                                    <div class="col-md-12">
                                        <label class="form-label">Upload MoU</label>
                                        <input type="file" name="mou_file" class="form-control" accept=".pdf,.doc,.docx,.png,.jpg">
                                    </div>
                                `;
                            }
                            
                            content.html(`
                                <form id="editPartnerForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${(typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${p.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Organization Name *</label>
                                            <input type="text" name="organization_name" class="form-control" value="${escapeHtml(p.organization_name)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Contact Person *</label>
                                            <input type="text" name="contact_person" class="form-control" value="${escapeHtml(p.contact_person)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Position</label>
                                            <input type="text" name="position" class="form-control" value="${escapeHtml(p.position || '')}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control" value="${escapeHtml(p.email)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone *</label>
                                            <input type="tel" name="phone" class="form-control" value="${escapeHtml(p.phone || '')}" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Address</label>
                                            <textarea name="address" class="form-control" rows="2">${escapeHtml(p.address || '')}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Website</label>
                                            <input type="url" name="website" class="form-control" value="${escapeHtml(p.website || '')}" placeholder="https://">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Partnership Type *</label>
                                            <select name="partnership_type" class="form-select" required>
                                                ${typeOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Start Date *</label>
                                            <input type="text" name="start_date" class="form-control datepicker" value="${p.start_date}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">End Date</label>
                                            <input type="text" name="end_date" class="form-control datepicker" value="${p.end_date || ''}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                ${statusOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" rows="2">${escapeHtml(p.notes || '')}</textarea>
                                        </div>
                                        ${mouHtml}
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
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load partner data') + '</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.error('Response Text:', xhr.responseText);
                        content.html('<div class="alert alert-danger">Failed to load partner data. Error: ' + status + '</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT PARTNER
            // ============================================
            $(document).on('click', '#saveEditPartner', function() {
                var form = $('#editPartnerForm');
                if (form.length) {
                    if (form[0].checkValidity()) {
                        // For file upload, we need to use FormData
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
                                    showToast('success', response.message || 'Partner updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update partner');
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
            // DELETE PARTNER
            // ============================================
            $(document).on('click', '.delete-partner-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete partner "' + name + '"? This action cannot be undone.')) {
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
                                showToast('success', response.message || 'Partner deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete partner');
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