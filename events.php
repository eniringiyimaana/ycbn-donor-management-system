<?php
/**
 * YCBN DMS - Event Management
 * With Edit and Delete functionality
 */

// ============================================
// AJAX HANDLERS - MUST BE FIRST BEFORE ANY OUTPUT
// ============================================

// Handle Get Event (for edit modal)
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
    
    if (!hasPermission('events_view')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    $id = (int)$_GET['id'];
    $event = Database::selectOne("SELECT * FROM events WHERE id = ?", [$id]);
    
    if ($event) {
        echo json_encode(['success' => true, 'event' => $event]);
    } else {
        echo json_encode(['error' => 'Event not found']);
    }
    exit;
}

// Handle Update Event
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
    
    if (!hasPermission('events_edit')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid event ID']);
        exit;
    }
    
    $data = [
        'name' => sanitize($_POST['name'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'event_type' => $_POST['event_type'] ?? 'fundraising',
        'location' => sanitize($_POST['location'] ?? ''),
        'start_datetime' => $_POST['start_datetime'] ?? date('Y-m-d H:i'),
        'end_datetime' => $_POST['end_datetime'] ?? date('Y-m-d H:i', strtotime('+4 hours')),
        'max_participants' => !empty($_POST['max_participants']) ? (int)$_POST['max_participants'] : null,
        'registration_link' => sanitize($_POST['registration_link'] ?? ''),
        'notes' => sanitize($_POST['notes'] ?? ''),
        'status' => $_POST['status'] ?? 'upcoming'
    ];
    
    // Handle banner image upload
    if (!empty($_FILES['banner_image']['tmp_name'])) {
        $upload = secureUpload($_FILES['banner_image'], UPLOAD_DONORS, ALLOWED_IMAGE_TYPES);
        if ($upload['success']) {
            $data['banner_image'] = 'donors/' . basename($upload['path']);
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
            "UPDATE events SET " . implode(', ', $setParts) . " WHERE id = ?",
            $params
        );
        logAction(currentUserId(), 'update', 'events', $id, 'event', ['name' => $data['name']]);
        echo json_encode(['success' => true, 'message' => 'Event updated successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to update event: ' . $e->getMessage()]);
    }
    exit;
}

// Handle Delete Event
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
    
    if (!hasPermission('events_delete')) {
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
    
    requireCsrfToken();
    
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { 
        echo json_encode(['error' => 'Invalid event ID']);
        exit;
    }
    
    try {
        // Delete participants first
        Database::execute("DELETE FROM event_participants WHERE event_id = ?", [$id]);
        // Delete sponsors
        Database::execute("DELETE FROM event_sponsors WHERE event_id = ?", [$id]);
        // Delete the event
        Database::execute("DELETE FROM events WHERE id = ?", [$id]);
        logAction(currentUserId(), 'delete', 'events', $id, 'event', []);
        echo json_encode(['success' => true, 'message' => 'Event deleted successfully']);
    } catch (Exception $e) { 
        echo json_encode(['error' => 'Failed to delete event: ' . $e->getMessage()]);
    }
    exit;
}

// ============================================
// REGULAR PAGE LOAD
// ============================================

require_once __DIR__ . '/includes/header.php';
requirePermission('events_view');

// Handle Add Event form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action']) && hasPermission('events_create')) {
    requireCsrfToken();
    $data = [
        'name' => sanitize($_POST['name'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'event_type' => $_POST['event_type'] ?? 'fundraising',
        'location' => sanitize($_POST['location'] ?? ''),
        'start_datetime' => $_POST['start_datetime'] ?? date('Y-m-d H:i'),
        'end_datetime' => $_POST['end_datetime'] ?? date('Y-m-d H:i', strtotime('+4 hours')),
        'max_participants' => !empty($_POST['max_participants']) ? (int)$_POST['max_participants'] : null,
        'registration_link' => sanitize($_POST['registration_link'] ?? ''),
        'notes' => sanitize($_POST['notes'] ?? ''),
        'status' => 'upcoming',
        'created_by' => currentUserId()
    ];
    if (!empty($_FILES['banner_image']['tmp_name'])) {
        $upload = secureUpload($_FILES['banner_image'], UPLOAD_DONORS, ALLOWED_IMAGE_TYPES);
        if ($upload['success']) $data['banner_image'] = 'donors/' . basename($upload['path']);
    }
    try {
        $fields = array_keys($data); $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO events (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'events', $id, 'event', ['name' => $data['name']]);
        setFlash('success', 'Event created'); 
        redirect(APP_URL . '/events.php');
    } catch (Exception $e) { 
        setFlash('error', 'Failed: ' . $e->getMessage());
        redirect(APP_URL . '/events.php');
    }
}

$page = (int)($_GET['page'] ?? 1);
$events = Database::paginate(
    "SELECT e.*, (SELECT COUNT(*) FROM event_participants WHERE event_id = e.id) as participant_count 
     FROM events e 
     ORDER BY e.start_datetime DESC", 
    [], 
    $page
);

$pageTitle = 'Events';
$pageActions = hasPermission('events_create') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal"><i class="bi bi-plus-lg me-2"></i>Create Event</button>' : '';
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

<div class="row g-4">
    <?php foreach ($events['data'] as $e):
        $daysUntil = (strtotime($e['start_datetime']) - time()) / 86400;
        $statusColor = $e['status'] === 'upcoming' ? 'badge-blue' : ($e['status'] === 'ongoing' ? 'badge-green' : ($e['status'] === 'completed' ? 'badge-gray' : 'badge-red'));
    ?>
    <div class="col-xl-4 col-lg-6">
        <div class="campaign-card h-100">
            <div class="campaign-banner" style="background:linear-gradient(135deg,rgba(96,165,250,0.3),rgba(167,139,250,0.2));">
                <i class="bi bi-calendar-event campaign-banner-icon"></i>
            </div>
            <div class="campaign-body">
                <div class="campaign-title">
                    <span><?= e($e['name']) ?></span>
                    <span class="badge <?= $statusColor ?>"><?= ucfirst($e['status']) ?></span>
                </div>
                <div class="mb-2"><i class="bi bi-geo-alt me-2 text-gold"></i><?= e($e['location'] ?? 'TBD') ?></div>
                <div class="mb-2"><i class="bi bi-clock me-2 text-gold"></i><?= formatDateTime($e['start_datetime']) ?></div>
                <div class="campaign-stats">
                    <span><i class="bi bi-people me-1"></i><?= $e['participant_count'] ?> participants</span>
                    <span><?= $e['status'] === 'upcoming' ? ceil($daysUntil).' days left' : '' ?></span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <a href="event-detail.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-secondary flex-grow-1">View Details</a>
                    <?php if (hasPermission('events_edit')): ?>
                    <button class="btn btn-sm btn-primary edit-event-btn" data-id="<?= $e['id'] ?>" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('events_delete')): ?>
                    <button class="btn btn-sm btn-danger delete-event-btn" data-id="<?= $e['id'] ?>" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($events['data'])): ?>
    <div class="col-12 text-center py-5">
        <i class="bi bi-calendar-event" style="font-size:48px;color:var(--text-muted)"></i>
        <p class="mt-3" style="color:var(--text-muted)">No events found</p>
    </div>
    <?php endif; ?>
