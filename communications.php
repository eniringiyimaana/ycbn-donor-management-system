<?php
/**
 * YCBN DMS - Communication Management
 * Internal & External Communications
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Communication (for view modal)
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
    
    if (!hasPermission('communications_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    
    // Get communication
    $comm = Database::selectOne(
        "SELECT c.*, u.full_name as sender_name 
         FROM communications c 
         LEFT JOIN users u ON c.created_by = u.id 
         WHERE c.id = ?", 
        [$id]
    );
    
    if (!$comm) {
        echo json_encode(['error' => 'Communication not found']);
        exit;
    }
    
    // Get recipient count
    $recipientCount = Database::count('communication_recipients', 'communication_id = ?', [$id]);
    $comm['recipient_count'] = $recipientCount;
    
    // Check if current user has read this
    $isRead = Database::count(
        'communication_recipients', 
        'communication_id = ? AND recipient_id = ? AND recipient_type = ? AND is_read = 1',
        [$id, currentUserId(), 'user']
    );
    $comm['is_read_by_current_user'] = $isRead > 0;
    
    // Get recipients
    try {
        if ($comm['communication_scope'] === 'internal') {
            $comm['recipients'] = Database::select(
                "SELECT cr.*, u.full_name, u.email, u.role_id, r.name as role_name
                 FROM communication_recipients cr
                 LEFT JOIN users u ON cr.recipient_id = u.id
                 LEFT JOIN roles r ON u.role_id = r.id
                 WHERE cr.communication_id = ? AND cr.recipient_type = 'user'",
                [$id]
            );
        } else {
            $comm['recipients'] = Database::select(
                "SELECT cr.*, 
                    CONCAT(COALESCE(d.first_name,''),' ',COALESCE(d.last_name,''),COALESCE(d.organization_name,'')) as recipient_name,
                    d.email,
                    d.donor_type
                 FROM communication_recipients cr
                 LEFT JOIN donors d ON cr.recipient_id = d.id
                 WHERE cr.communication_id = ? AND cr.recipient_type = 'donor'",
                [$id]
            );
        }
    } catch (Exception $e) {
        $comm['recipients'] = [];
    }
    
    echo json_encode(['success' => true, 'communication' => $comm]);
    exit;
}

// Handle Delete Communication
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
    
    if (!hasPermission('communications_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid communication ID']);
        exit;
    }
    
    try {
        // Delete recipients first
        Database::execute("DELETE FROM communication_recipients WHERE communication_id = ?", [$id]);
        Database::execute("DELETE FROM communications WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'communications', $id, 'communication', []);
        echo json_encode(['success' => true, 'message' => 'Communication deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete communication: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Mark as Read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_read') {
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
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid communication ID']);
        exit;
    }
    
    try {
        $result = Database::execute(
            "UPDATE communication_recipients SET is_read = 1, read_at = NOW() 
             WHERE communication_id = ? AND recipient_id = ? AND recipient_type = 'user'",
            [$id, currentUserId()]
        );
        echo json_encode(['success' => true, 'message' => 'Marked as read', 'affected' => $result]);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to mark as read: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('communications_view');

// Handle Send Communication form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('communications_send')) {
    requireCsrfToken();
    
    $scope = $_POST['communication_scope'] ?? 'external';
    $recipientType = $_POST['recipient_type'] ?? 'all';
    
    // Base data
    $data = [
        'subject' => sanitize($_POST['subject'] ?? ''),
        'communication_type' => $_POST['communication_type'] ?? 'general',
        'communication_scope' => $scope,
        'recipient_type' => $recipientType,
        'recipient_group' => $recipientType === 'group' ? sanitize($_POST['recipient_group'] ?? '') : null,
        'content' => $_POST['content'] ?? '',
        'status' => 'sent',
        'sent_at' => date('Y-m-d H:i:s'),
        'created_by' => currentUserId()
    ];
    
    try {
        Database::beginTransaction();
        
        // Insert communication
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO communications (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        
        // Insert recipients
        $recipients = [];
        
        if ($scope === 'internal') {
            if ($recipientType === 'all') {
                $recipients = Database::select("SELECT id FROM users WHERE is_active = 1");
            } elseif ($recipientType === 'single' && !empty($_POST['recipient_ids'])) {
                $ids = [];
                foreach ((array)$_POST['recipient_ids'] as $val) {
                    if (strpos($val, 'user_') === 0) {
                        $ids[] = (int)substr($val, 5);
                    }
                }
                if (!empty($ids)) {
                    $recipients = Database::select("SELECT id FROM users WHERE id IN (" . implode(',', $ids) . ")");
                }
            } elseif ($recipientType === 'group' && !empty($_POST['recipient_group'])) {
                $group = $_POST['recipient_group'];
                if ($group === 'admins') {
                    $recipients = Database::select("SELECT id FROM users WHERE role_id IN (1,2) AND is_active = 1");
                } elseif ($group === 'staff') {
                    $recipients = Database::select("SELECT id FROM users WHERE role_id NOT IN (1) AND is_active = 1");
                } else {
                    $recipients = Database::select("SELECT id FROM users WHERE role_id = ? AND is_active = 1", [$group]);
                }
            }
            
            foreach ($recipients as $recipient) {
                Database::execute(
                    "INSERT INTO communication_recipients (communication_id, recipient_id, recipient_type) VALUES (?, ?, 'user')",
                    [$id, $recipient['id']]
                );
            }
        } else {
            if ($recipientType === 'all') {
                $recipients = Database::select("SELECT id FROM donors WHERE is_active = 1");
            } elseif ($recipientType === 'single' && !empty($_POST['recipient_ids'])) {
                $ids = [];
                foreach ((array)$_POST['recipient_ids'] as $val) {
                    if (strpos($val, 'donor_') === 0) {
                        $ids[] = (int)substr($val, 6);
                    }
                }
                if (!empty($ids)) {
                    $recipients = Database::select("SELECT id FROM donors WHERE id IN (" . implode(',', $ids) . ")");
                }
            } elseif ($recipientType === 'group' && !empty($_POST['recipient_group'])) {
                $group = $_POST['recipient_group'];
                if ($group === 'active_donors') {
                    $recipients = Database::select("SELECT id FROM donors WHERE is_active = 1 AND id IN (SELECT DISTINCT donor_id FROM donations WHERE status = 'verified' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH))");
                } elseif ($group === 'major_donors') {
                    $recipients = Database::select("SELECT id FROM donors WHERE is_active = 1 AND id IN (SELECT donor_id FROM donations WHERE status = 'verified' GROUP BY donor_id HAVING SUM(amount) >= 1000)");
                } elseif ($group === 'new_donors') {
                    $recipients = Database::select("SELECT id FROM donors WHERE is_active = 1 AND created_at >= DATE_SUB(NOW(), INTERVAL 3 MONTH)");
                } elseif ($group === 'lapsed_donors') {
                    $recipients = Database::select("SELECT id FROM donors WHERE is_active = 1 AND id NOT IN (SELECT DISTINCT donor_id FROM donations WHERE status = 'verified' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH))");
                } else {
                    $recipients = Database::select("SELECT id FROM donors WHERE is_active = 1");
                }
            }
            
            foreach ($recipients as $recipient) {
                Database::execute(
                    "INSERT INTO communication_recipients (communication_id, recipient_id, recipient_type) VALUES (?, ?, 'donor')",
                    [$id, $recipient['id']]
                );
            }
        }
        
        Database::commit();
        
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'communications', $id, 'communication', [
            'subject' => $data['subject'],
            'scope' => $scope,
            'recipient_count' => count($recipients)
        ]);
        
        setFlash('success', 'Communication sent to ' . count($recipients) . ' recipient(s)');
        redirect(APP_URL . '/communications.php');
        
    } catch (Exception $e) {
        Database::rollBack();
        setFlash('error', 'Failed: ' . $e->getMessage());
        redirect(APP_URL . '/communications.php');
    }
}

// Get communications
$page = (int)($_GET['page'] ?? 1);
$scope = sanitize($_GET['scope'] ?? '');
$type = sanitize($_GET['type'] ?? '');

$where = ['1=1'];
$params = [];
if ($scope) {
    $where[] = "c.communication_scope = ?";
    $params[] = $scope;
}
if ($type) {
    $where[] = "c.communication_type = ?";
    $params[] = $type;
}
$whereClause = implode(' AND ', $where);

$communications = Database::paginate(
    "SELECT c.*, 
        u.full_name as sender_name,
        (SELECT COUNT(*) FROM communication_recipients WHERE communication_id = c.id) as recipient_count,
        (SELECT COUNT(*) FROM communication_recipients WHERE communication_id = c.id AND recipient_id = ? AND recipient_type = 'user' AND is_read = 0) as unread_count
     FROM communications c 
     LEFT JOIN users u ON c.created_by = u.id 
     WHERE {$whereClause}
     ORDER BY c.created_at DESC",
    array_merge([currentUserId()], $params),
    $page
);

// Get users for internal communications
$users = Database::select("SELECT id, full_name, email, role_id FROM users WHERE is_active = 1 ORDER BY full_name");
$roles = getRoles();

// Get donors for external communications
$donors = Database::select("SELECT id, first_name, last_name, organization_name, email FROM donors WHERE is_active = 1 ORDER BY first_name, organization_name");

// Get unread count for current user
$unreadCount = Database::count('communication_recipients', "recipient_id = ? AND recipient_type = 'user' AND is_read = 0", [currentUserId()]);

$pageTitle = 'Communications';
$pageActions = hasPermission('communications_send') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sendCommModal"><i class="bi bi-send me-2"></i>Send Message</button>' : '';
require_once __DIR__ . '/includes/page-start.php';
?>

<style>
/* Fix for modal and Select2 */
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
.communication-content {
    max-height: 300px;
    overflow-y: auto;
    padding: 15px;
    background: rgba(255,255,255,0.02);
    border-radius: 8px;
    border: 1px solid var(--border-subtle);
}
.communication-content p {
    margin-bottom: 10px;
}
.unread-badge {
    background: var(--danger);
    color: #fff;
    border-radius: 50%;
    padding: 2px 8px;
    font-size: 10px;
    margin-left: 4px;
}
.scope-badge-internal {
    background: rgba(96,165,250,0.15);
    color: var(--info);
}
.scope-badge-external {
    background: rgba(197,160,89,0.15);
    color: var(--gold-primary);
}
</style>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= Database::count('communications') ?></div><div class="stat-label">Total Sent</div></div></div>
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= Database::count('communications', "communication_scope = 'internal'") ?></div><div class="stat-label">Internal</div></div></div>
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value"><?= Database::count('communications', "communication_scope = 'external'") ?></div><div class="stat-label">External</div></div></div>
    <div class="col-md-3"><div class="stat-card card h-100"><div class="stat-value" style="color:var(--danger);"><?= $unreadCount ?></div><div class="stat-label">Unread</div></div></div>
