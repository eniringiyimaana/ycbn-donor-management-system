<?php
/**
 * YCBN DMS - User Management
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get User (for view/edit modal)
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
    
    if (!hasPermission('users_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $user = Database::selectOne("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?", [$id]);
    
    if ($user) {
        unset($user['password_hash']);
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        echo json_encode(['error' => 'User not found']);
    }
    exit;
}

// Handle Delete User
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
    
    if (!hasPermission('users_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['user_id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid user ID']);
        exit;
    }
    if ($id == currentUserId()) { 
        echo json_encode(['error' => 'You cannot delete your own account']);
        exit;
    }
    
    try {
        Database::execute("DELETE FROM users WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'users', $id, 'user', []);
        echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete user: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('users_view');

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add' && hasPermission('users_create')) {
    requireCsrfToken();
    $data = [
        'full_name' => sanitize($_POST['full_name'] ?? ''),
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'password_hash' => hashPassword($_POST['password'] ?? 'Admin@123'),
        'role_id' => (int)($_POST['role_id'] ?? 3),
        'is_active' => isset($_POST['is_active']) ? 1 : 0
    ];
    try {
        $fields = array_keys($data); 
        $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO users (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'users', $id, 'user', ['name' => $data['full_name']]);
        setFlash('success', 'User created successfully');
        redirect(APP_URL . '/users.php');
    } catch (Exception $e) { 
        setFlash('error', 'Failed to create user: ' . $e->getMessage());
        redirect(APP_URL . '/users.php');
    }
}

// Handle Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit' && hasPermission('users_edit')) {
    requireCsrfToken();
    $id = (int)($_POST['user_id'] ?? 0);
    if (!$id) { setFlash('error', 'Invalid user ID'); redirect(APP_URL . '/users.php'); }
    
    $data = [
        'full_name' => sanitize($_POST['full_name'] ?? ''),
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'role_id' => (int)($_POST['role_id'] ?? 3),
        'is_active' => isset($_POST['is_active']) ? 1 : 0
    ];
    
    if (!empty($_POST['password'])) {
        $data['password_hash'] = hashPassword($_POST['password']);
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
            "UPDATE users SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'update', 'users', $id, 'user', ['name' => $data['full_name']]);
        setFlash('success', 'User updated successfully');
    } catch (Exception $e) { 
        setFlash('error', 'Failed to update user: ' . $e->getMessage());
    }
    redirect(APP_URL . '/users.php');
}

$page = (int)($_GET['page'] ?? 1);
$users = Database::paginate(
    "SELECT u.*, r.name as role_name, 
     (SELECT COUNT(*) FROM login_history WHERE user_id = u.id AND action = 'login') as login_count 
     FROM users u 
     JOIN roles r ON u.role_id = r.id 
     ORDER BY u.created_at DESC", 
    [], 
    $page
);
$roles = getRoles();

$pageTitle = 'Users';
$pageActions = hasPermission('users_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="bi bi-plus-lg me-2"></i>Add User</button>' : '';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="table-container">
    <div class="table-responsive">
        <table class="table datatable" id="usersTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users['data'] as $u): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar-sm" style="background-color:<?= e(getAvatarColor($u['full_name'])) ?>;width:28px;height:28px;font-size:11px;">
                                <?= e(getInitials($u['full_name'])) ?>
                            </div>
                            <?= e($u['full_name']) ?>
                        </div>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge badge-purple"><?= e($u['role_name']) ?></span></td>
                    <td><?= statusBadge($u['is_active'] ? 'active' : 'inactive') ?></td>
                    <td><?= $u['last_login'] ? timeAgo($u['last_login']) : '<span class="text-muted">Never</span>' ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn-icon view-user-btn" data-id="<?= $u['id'] ?>" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <?php if (hasPermission('users_edit')): ?>
                            <button class="btn-icon edit-user-btn" data-id="<?= $u['id'] ?>" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php endif; ?>
                            <?php if (hasPermission('users_delete') && $u['id'] != currentUserId()): ?>
                            <button class="btn-icon delete-user-btn" data-id="<?= $u['id'] ?>" title="Delete" style="color:var(--danger)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php echo pagination($users, 'users.php'); ?>

<!-- ============================================
     ADD USER MODAL
     ============================================ -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role *</label>
                            <select name="role_id" class="form-select" required>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= $r['id'] ?>"><?= e($r['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Default: Admin@123">
                            <small class="text-muted">Leave blank to use default: Admin@123</small>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="userActive">
                                <label class="form-check-label" for="userActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     VIEW USER MODAL
     ============================================ -->
<div class="modal fade" id="viewUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewUserContent">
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
     EDIT USER MODAL
     ============================================ -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editUserContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditUser">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT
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
            // VIEW USER
            // ============================================
            $(document).on('click', '.view-user-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var userId = $(this).data('id');
                
                if (!userId) {
                    showToast('error', 'Invalid user ID');
                    return;
                }
                
                var modalElement = document.getElementById('viewUserModal');
                var modal = new bootstrap.Modal(modalElement);
                var content = $('#viewUserContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: 'users.php?action=get&id=' + userId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.user) {
                            var u = response.user;
                            var statusHtml = u.is_active ? 
                                '<span class="badge badge-green">Active</span>' : 
                                '<span class="badge badge-red">Inactive</span>';
                            
                            content.html(`
                                <div class="text-center mb-4">
                                    <div class="user-avatar-lg" style="width:80px;height:80px;border-radius:50%;background-color:${getAvatarColor(u.full_name)};display:flex;align-items:center;justify-content:center;font-size:32px;color:#fff;font-weight:600;margin:0 auto;">
                                        ${getInitials(u.full_name)}
                                    </div>
                                    <h5 class="mt-3">${escapeHtml(u.full_name)}</h5>
                                    <span class="badge badge-purple">${escapeHtml(u.role_name)}</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="text-muted small">Email</label>
                                        <p class="fw-medium">${escapeHtml(u.email)}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Phone</label>
                                        <p class="fw-medium">${escapeHtml(u.phone || 'N/A')}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Status</label>
                                        <p>${statusHtml}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Login Count</label>
                                        <p class="fw-medium">${u.login_count || 0} times</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Last Login</label>
                                        <p class="fw-medium">${u.last_login ? new Date(u.last_login).toLocaleString() : 'Never'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Created At</label>
                                        <p class="fw-medium">${new Date(u.created_at).toLocaleString()}</p>
                                    </div>
                                </div>
                            `);
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load user data') + '</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        content.html('<div class="alert alert-danger">Failed to load user data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // EDIT USER
            // ============================================
            $(document).on('click', '.edit-user-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var userId = $(this).data('id');
                
                if (!userId) {
                    showToast('error', 'Invalid user ID');
                    return;
                }
                
                var modalElement = document.getElementById('editUserModal');
                var modal = new bootstrap.Modal(modalElement);
                var content = $('#editUserContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: 'users.php?action=get&id=' + userId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.user) {
                            var u = response.user;
                            var checked = u.is_active ? 'checked' : '';
                            
                            var roleOptions = '';
                            <?php foreach ($roles as $r): ?>
                                roleOptions += '<option value="<?= $r['id'] ?>" ' + (u.role_id == <?= $r['id'] ?> ? 'selected' : '') + '><?= e($r['name']) ?></option>';
                            <?php endforeach; ?>
                            
                            content.html(`
                                <form id="editUserForm" method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${CSRF_TOKEN}">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="user_id" value="${u.id}">
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Full Name *</label>
                                            <input type="text" name="full_name" class="form-control" value="${escapeHtml(u.full_name)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control" value="${escapeHtml(u.email)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone</label>
                                            <input type="tel" name="phone" class="form-control" value="${escapeHtml(u.phone || '')}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Role *</label>
                                            <select name="role_id" class="form-select" required>
                                                ${roleOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">New Password</label>
                                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                                            <small class="text-muted">Only fill this to change the password</small>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" ${checked} id="editUserActive">
                                                <label class="form-check-label" for="editUserActive">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            `);
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load user data') + '</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        content.html('<div class="alert alert-danger">Failed to load user data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT USER
            // ============================================
            $(document).on('click', '#saveEditUser', function() {
                var form = $('#editUserForm');
                if (form.length) {
                    form.submit();
                } else {
                    showToast('error', 'Form not found.');
                }
            });
            
            // ============================================
            // DELETE USER
            // ============================================
            $(document).on('click', '.delete-user-btn', function() {
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete user "' + name + '"? This action cannot be undone.')) {
                    $.post('users.php', {
                        action: 'delete',
                        user_id: id,
                        csrf_token: CSRF_TOKEN
                    }, function(response) {
                        if (response.success) {
                            showToast('success', response.message || 'User deleted');
                            setTimeout(function() { location.reload(); }, 1500);
                        } else {
                            showToast('error', response.error || 'Failed to delete');
                        }
                    }, 'json').fail(function() {
                        showToast('error', 'An error occurred.');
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
            
            function getInitials(name) {
                if (!name) return '?';
                var parts = name.trim().split(' ');
                if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
                return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
            }
            
            function getAvatarColor(name) {
                if (!name) return '#666';
                var colors = ['#c5a059', '#4ade80', '#60a5fa', '#f472b6', '#a78bfa', '#fb923c', '#2dd4bf', '#f87171'];
                var hash = 0;
                for (var i = 0; i < name.length; i++) {
                    hash = (hash << 5) - hash + name.charCodeAt(i);
                    hash = hash & hash;
                }
                return colors[Math.abs(hash) % colors.length];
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

<style>
.user-avatar-lg {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #fff;
    font-weight: 600;
    margin: 0 auto;
}
</style>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>