</div>
<?php echo pagination($events, 'events.php'); ?>

<!-- ============================================
     ADD EVENT MODAL
     ============================================ -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="modal-body" style="overflow:visible;">
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Event Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Event Type *</label><select name="event_type" class="form-select"><option value="fundraising">Fundraising</option><option value="awareness">Awareness</option><option value="workshop">Workshop</option><option value="conference">Conference</option><option value="other">Other</option></select></div>
                        <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Start Date & Time *</label><input type="text" name="start_datetime" class="form-control datetimepicker" required></div>
                        <div class="col-md-6"><label class="form-label">End Date & Time *</label><input type="text" name="end_datetime" class="form-control datetimepicker" required></div>
                        <div class="col-md-6"><label class="form-label">Max Participants</label><input type="number" name="max_participants" class="form-control" min="1"></div>
                        <div class="col-md-6"><label class="form-label">Registration Link</label><input type="url" name="registration_link" class="form-control" placeholder="https://"></div>
                        <div class="col-md-12"><label class="form-label">Description</label><textarea name="description" class="form-control summernote" rows="3"></textarea></div>
                        <div class="col-md-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================
     EDIT EVENT MODAL
     ============================================ -->
<div class="modal fade" id="editEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editEventContent" style="overflow:visible;">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveEditEvent">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     JAVASCRIPT
     ============================================ -->
<script>
// CSRF_TOKEN
var CSRF_TOKEN = '<?= e(generateCsrfToken()) ?>';