</div>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Scope</label>
                <select name="scope" class="form-select">
                    <option value="">All</option>
                    <option value="internal" <?= $scope === 'internal' ? 'selected' : '' ?>>Internal (Staff)</option>
                    <option value="external" <?= $scope === 'external' ? 'selected' : '' ?>>External (Donors)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">All</option>
                    <option value="general" <?= $type === 'general' ? 'selected' : '' ?>>General</option>
                    <option value="thank_you" <?= $type === 'thank_you' ? 'selected' : '' ?>>Thank You</option>
                    <option value="newsletter" <?= $type === 'newsletter' ? 'selected' : '' ?>>Newsletter</option>
                    <option value="announcement" <?= $type === 'announcement' ? 'selected' : '' ?>>Announcement</option>
                    <option value="reminder" <?= $type === 'reminder' ? 'selected' : '' ?>>Reminder</option>
                    <option value="internal_memo" <?= $type === 'internal_memo' ? 'selected' : '' ?>>Internal Memo</option>
                </select>
            </div>
            <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-2"></i>Filter</button></div>
        </form>
    </div>
</div>

<!-- Communications Table -->
<div class="table-container"><div class="table-responsive">
<table class="table datatable">
<thead><tr>
    <th>Subject</th>
    <th>Scope</th>
    <th>Type</th>
    <th>Recipients</th>
    <th>Status</th>
    <th>Sent Date</th>
    <th>Sender</th>
    <th>Actions</th>
