<?php
/**
 * YCBN DMS - Event Detail
 * With Participant Management (Add, Edit, Delete)
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Participant (for edit modal)
if (isset($_GET['action']) && $_GET['action'] === 'get_participant' && isset($_GET['id'])) {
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
    
    if (!hasPermission('events_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $participant = Database::selectOne("SELECT * FROM event_participants WHERE id = ?", [$id]);
    
    if ($participant) {
        echo json_encode(['success' => true, 'participant' => $participant]);
    } else {
        echo json_encode(['error' => 'Participant not found']);
    }
    exit;
}

// Handle Add Participant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_participant') {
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
    
    if (!hasPermission('events_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $eventId = (int)($_POST['event_id'] ?? 0);
    if (!$eventId) { 
        echo json_encode(['error' => 'Invalid event ID']);
        exit;
    }
    
    $data = [
        'event_id' => $eventId,
        'name' => sanitize($_POST['name'] ?? ''),
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'organization' => sanitize($_POST['organization'] ?? ''),
        'donor_id' => !empty($_POST['donor_id']) ? (int)$_POST['donor_id'] : null,
        'attended' => isset($_POST['attended']) ? 1 : 0,
        'notes' => sanitize($_POST['notes'] ?? '')
    ];
    
    try {
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO event_participants (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        logAction(currentUserId(), 'create', 'events', $eventId, 'participant', ['name' => $data['name']]);
        echo json_encode(['success' => true, 'message' => 'Participant added successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to add participant: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Update Participant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_participant') {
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
    
    if (!hasPermission('events_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid participant ID']);
        exit;
    }
    
    $data = [
        'name' => sanitize($_POST['name'] ?? ''),
        'email' => sanitizeEmail($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'organization' => sanitize($_POST['organization'] ?? ''),
        'donor_id' => !empty($_POST['donor_id']) ? (int)$_POST['donor_id'] : null,
        'attended' => isset($_POST['attended']) ? 1 : 0,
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
            "UPDATE event_participants SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'events', $id, 'participant', ['name' => $data['name']]);
        echo json_encode(['success' => true, 'message' => 'Participant updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update participant: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Delete Participant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_participant') {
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
    
    if (!hasPermission('events_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid participant ID']);
        exit;
    }
    
    try {
        $participant = Database::selectOne("SELECT name FROM event_participants WHERE id = ?", [$id]);
        Database::execute("DELETE FROM event_participants WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'events', $id, 'participant', ['name' => $participant['name'] ?? 'Unknown']);
        echo json_encode(['success' => true, 'message' => 'Participant deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete participant: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Toggle Attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_attendance') {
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
    
    if (!hasPermission('events_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid participant ID']);
        exit;
    }
    
    try {
        $current = Database::selectOne("SELECT attended FROM event_participants WHERE id = ?", [$id]);
        $newStatus = $current['attended'] ? 0 : 1;
        Database::execute("UPDATE event_participants SET attended = ? WHERE id = ?", [$newStatus, $id]);
        echo json_encode(['success' => true, 'message' => 'Attendance toggled', 'attended' => $newStatus]);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to toggle attendance: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('events_view');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(APP_URL . '/events.php');

$event = Database::selectOne("SELECT * FROM events WHERE id = ?", [$id]);
if (!$event) { setFlash('error', 'Event not found'); redirect(APP_URL . '/events.php'); }

$participants = Database::select("SELECT * FROM event_participants WHERE event_id = ? ORDER BY registration_date DESC", [$id]);
$sponsors = Database::select("SELECT * FROM event_sponsors WHERE event_id = ?", [$id]);
$donors = Database::select("SELECT id, first_name, last_name, organization_name, email FROM donors WHERE is_active = 1 ORDER BY first_name, organization_name");

$pageTitle = e($event['name']);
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
            <div class="campaign-banner" style="height:180px;background:linear-gradient(135deg,rgba(96,165,250,0.3),rgba(167,139,250,0.2));display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-calendar-event" style="font-size:64px;color:rgba(96,165,250,0.4);"></i>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 style="color:var(--text-primary);font-weight:300;"><?= e($event['name']) ?></h3>
                        <?= statusBadge($event['status']) ?> 
                        <span class="badge badge-blue"><?= ucwords(str_replace('_', ' ', $event['event_type'])) ?></span>
                    </div>
                    <?php if (hasPermission('events_edit')): ?>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-primary add-participant-btn" data-event-id="<?= $id ?>">
                            <i class="bi bi-person-plus me-1"></i>Add Participant
                        </button>
                        <a href="events.php" class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <p style="color:var(--text-secondary);"><?= nl2br(e($event['description'] ?? '')) ?></p>
                <div class="row g-3 mt-2">
                    <div class="col-md-6"><i class="bi bi-geo-alt text-gold me-2"></i><?= e($event['location'] ?? 'TBD') ?></div>
                    <div class="col-md-6"><i class="bi bi-clock text-gold me-2"></i><?= formatDateTime($event['start_datetime']) ?> - <?= formatDateTime($event['end_datetime']) ?></div>
                </div>
            </div>
        </div>
        
        <!-- Participants Section -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Participants (<?= count($participants) ?>)</h5>
                    <?php if (hasPermission('events_edit')): ?>
                    <button class="btn btn-sm btn-primary add-participant-btn" data-event-id="<?= $id ?>">
                        <i class="bi bi-plus-lg me-1"></i>Add
                    </button>
                    <?php endif; ?>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Organization</th>
                                <th>Registered</th>
                                <th>Attended</th>
                                <?php if (hasPermission('events_edit')): ?>
                                <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participants as $p): ?>
                            <tr>
                                <td><?= e($p['name']) ?></td>
                                <td><?= e($p['email'] ?? 'N/A') ?></td>
                                <td><?= e($p['organization'] ?? 'N/A') ?></td>
                                <td><?= formatDate($p['registration_date']) ?></td>
                                <td>
                                    <?php if ($p['attended']): ?>
                                    <span class="badge badge-green"><i class="bi bi-check-circle"></i> Yes</span>
                                    <?php else: ?>
                                    <span class="badge badge-gray"><i class="bi bi-x-circle"></i> No</span>
                                    <?php endif; ?>
                                </td>
                                <?php if (hasPermission('events_edit')): ?>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn-icon toggle-attendance-btn" data-id="<?= $p['id'] ?>" title="Toggle Attendance">
                                            <i class="bi bi-check2-circle"></i>
                                        </button>
                                        <button class="btn-icon edit-participant-btn" data-id="<?= $p['id'] ?>" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn-icon delete-participant-btn" data-id="<?= $p['id'] ?>" title="Delete" style="color:var(--danger)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($participants)): ?>
                            <tr><td colspan="<?= hasPermission('events_edit') ? '6' : '5' ?>" class="text-center text-muted py-4">No participants registered yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4"><div class="card-body">
            <h6 class="card-title">Event Stats</h6>
            <div class="mt-3">
                <div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Participants</span><span style="color:var(--text-primary)"><?= count($participants) ?><?= $event['max_participants'] ? ' / ' . $event['max_participants'] : '' ?></span></div>
                <div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Attended</span><span style="color:var(--success)"><?= count(array_filter($participants, fn($p) => $p['attended'])) ?></span></div>
                <div class="d-flex justify-content-between mb-2"><span style="color:var(--text-muted)">Sponsors</span><span style="color:var(--text-primary)"><?= count($sponsors) ?></span></div>
                <div class="d-flex justify-content-between"><span style="color:var(--text-muted)">Funds Raised</span><span style="color:var(--gold-primary);font-weight:500;"><?= formatCurrency((float)$event['funds_raised']) ?></span></div>
            </div>
        </div></div>
        
        <?php if (!empty($sponsors)): ?>
        <div class="card"><div class="card-body">
            <h6 class="card-title">Sponsors</h6>
            <?php foreach ($sponsors as $s): ?>
            <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border-subtle);">
                <span style="color:var(--text-primary)"><?= e($s['name']) ?></span>
                <?= $s['contribution_amount'] ? '<span style="color:var(--gold-primary)">'.formatCurrency((float)$s['contribution_amount']).'</span>' : '' ?>
            </div>
            <?php endforeach; ?>
        </div></div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================
     ADD/EDIT PARTICIPANT MODAL
     ============================================ -->
<div class="modal fade" id="participantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="participantModalTitle">Add Participant</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="participantForm" method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <input type="hidden" name="action" id="participantAction" value="add_participant">
                <input type="hidden" name="event_id" value="<?= $id ?>">
                <input type="hidden" name="id" id="participantId" value="">
                
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" id="participantName" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="participantEmail" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" id="participantPhone" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Organization</label>
                            <input type="text" name="organization" id="participantOrganization" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Link to Donor (Optional)</label>
                            <select name="donor_id" id="participantDonor" class="form-select select2">
                                <option value="">None</option>
                                <?php foreach ($donors as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= e(($d['first_name'] ? $d['first_name'] . ' ' . $d['last_name'] : $d['organization_name']) . ' (' . $d['email'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="attended" id="participantAttended" value="1">
                                <label class="form-check-label" for="participantAttended">Attended</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" id="participantNotes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="participantSubmitBtn">Add Participant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT
     ============================================ -->
<script>
// Pass CSRF_TOKEN to JavaScript
var CSRF_TOKEN = '<?= e(generateCsrfToken()) ?>';

// Wait for jQuery and DOM to be ready
(function() {
    function init() {
        if (typeof jQuery === 'undefined') {
            setTimeout(init, 100);
            return;
        }
        
        $(document).ready(function() {
            
            // Initialize Select2
            function initSelect2() {
                $('#participantModal .select2').each(function() {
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
            }
            
            // ============================================
            // ADD PARTICIPANT
            // ============================================
            $(document).on('click', '.add-participant-btn', function(e) {
                e.preventDefault();
                $('#participantModalTitle').text('Add Participant');
                $('#participantAction').val('add_participant');
                $('#participantId').val('');
                $('#participantForm')[0].reset();
                $('#participantSubmitBtn').text('Add Participant');
                $('#participantModal').modal('show');
                setTimeout(initSelect2, 100);
            });
            
            // ============================================
            // EDIT PARTICIPANT
            // ============================================
            $(document).on('click', '.edit-participant-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                
                if (!id) {
                    showToast('error', 'Invalid participant ID');
                    return;
                }
                
                $('#participantModalTitle').text('Edit Participant');
                $('#participantAction').val('update_participant');
                $('#participantId').val(id);
                $('#participantSubmitBtn').text('Update Participant');
                
                // Show loading
                $('#participantForm .modal-body').html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#participantModal').modal('show');
                
                $.ajax({
                    url: window.location.pathname + '?action=get_participant&id=' + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.participant) {
                            var p = response.participant;
                            
                            // Restore form
                            var formHtml = `
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" name="name" id="participantName" class="form-control" value="${escapeHtml(p.name)}" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" id="participantEmail" class="form-control" value="${escapeHtml(p.email || '')}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" name="phone" id="participantPhone" class="form-control" value="${escapeHtml(p.phone || '')}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Organization</label>
                                        <input type="text" name="organization" id="participantOrganization" class="form-control" value="${escapeHtml(p.organization || '')}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Link to Donor (Optional)</label>
                                        <select name="donor_id" id="participantDonor" class="form-select select2">
                                            <option value="">None</option>
                                            <?php foreach ($donors as $d): ?>
                                            <option value="<?= $d['id'] ?>" ${p.donor_id == <?= $d['id'] ?> ? 'selected' : ''}>${escapeHtml('<?= e(($d['first_name'] ? $d['first_name'] . ' ' . $d['last_name'] : $d['organization_name']) . ' (' . $d['email'] . ')') ?>')}</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="attended" id="participantAttended" value="1" ${p.attended ? 'checked' : ''}>
                                            <label class="form-check-label" for="participantAttended">Attended</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Notes</label>
                                        <textarea name="notes" id="participantNotes" class="form-control" rows="2">${escapeHtml(p.notes || '')}</textarea>
                                    </div>
                                </div>
                            `;
                            
                            $('#participantForm .modal-body').html(formHtml);
                            setTimeout(initSelect2, 100);
                        } else {
                            showToast('error', response.error || 'Failed to load participant data');
                            $('#participantModal').modal('hide');
                        }
                    },
                    error: function(xhr) {
                        showToast('error', 'Failed to load participant data. Please try again.');
                        $('#participantModal').modal('hide');
                    }
                });
            });
            
            // ============================================
            // SUBMIT PARTICIPANT FORM
            // ============================================
            $('#participantForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var formData = new FormData(this);
                
                // Validate required fields
                var name = $('#participantName').val().trim();
                if (!name) {
                    showToast('warning', 'Please enter the participant\'s name');
                    return;
                }
                
                $.ajax({
                    url: window.location.pathname,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showToast('success', response.message);
                            $('#participantModal').modal('hide');
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            showToast('error', response.error || 'Failed to save participant');
                        }
                    },
                    error: function(xhr) {
                        showToast('error', 'An error occurred. Please try again.');
                    }
                });
            });
            
            // ============================================
            // DELETE PARTICIPANT
            // ============================================
            $(document).on('click', '.delete-participant-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $row = $(this).closest('tr');
                var name = $row.find('td:first').text().trim();
                
                if (confirm('Are you sure you want to delete participant "' + name + '"? This action cannot be undone.')) {
                    $.ajax({
                        url: window.location.pathname,
                        type: 'POST',
                        data: {
                            action: 'delete_participant',
                            id: id,
                            csrf_token: CSRF_TOKEN
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message || 'Participant deleted successfully');
                                setTimeout(function() { location.reload(); }, 1000);
                            } else {
                                showToast('error', response.error || 'Failed to delete participant');
                            }
                        },
                        error: function(xhr) {
                            showToast('error', 'An error occurred. Please try again.');
                        }
                    });
                }
            });
            
            // ============================================
            // TOGGLE ATTENDANCE
            // ============================================
            $(document).on('click', '.toggle-attendance-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $btn = $(this);
                
                $.ajax({
                    url: window.location.pathname,
                    type: 'POST',
                    data: {
                        action: 'toggle_attendance',
                        id: id,
                        csrf_token: CSRF_TOKEN
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showToast('success', response.message);
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            showToast('error', response.error || 'Failed to toggle attendance');
                        }
                    },
                    error: function(xhr) {
                        showToast('error', 'An error occurred. Please try again.');
                    }
                });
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