// Wait for jQuery and DOM to be ready
(function() {
    function init() {
        if (typeof jQuery === 'undefined') {
            setTimeout(init, 100);
            return;
        }
        
        $(document).ready(function() {
            
            // Initialize components
            if (typeof flatpickr !== 'undefined') {
                $('.datetimepicker').flatpickr({
                    enableTime: true,
                    dateFormat: 'Y-m-d H:i',
                    allowInput: true
                });
            }
            
            if (typeof summernote !== 'undefined') {
                $('.summernote').summernote({
                    height: 150,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            }
            
            // ============================================
            // EDIT EVENT
            // ============================================
            $(document).on('click', '.edit-event-btn', function(e) {
                e.preventDefault();
                var eventId = $(this).data('id');
                
                if (!eventId) {
                    showToast('error', 'Invalid event ID');
                    return;
                }
                
                var modal = new bootstrap.Modal(document.getElementById('editEventModal'));
                var content = $('#editEventContent');
                
                content.html('<div class="text-center py-4"><div class="spinner-border text-gold" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                modal.show();
                
                $.ajax({
                    url: window.location.pathname + '?action=get&id=' + eventId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.event) {
                            var e = response.event;
                            
                            var statusOptions = '';
                            var statuses = ['upcoming', 'ongoing', 'completed', 'cancelled'];
                            statuses.forEach(function(s) {
                                var selected = e.status === s ? 'selected' : '';
                                var label = s.charAt(0).toUpperCase() + s.slice(1);
                                statusOptions += '<option value="' + s + '" ' + selected + '>' + label + '</option>';
                            });
                            
                            content.html(`
                                <form id="editEventForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                    <input type="hidden" name="csrf_token" value="${CSRF_TOKEN}">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="${e.id}">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Event Name *</label>
                                            <input type="text" name="name" class="form-control" value="${escapeHtml(e.name)}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Event Type *</label>
                                            <select name="event_type" class="form-select">
                                                <option value="fundraising" ${e.event_type === 'fundraising' ? 'selected' : ''}>Fundraising</option>
                                                <option value="awareness" ${e.event_type === 'awareness' ? 'selected' : ''}>Awareness</option>
                                                <option value="workshop" ${e.event_type === 'workshop' ? 'selected' : ''}>Workshop</option>
                                                <option value="conference" ${e.event_type === 'conference' ? 'selected' : ''}>Conference</option>
                                                <option value="other" ${e.event_type === 'other' ? 'selected' : ''}>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Location</label>
                                            <input type="text" name="location" class="form-control" value="${escapeHtml(e.location || '')}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Start Date & Time *</label>
                                            <input type="text" name="start_datetime" class="form-control datetimepicker" value="${e.start_datetime}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">End Date & Time *</label>
                                            <input type="text" name="end_datetime" class="form-control datetimepicker" value="${e.end_datetime}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Max Participants</label>
                                            <input type="number" name="max_participants" class="form-control" min="1" value="${e.max_participants || ''}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Registration Link</label>
                                            <input type="url" name="registration_link" class="form-control" value="${escapeHtml(e.registration_link || '')}" placeholder="https://">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                ${statusOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" class="form-control summernote" rows="3">${escapeHtml(e.description || '')}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" rows="2">${escapeHtml(e.notes || '')}</textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Banner Image</label>
                                            <input type="file" name="banner_image" class="form-control" accept="image/*">
                                            ${e.banner_image ? `<div class="mt-2"><small class="text-muted">Current: ${e.banner_image}</small></div>` : ''}
                                        </div>
                                    </div>
                                </form>
                            `);
                            
                            // Re-initialize datetimepicker
                            if (typeof flatpickr !== 'undefined') {
                                $('.datetimepicker').flatpickr({
                                    enableTime: true,
                                    dateFormat: 'Y-m-d H:i',
                                    allowInput: true
                                });
                            }
                            
                            // Re-initialize Summernote
                            if (typeof summernote !== 'undefined') {
                                $('.summernote').summernote({
                                    height: 150,
                                    toolbar: [
                                        ['style', ['bold', 'italic', 'underline']],
                                        ['para', ['ul', 'ol', 'paragraph']],
                                        ['insert', ['link']],
                                        ['view', ['fullscreen', 'codeview']]
                                    ]
                                });
                            }
                            
                        } else {
                            content.html('<div class="alert alert-danger">' + (response.error || 'Failed to load event data') + '</div>');
                        }
                    },
                    error: function(xhr) {
                        content.html('<div class="alert alert-danger">Failed to load event data. Please try again.</div>');
                    }
                });
            });
            
            // ============================================
            // SAVE EDIT EVENT
            // ============================================
            $(document).on('click', '#saveEditEvent', function() {
                var form = $('#editEventForm');
                if (form.length) {
                    // Sync Summernote content
                    if (typeof summernote !== 'undefined') {
                        $('.summernote').each(function() {
                            var content = $(this).summernote('code');
                            $(this).val(content);
                        });
                    }
                    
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
                                    showToast('success', response.message || 'Event updated successfully');
                                    setTimeout(function() { location.reload(); }, 1500);
                                } else {
                                    showToast('error', response.error || 'Failed to update event');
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
            // DELETE EVENT
            // ============================================
            $(document).on('click', '.delete-event-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var $card = $(this).closest('.col-xl-4');
                var name = $card.find('.campaign-title span:first').text().trim();
                
                if (confirm('Are you sure you want to delete event "' + name + '"? This will also delete all participants and sponsors associated with this event. This action cannot be undone.')) {
                    $.ajax({
                        url: window.location.pathname,
                        type: 'POST',
                        data: {
                            action: 'delete',
                            id: id,
                            csrf_token: CSRF_TOKEN
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message || 'Event deleted successfully');
                                setTimeout(function() { location.reload(); }, 1500);
                            } else {
                                showToast('error', response.error || 'Failed to delete event');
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