</tr></thead>
<tbody>
<?php foreach ($communications['data'] as $c): 
    $isUnread = $c['unread_count'] > 0;
?>
<tr>
    <td>
        <?= e($c['subject']) ?>
        <?php if ($isUnread): ?>
        <span class="unread-badge"><?= $c['unread_count'] ?></span>
        <?php endif; ?>
    </td>
    <td>
        <?php if ($c['communication_scope'] === 'internal'): ?>
        <span class="badge scope-badge-internal"><i class="bi bi-people me-1"></i>Internal</span>
        <?php else: ?>
        <span class="badge scope-badge-external"><i class="bi bi-globe me-1"></i>External</span>
        <?php endif; ?>
    </td>
    <td><?= statusBadge($c['communication_type']) ?></td>
    <td><?= $c['recipient_count'] ?> recipient(s)</td>
    <td><?= statusBadge($c['status']) ?></td>
    <td><?= formatDateTime($c['sent_at'] ?? $c['created_at']) ?></td>
    <td><?= e($c['sender_name'] ?? 'System') ?></td>
    <td>
        <div class="d-flex gap-1">
            <button class="btn-icon view-comm-btn" data-id="<?= $c['id'] ?>" title="View"><i class="bi bi-eye"></i></button>
            <?php if ($isUnread): ?>
            <button class="btn-icon mark-read-btn" data-id="<?= $c['id'] ?>" title="Mark as Read" style="color:var(--gold-primary);"><i class="bi bi-check-circle"></i></button>
            <?php endif; ?>
            <?php if (hasPermission('communications_delete')): ?>
            <button class="btn-icon delete-comm-btn" data-id="<?= $c['id'] ?>" title="Delete" style="color:var(--danger)"><i class="bi bi-trash"></i></button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
