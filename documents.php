<?php
/**
 * YCBN DMS - Document Management
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('documents_view');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasPermission('documents_upload')) {
    requireCsrfToken();
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'document_type' => $_POST['document_type'] ?? 'other',
        'related_to' => !empty($_POST['related_to']) ? $_POST['related_to'] : 'general',
        'related_id' => !empty($_POST['related_id']) ? (int)$_POST['related_id'] : null,
        'description' => sanitize($_POST['description'] ?? ''),
        'tags' => !empty($_POST['tags']) ? json_encode(array_map('trim', explode(',', $_POST['tags']))) : null,
        'uploaded_by' => currentUserId()
    ];
    if (!empty($_FILES['document_file']['tmp_name'])) {
        $typeDirs = ['receipt' => UPLOAD_RECEIPTS, 'mou' => UPLOAD_MOUS, 'agreement' => UPLOAD_AGREEMENTS, 'proposal_doc' => UPLOAD_PROPOSALS, 'report' => UPLOAD_REPORTS, 'other' => UPLOAD_DOCUMENTS];
        $uploadDir = $typeDirs[$data['document_type']] ?? UPLOAD_DOCUMENTS;
        $upload = secureUpload($_FILES['document_file'], $uploadDir, array_merge(ALLOWED_DOC_TYPES, ALLOWED_IMAGE_TYPES));
        if ($upload['success']) {
            $data['file_path'] = str_replace(UPLOADS_PATH . '/', '', $upload['path']);
            $data['file_size'] = $upload['size'];
            $data['file_type'] = $upload['mime'];
        } else { setFlash('error', 'Upload failed: ' . $upload['error']); redirect(APP_URL . '/documents.php'); }
    } else { setFlash('error', 'Please select a file'); redirect(APP_URL . '/documents.php'); }
    try {
        $fields = array_keys($data); $placeholders = array_fill(0, count($fields), '?');
        $id = Database::insert("INSERT INTO documents (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")", array_values($data));
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'create', 'documents', $id, 'document', ['title' => $data['title']]);
        setFlash('success', 'Document uploaded'); redirect(APP_URL . '/documents.php');
    } catch (Exception $e) { setFlash('error', 'Failed: ' . $e->getMessage()); }
}

$page = (int)($_GET['page'] ?? 1);
$type = sanitize($_GET['type'] ?? '');
$where = ['1=1']; $params = [];
if ($type) { $where[] = "d.document_type = ?"; $params[] = $type; }
$whereClause = implode(' AND ', $where);
$documents = Database::paginate("SELECT d.*, u.full_name as uploaded_by_name FROM documents d LEFT JOIN users u ON d.uploaded_by = u.id WHERE {$whereClause} ORDER BY d.created_at DESC", $params, $page);

$pageTitle = 'Documents';
$pageActions = hasPermission('documents_upload') ? '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocModal"><i class="bi bi-upload me-2"></i>Upload Document</button>' : '';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="card mb-4"><div class="card-body"><form method="GET" class="row g-3 align-items-end"><div class="col-md-4"><label class="form-label">Document Type</label><select name="type" class="form-select"><option value="">All</option><option value="receipt" <?= $type==='receipt'?'selected':'' ?>>Receipts</option><option value="mou" <?= $type==='mou'?'selected':'' ?>>MoUs</option><option value="agreement" <?= $type==='agreement'?'selected':'' ?>>Agreements</option><option value="proposal_doc" <?= $type==='proposal_doc'?'selected':'' ?>>Proposals</option><option value="report" <?= $type==='report'?'selected':'' ?>>Reports</option><option value="other" <?= $type==='other'?'selected':'' ?>>Other</option></select></div><div class="col-md-2"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel me-2"></i>Filter</button></div></form></div></div>

<div class="row g-3">
    <?php foreach ($documents['data'] as $d): 
        $ext = pathinfo($d['file_path'], PATHINFO_EXTENSION);
        $iconClass = in_array($ext, ['pdf']) ? 'pdf' : (in_array($ext, ['doc','docx']) ? 'doc' : (in_array($ext, ['xls','xlsx','csv']) ? 'xls' : (in_array($ext, ['jpg','jpeg','png','gif']) ? 'img' : 'zip')));
        $icons = ['pdf'=>'bi-file-earmark-pdf', 'doc'=>'bi-file-earmark-word', 'xls'=>'bi-file-earmark-excel', 'img'=>'bi-file-earmark-image', 'zip'=>'bi-file-earmark-zip'];
    ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="document-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="document-icon <?= $iconClass ?>"><i class="bi <?= $icons[$iconClass] ?? 'bi-file-earmark' ?>"></i></div>
                <div class="dropdown"><button class="btn-icon" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="<?= UPLOADS_URL ?>/<?= e($d['file_path']) ?>" target="_blank" download><i class="bi bi-download me-2"></i>Download</a></li><?php if (hasPermission('documents_delete')): ?><li><a class="dropdown-item text-danger btn-delete" href="#" data-url="api/documents.php?action=delete&id=<?= $d['id'] ?>"><i class="bi bi-trash me-2"></i>Delete</a></li><?php endif; ?></ul></div>
            </div>
            <h6 class="mt-2 mb-1" style="color:var(--text-primary);font-size:13px;"><?= e(truncate($d['title'], 30)) ?></h6>
            <div class="mb-1"><?= statusBadge($d['document_type']) ?></div>
            <small style="color:var(--text-muted)"><?= $d['file_size'] ? formatFileSize($d['file_size']) : '' ?> <?= $d['file_size'] ? '•' : '' ?> <?= timeAgo($d['created_at']) ?></small>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php echo pagination($documents, 'documents.php?type=' . urlencode($type)); ?>

<div class="modal fade" id="uploadDocModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Upload Document</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <?= csrfField() ?>
        <div class="modal-body"><div class="row g-3">
            <div class="col-md-12"><label class="form-label">Document Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Document Type *</label><select name="document_type" class="form-select"><option value="receipt">Receipt</option><option value="mou">MoU</option><option value="agreement">Agreement</option><option value="proposal_doc">Proposal</option><option value="report">Report</option><option value="other">Other</option></select></div>
            <div class="col-md-6"><label class="form-label">Related To</label><select name="related_to" class="form-select"><option value="general">General</option><option value="donor">Donor</option><option value="campaign">Campaign</option><option value="grant">Grant</option><option value="partner">Partner</option><option value="event">Event</option></select></div>
            <div class="col-md-12"><label class="form-label">File *</label><input type="file" name="document_file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.png,.jpg,.jpeg,.zip" required></div>
            <div class="col-md-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            <div class="col-md-12"><label class="form-label">Tags (comma separated)</label><input type="text" name="tags" class="form-control" placeholder="tag1, tag2, tag3"></div>
        </div></div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-upload me-2"></i>Upload</button></div>
    </form>
</div></div></div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
