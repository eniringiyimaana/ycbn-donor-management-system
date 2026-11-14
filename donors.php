<?php
/**
 * YCBN DMS - Donor Management
 * List, add, edit donors
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Donor (for edit modal)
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
    
    if (!hasPermission('donors_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $donor = Database::selectOne("SELECT * FROM donors WHERE id = ?", [$id]);
    
    if ($donor) {
        echo json_encode(['success' => true, 'donor' => $donor]);
    } else {
        echo json_encode(['error' => 'Donor not found']);
    }
    exit;
}

// Handle Delete Donor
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
    
    if (!hasPermission('donors_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid donor ID']);
        exit;
    }
    
    try {
        // Soft delete - set is_active to 0
        Database::execute("UPDATE donors SET is_active = 0 WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'donors', $id, 'donor', []);
        echo json_encode(['success' => true, 'message' => 'Donor deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete donor: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Update Donor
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
    
    if (!hasPermission('donors_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid donor ID']);
        exit;
    }
    
    $type = $_POST['donor_type'] ?? 'individual';
    $data = [
        'donor_type' => $type,
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'address' => sanitize($_POST['address'] ?? ''),
        'country' => sanitize($_POST['country'] ?? ''),
        'preferred_communication' => $_POST['preferred_communication'] ?? 'email',
        'notes' => sanitize($_POST['notes'] ?? ''),
        'is_active' => isset($_POST['is_active']) ? 1 : 0
    ];
    
    if ($type === 'individual') {
        $data['first_name'] = sanitize($_POST['first_name'] ?? '');
        $data['last_name'] = sanitize($_POST['last_name'] ?? '');
        $data['gender'] = $_POST['gender'] ?? null;
        $data['date_of_birth'] = $_POST['date_of_birth'] ?: null;
        $data['occupation'] = sanitize($_POST['occupation'] ?? '');
        $data['organization_name'] = null;
        $data['contact_person'] = null;
        $data['position'] = null;
        $data['website'] = null;
    } else {
        $data['organization_name'] = sanitize($_POST['organization_name'] ?? '');
        $data['contact_person'] = sanitize($_POST['contact_person'] ?? '');
        $data['position'] = sanitize($_POST['position'] ?? '');
        $data['website'] = sanitize($_POST['website'] ?? '');
        $data['first_name'] = null;
        $data['last_name'] = null;
        $data['gender'] = null;
        $data['date_of_birth'] = null;
        $data['occupation'] = null;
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
            "UPDATE donors SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'donors', $id, 'donor', ['donor_type' => $type, 'email' => $data['email']]);
        echo json_encode(['success' => true, 'message' => 'Donor updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update donor: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('donors_view');

// Handle Add Donor form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    requireCsrfToken();
    requirePermission('donors_create');
    
    $type = $_POST['donor_type'] ?? 'individual';
    $data = [
        'donor_type' => $type,
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'address' => sanitize($_POST['address'] ?? ''),
        'country' => sanitize($_POST['country'] ?? ''),
        'preferred_communication' => $_POST['preferred_communication'] ?? 'email',
        'notes' => sanitize($_POST['notes'] ?? ''),
        'created_by' => currentUserId()
    ];
    
    if ($type === 'individual') {
        $data['first_name'] = sanitize($_POST['first_name'] ?? '');
        $data['last_name'] = sanitize($_POST['last_name'] ?? '');
        $data['gender'] = $_POST['gender'] ?? null;
        $data['date_of_birth'] = $_POST['date_of_birth'] ?: null;
        $data['occupation'] = sanitize($_POST['occupation'] ?? '');
    } else {
        $data['organization_name'] = sanitize($_POST['organization_name'] ?? '');
        $data['contact_person'] = sanitize($_POST['contact_person'] ?? '');
        $data['position'] = sanitize($_POST['position'] ?? '');
        $data['website'] = sanitize($_POST['website'] ?? '');
    }
    
    try {
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $sql = "INSERT INTO donors (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $id = Database::insert($sql, array_values($data));
        
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'donors', $id, 'donor', ['donor_type' => $type, 'email' => $data['email']]);
        
        setFlash('success', 'Donor created successfully');
        redirect(APP_URL . '/donors.php');
    } catch (Exception $e) {
        setFlash('error', 'Failed to create donor: ' . $e->getMessage());
        redirect(APP_URL . '/donors.php');
    }
}

// Get donors list
$page = (int)($_GET['page'] ?? 1);
$search = sanitize($_GET['search'] ?? '');
$type = sanitize($_GET['type'] ?? '');
$country = sanitize($_GET['country'] ?? '');

$where = ['d.is_active = 1'];
$params = [];

if ($search) {
    $where[] = "(d.first_name LIKE ? OR d.last_name LIKE ? OR d.organization_name LIKE ? OR d.email LIKE ?)";
    $searchParam = "%{$search}%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}
if ($type) {
    $where[] = "d.donor_type = ?";
    $params[] = $type;
}
if ($country) {
    $where[] = "d.country = ?";
    $params[] = $country;
}

$whereClause = implode(' AND ', $where);

$donors = Database::paginate(
    "SELECT d.*, 
            COALESCE(SUM(dn.amount), 0) as total_donated,
            COUNT(dn.id) as donation_count
     FROM donors d
     LEFT JOIN donations dn ON d.id = dn.donor_id AND dn.status = 'verified'
     WHERE {$whereClause}
     GROUP BY d.id
     ORDER BY d.created_at DESC",
    $params, $page
);

$countries = Database::select("SELECT DISTINCT country FROM donors WHERE country IS NOT NULL ORDER BY country");

$pageTitle = 'Donors';
$pageActions = hasPermission('donors_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDonorModal"><i class="bi bi-plus-lg me-2"></i>Add Donor</button>' : '';

require_once __DIR__ . '/includes/page-start.php';
?>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:rgba(255,255,255,0.04);border-color:rgba(255,255,255,0.08);color:var(--text-muted);"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Name, email..." value="<?= e($search) ?>" style="border-left:0;">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="individual" <?= $type === 'individual' ? 'selected' : '' ?>>Individual</option>
                    <option value="organization" <?= $type === 'organization' ? 'selected' : '' ?>>Organization</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Country</label>
                <select name="country" class="form-select">
                    <option value="">All Countries</option>
                    <?php foreach ($countries as $c): ?>
                    <option value="<?= e($c['country']) ?>" <?= $country === $c['country'] ? 'selected' : '' ?>><?= e($c['country']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-2"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Donors Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table datatable" data-page-length="25" id="donorsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name / Organization</th>
                    <th>Type</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <th class="text-end">Total Donated</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donors['data'] as $donor): ?>
                <tr>
                    <td>#<?= $donor['id'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar-sm" style="background-color:<?= e(getAvatarColor($donor['first_name'] . ' ' . $donor['last_name'] . $donor['organization_name'])) ?>;width:28px;height:28px;font-size:11px;">
                                <?= e(getInitials($donor['first_name'] . ' ' . $donor['last_name'] . $donor['organization_name'])) ?>
                            </div>
                            <span><?= e($donor['donor_type'] === 'individual' ? $donor['first_name'] . ' ' . $donor['last_name'] : $donor['organization_name']) ?></span>
                        </div>
                    </td>
                    <td><?= statusBadge($donor['donor_type']) ?></td>
                    <td><?= e($donor['email']) ?></td>
                    <td><?= e($donor['phone'] ?? 'N/A') ?></td>
                    <td><?= e($donor['country'] ?? 'N/A') ?></td>
                    <td class="text-end"><?= formatCurrency((float)$donor['total_donated']) ?></td>
                    <td><?= statusBadge($donor['is_active'] ? 'active' : 'inactive') ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="donor-profile.php?id=<?= $donor['id'] ?>" class="btn-icon" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></a>
                            <?php if (hasPermission('donors_edit')): ?>
                            <button class="btn-icon edit-donor-btn" data-id="<?= $donor['id'] ?>" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button>
                            <?php endif; ?>
                            <?php if (hasPermission('donors_delete')): ?>
                            <button class="btn-icon delete-donor-btn" data-id="<?= $donor['id'] ?>" data-bs-toggle="tooltip" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php 
$baseUrl = 'donors.php?search=' . urlencode($search) . '&type=' . urlencode($type) . '&country=' . urlencode($country);
echo pagination($donors, $baseUrl); 
?>

<!-- Add Donor Modal -->
<div class="modal fade" id="addDonorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Donor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-individual" type="button" onclick="$('#donorType').val('individual')">Individual</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-organization" type="button" onclick="$('#donorType').val('organization')">Organization</button>
                        </li>
                    </ul>
                    <input type="hidden" name="donor_type" id="donorType" value="individual">
                    
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-individual">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                        <option value="prefer_not_say">Prefer not to say</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="text" name="date_of_birth" class="form-control datepicker">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Occupation</label>
                                    <input type="text" name="occupation" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-organization">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Organization Name *</label>
                                    <input type="text" name="organization_name" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contact Person *</label>
                                    <input type="text" name="contact_person" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Position</label>
                                    <input type="text" name="position" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Website</label>
                                    <input type="url" name="website" class="form-control" placeholder="https://">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-3" style="border-color:var(--border-subtle);">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-select">
                                <option value="">Select Country</option>
                                <?php foreach (getCountries() as $code => $name): ?>
                                <option value="<?= e($name) ?>"><?= e($name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Preferred Communication *</label>
                            <select name="preferred_communication" class="form-select" required>
                                <option value="email">Email</option>
                                <option value="phone">Phone</option>
                                <option value="sms">SMS</option>
                                <option value="mail">Mail</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Donor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Donor Modal -->
<div class="modal fade" id="editDonorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Donor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editDonorContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditDonor">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT - All inside DOM ready with jQuery check
     ============================================ -->
<script>
// Single CSRF_TOKEN declaration
var CSRF_TOKEN = '<?= e(generateCsrfToken()) ?>';

// Wait for jQuery and DOM to be ready
(function() {
    function init() {
        if (typeof jQuery === 'undefined') {
            setTimeout(init, 100);
            return;
        }
        
        $(document).ready(function() {
            
            // ============================================
            // DELETE DONOR
            // ============================================
            $(document).on('click', '.delete-donor-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:eq(1)').text().trim();
                
                if (confirm('Are you sure you want to delete donor "' + name + '"? This action cannot be undone.')) {
                    $.ajax({
                        url: window.location.href,
                        type: 'POST',
                        data: {
                            action: 'delete',
                            id: id,
                            csrf_token: CSRF_TOKEN
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message || 'Donor deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete donor');
                            }
                        },
                        error: function(xhr) {
                            showToast('error', 'An error occurred. Please try again.');
                        }
                    });
                }
            });
            
            // ============================================
            // EDIT DONOR - Load data into modal
            // ============================================
            $(document).on('click', '.edit-donor-btn', function(e) {
                e.preventDefault();
                var donorId = $(this).data('id');
                
                if (!donorId) {
                    showToast('error', 'Invalid donor ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editDonorModal'));
                var content = $('#editDonorContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.href + '?action=get&id=' + donorId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.donor) {
                            var d = response.donor;
                            var donorType = d.donor_type || 'individual';
                            var isIndividual = donorType === 'individual';
                            
                            content.html(`
                                <form id="editDonorForm" method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${CSRF_TOKEN}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${d.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Donor Type</label>
                                            <select name="donor_type" class="form-select" id="editDonorType">
                                                <option value="individual" ${isIndividual ? 'selected' : ''}>Individual</option>
                                                <option value="organization" ${!isIndividual ? 'selected' : ''}>Organization</option>
                                            </select>
                                        </div>
                                        
                                        ${isIndividual ? `
                                        <div class="col-md-6">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" name="first_name" class="form-control" value="${escapeHtml(d.first_name || '')}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Last Name *</label>
                                            <input type="text" name="last_name" class="form-control" value="${escapeHtml(d.last_name || '')}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Gender</label>
                                            <select name="gender" class="form-select">
                                                <option value="">Select</option>
                                                <option value="male" ${d.gender === 'male' ? 'selected' : ''}>Male</option>
                                                <option value="female" ${d.gender === 'female' ? 'selected' : ''}>Female</option>
                                                <option value="other" ${d.gender === 'other' ? 'selected' : ''}>Other</option>
                                                <option value="prefer_not_say" ${d.gender === 'prefer_not_say' ? 'selected' : ''}>Prefer not to say</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="text" name="date_of_birth" class="form-control datepicker" value="${d.date_of_birth || ''}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Occupation</label>
                                            <input type="text" name="occupation" class="form-control" value="${escapeHtml(d.occupation || '')}">
                                        </div>
                                        ` : `
                                        <div class="col-md-12">
                                            <label class="form-label">Organization Name *</label>
                                            <input type="text" name="organization_name" class="form-control" value="${escapeHtml(d.organization_name || '')}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Contact Person</label>
                                            <input type="text" name="contact_person" class="form-control" value="${escapeHtml(d.contact_person || '')}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Position</label>
                                            <input type="text" name="position" class="form-control" value="${escapeHtml(d.position || '')}">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Website</label>
                                            <input type="url" name="website" class="form-control" value="${escapeHtml(d.website || '')}" placeholder="https://">
                                        </div>
                                        `}
                                        
                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control" value="${escapeHtml(d.email)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone *</label>
                                            <input type="tel" name="phone" class="form-control" value="${escapeHtml(d.phone || '')}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Country</label>
                                            <select name="country" class="form-select">
                                                <option value="">Select Country</option>
                                                <?php foreach (getCountries() as $code => $name): ?>
                                                <option value="<?= e($name) ?>" ${d.country === '<?= e($name) ?>' ? 'selected' : ''}>${escapeHtml('<?= e($name) ?>')}</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Preferred Communication *</label>
                                            <select name="preferred_communication" class="form-select" required>
                                                <option value="email" ${d.preferred_communication === 'email' ? 'selected' : ''}>Email</option>
                                                <option value="phone" ${d.preferred_communication === 'phone' ? 'selected' : ''}>Phone</option>
                                                <option value="sms" ${d.preferred_communication === 'sms' ? 'selected' : ''}>SMS</option>
                                                <option value="mail" ${d.preferred_communication === 'mail' ? 'selected' : ''}>Mail</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Address</label>
                                            <textarea name="address" class="form-control" rows="2">${escapeHtml(d.address || '')}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" rows="2">${escapeHtml(d.notes || '')}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" ${d.is_active ? 'checked' : ''} id="editDonorActive">
                                                <label class="form-check-label" for="editDonorActive">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            `);
                            
                            // Re-initialize datepicker for the new content
                            if (typeof flatpickr !== 'undefined') {
                                $('.datepicker').flatpickr({
                                    dateFormat: 'Y-m-d',
                                    allowInput: true
                                });
                            }
                            
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load donor data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load donor data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT DONOR
            // ============================================
            $(document).on('click', '#saveEditDonor', function() {
                var form = $('#editDonorForm');
                if (form.length) {
                    if (form[0].checkValidity()) {
                        var formData = form.serialize();
                        $.ajax({
                            url: window.location.href,
                            type: 'POST',
                            data: formData,
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    showToast('success', response.message || 'Donor updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update donor');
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