<?php echo pagination($communications, 'communications.php?scope=' . urlencode($scope) . '&type=' . urlencode($type)); ?>

<!-- ============================================
     SEND COMMUNICATION MODAL
     ============================================ -->
<div class="modal fade" id="sendCommModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Send Communication</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Communication Scope *</label>
                            <select name="communication_scope" class="form-select" id="commScope" required>
                                <option value="external">External (Donors/Partners)</option>
                                <option value="internal">Internal (Staff/Users)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Communication Type *</label>
                            <select name="communication_type" class="form-select" required>
                                <optgroup label="External">
                                    <option value="thank_you">Thank-You Email</option>
                                    <option value="newsletter">Newsletter</option>
                                    <option value="announcement">Announcement</option>
                                    <option value="reminder">Reminder</option>
                                </optgroup>
                                <optgroup label="Internal">
                                    <option value="internal_memo">Internal Memo</option>
                                    <option value="announcement">Staff Announcement</option>
                                    <option value="reminder">Task Reminder</option>
                                </optgroup>
                            </select>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">Recipients *</label>
                            <select name="recipient_type" class="form-select" id="recipientType" required>
                                <option value="all">All (Everyone)</option>
                                <option value="single">Select Specific</option>
                                <option value="group">Group</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12" id="groupSelectContainer" style="display:none;">
                            <label class="form-label">Select Group</label>
                            <select name="recipient_group" class="form-select" id="recipientGroup">
                                <option value="">-- Select Group --</option>
                                <optgroup label="Internal Groups (Staff)">
                                    <option value="admins">Administrators</option>
                                    <option value="staff">All Staff</option>
                                    <?php foreach ($roles as $r): ?>
                                        <?php if ($r['id'] != 1): ?>
                                        <option value="<?= $r['id'] ?>"><?= e($r['name']) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="External Groups (Donors)">
                                    <option value="active_donors">Active Donors (Last 6 Months)</option>
                                    <option value="major_donors">Major Donors ($1,000+)</option>
                                    <option value="new_donors">New Donors (Last 3 Months)</option>
                                    <option value="lapsed_donors">Lapsed Donors (6+ Months)</option>
                                </optgroup>
                            </select>
                        </div>
                        
                        <div class="col-md-12" id="singleSelectContainer" style="display:none;">
                            <label class="form-label">Select Recipients</label>
                            <select name="recipient_ids[]" class="form-select select2" multiple style="width:100%;" id="recipientSelect">
                                <optgroup label="Staff/Users">
                                    <?php foreach ($users as $u): ?>
                                    <option value="user_<?= $u['id'] ?>"><?= e($u['full_name']) ?> (<?= e($u['email']) ?>)</option>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Donors">
                                    <?php foreach ($donors as $d): ?>
                                    <option value="donor_<?= $d['id'] ?>"><?= e(($d['first_name']?$d['first_name'].' '.$d['last_name']:$d['organization_name']).' ('.$d['email'].')') ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" required placeholder="Enter subject...">
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">Message *</label>
                            <textarea name="content" class="form-control summernote" rows="6" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send me-2"></i>Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     VIEW COMMUNICATION MODAL
     ============================================ -->
<div class="modal fade" id="viewCommModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Communication Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewCommContent">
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
     JAVASCRIPT
     ============================================ -->
<script>
// Pass UPLOADS_URL to JavaScript
var UPLOADS_URL = '<?= e(UPLOADS_URL) ?>';

// Wait for jQuery and DOM to be ready
(function() {
    function init() {
        if (typeof jQuery === 'undefined') {
            setTimeout(init, 100);
            return;
        }
        
        $(document).ready(function() {
            
            // Initialize Select2 for the modal
            function initSelect2() {
                $('#sendCommModal .select2').each(function() {
                    var $this = $(this);
                    var $modal = $this.closest('.modal');
                    if ($modal.length) {
                        $this.select2({
                            theme: 'bootstrap-5',
                            width: '100%',
                            dropdownParent: $modal,
                            closeOnSelect: false
                        });
                    } else {
                        $this.select2({
                            theme: 'bootstrap-5',
                            width: '100%',
                            closeOnSelect: false
                        });
                    }
                });
            }
            
            // Initialize Summernote
            if (typeof summernote !== 'undefined') {
                $('.summernote').summernote({
                    height: 200,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            }
            
            // ============================================
            // COMMUNICATION SCOPE TOGGLE
            // ============================================
            $('#commScope').on('change', function() {
                var scope = $(this).val();
                var typeSelect = $('select[name="communication_type"]');
                
                if (scope === 'internal') {
                    typeSelect.html(`
                        <option value="internal_memo">Internal Memo</option>
                        <option value="announcement">Staff Announcement</option>
                        <option value="reminder">Task Reminder</option>
                    `);
                    $('#recipientType').html(`
                        <option value="all">All Staff</option>
                        <option value="single">Select Specific Staff</option>
                        <option value="group">Department/Group</option>
                    `);
                    $('#recipientGroup').html(`
                        <option value="">-- Select Group --</option>
                        <option value="admins">Administrators</option>
                        <option value="staff">All Staff</option>
                        <?php foreach ($roles as $r): ?>
                            <?php if ($r['id'] != 1): ?>
                            <option value="<?= $r['id'] ?>"><?= e($r['name']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    `);
                    $('#recipientSelect').html(`
                        <optgroup label="Staff/Users">
                            <?php foreach ($users as $u): ?>
                            <option value="user_<?= $u['id'] ?>"><?= e($u['full_name']) ?> (<?= e($u['email']) ?>)</option>
                            <?php endforeach; ?>
                        </optgroup>
                    `);
                } else {
                    typeSelect.html(`
                        <option value="thank_you">Thank-You Email</option>
                        <option value="newsletter">Newsletter</option>
                        <option value="announcement">Announcement</option>
                        <option value="reminder">Reminder</option>
                    `);
                    $('#recipientType').html(`
                        <option value="all">All Donors</option>
                        <option value="single">Select Donors</option>
                        <option value="group">Donor Group</option>
                    `);
                    $('#recipientGroup').html(`
                        <option value="">-- Select Group --</option>
                        <option value="active_donors">Active Donors (Last 6 Months)</option>
                        <option value="major_donors">Major Donors ($1,000+)</option>
                        <option value="new_donors">New Donors (Last 3 Months)</option>
                        <option value="lapsed_donors">Lapsed Donors (6+ Months)</option>
                    `);
                    $('#recipientSelect').html(`
                        <optgroup label="Donors">
                            <?php foreach ($donors as $d): ?>
                            <option value="donor_<?= $d['id'] ?>"><?= e(($d['first_name']?$d['first_name'].' '.$d['last_name']:$d['organization_name']).' ('.$d['email'].')') ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    `);
                }
                
                $('#recipientType').trigger('change');
                setTimeout(initSelect2, 100);
            });
            
            // ============================================
            // RECIPIENT TYPE TOGGLE
            // ============================================
            $('#recipientType').on('change', function() {
                var val = $(this).val();
                $('#singleSelectContainer').toggle(val === 'single');
                $('#groupSelectContainer').toggle(val === 'group');
            });
            
            // ============================================
            // VIEW COMMUNICATION
            // ============================================
            $(document).on('click', '.view-comm-btn', function(e) {
                e.preventDefault();
                var commId = $(this).data('id');
                
                if (!commId) {
                    showToast('error', 'Invalid communication ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('viewCommModal'));
                var content = $('#viewCommContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + commId,
                    type: 'GET',
                    dataType: 'json',
                    timeout: 10000,
                    success: function(response) {
                        if (response.success && response.communication) {
                            var c = response.communication;
                            
                            var scopeLabel = c.communication_scope === 'internal' ? 'Internal (Staff)' : 'External (Donors)';
                            var scopeClass = c.communication_scope === 'internal' ? 'scope-badge-internal' : 'scope-badge-external';
                            
                            var recipientHtml = '';
                            if (c.recipients && c.recipients.length > 0) {
                                recipientHtml = `
                                <div class="col-md-12">
                                    <label class="text-muted small">Recipients (${c.recipients.length})</label>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead><tr><th>Name</th><th>Email</th><th>Read Status</th></tr></thead>
                                            <tbody>
                                `;
                                c.recipients.forEach(function(r) {
                                    var name = r.recipient_name || r.full_name || 'Unknown';
                                    var email = r.email || 'No email';
                                    var readStatus = r.is_read ? '<span class="badge badge-green">Read</span>' : '<span class="badge badge-gray">Unread</span>';
                                    recipientHtml += '<tr><td>' + escapeHtml(name) + '</td><td>' + escapeHtml(email) + '</td><td>' + readStatus + '</td></tr>';
                                });
                                recipientHtml += '</tbody></table></div></div>';
                            }
                            
                            content.html(`
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <h5>${escapeHtml(c.subject)}</h5>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="text-muted small">Scope</label>
                                        <p><span class="badge ${scopeClass}">${scopeLabel}</span></p>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="text-muted small">Type</label>
                                        <p class="fw-medium">${escapeHtml(c.communication_type ? c.communication_type.replace(/_/g, ' ').replace(/\b\w/g, function(l){ return l.toUpperCase(); }) : 'N/A')}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="text-muted small">Recipients</label>
                                        <p class="fw-medium">${c.recipient_count || 0} recipient(s)</p>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="text-muted small">Status</label>
                                        <p>${c.status ? statusBadge(c.status) : 'N/A'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Sent Date</label>
                                        <p class="fw-medium">${c.sent_at ? new Date(c.sent_at).toLocaleString() : 'N/A'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Sender</label>
                                        <p class="fw-medium">${escapeHtml(c.sender_name || 'System')}</p>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="text-muted small">Message</label>
                                        <div class="communication-content">${c.content || 'No content'}</div>
                                    </div>
                                    ${recipientHtml}
                                </div>
                            `);
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load communication data') + '</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        content.html('<div class="alert alert-danger">Failed to load communication data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // MARK AS READ
            // ============================================
            $(document).on('click', '.mark-read-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $btn = $(this);
                
                $.ajax({
                    url: window.location.pathname,
                    type: 'POST',
                    data: {
                        action: 'mark_read',
                        id: id,
                        csrf_token: (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '')
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showToast('success', 'Marked as read');
                            $btn.remove();
                            // Reload to update counts
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            showToast('error', response.error || 'Failed to mark as read');
                        }
                    },
                    error: function(xhr) {
                        showToast('error', 'An error occurred. Please try again.');
                    }
                });
            });
            
            // ============================================
            // DELETE COMMUNICATION
            // ============================================
            $(document).on('click', '.delete-comm-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete communication "' + name + '"? This action cannot be undone.')) {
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
                                showToast('success', response.message || 'Communication deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete communication');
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
            
            function statusBadge(status) {
                var classes = {
                    'draft': 'badge-gray',
                    'scheduled': 'badge-purple',
                    'sent': 'badge-green',
                    'failed': 'badge-red',
                    'general': 'badge-blue'
                };
                var labels = {
                    'draft': 'Draft',
                    'scheduled': 'Scheduled',
                    'sent': 'Sent',
                    'failed': 'Failed',
                    'general': 'General'
                };
                var cls = classes[status] || 'badge-gray';
                var label = labels[status] || status;
                return '<span class="badge ' + cls + '">' + label + '</span>';
            }
            
            // Initialize on load
            $('#commScope').trigger('change');
            
            // Reinitialize Select2 when modal is shown
            $('#sendCommModal').on('shown.bs.modal', function() {
                setTimeout(initSelect2, 100);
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