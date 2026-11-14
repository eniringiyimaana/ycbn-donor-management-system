<?php
/**
 * YCBN DMS - Role & Permission Management
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('roles_manage');

// Save role permissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_permissions'])) {
    requireCsrfToken();
    $roleId = (int)($_POST['role_id'] ?? 0);
    $permissions = (array)($_POST['permissions'] ?? []);
    if (assignRolePermissions($roleId, $permissions)) {
        logAction(currentUserId(), 'permission_change', 'users', $roleId, 'role', ['permissions_count' => count($permissions)]);
        setFlash('success', 'Permissions updated');
    } else {
        setFlash('error', 'Failed to update permissions');
    }
    redirect(APP_URL . '/roles.php?role=' . $roleId);
}

$selectedRoleId = (int)($_GET['role'] ?? 2);
$roles = getRoles();
$allPermissions = getAllPermissions();
$rolePermissions = getRolePermissions($selectedRoleId);
$rolePermIds = array_column($rolePermissions, 'id');

$pageTitle = 'Roles & Permissions';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="card"><div class="card-body">
            <h6 class="card-title">Select Role</h6>
            <div class="list-group mt-3" style="background:transparent;border:none;">
                <?php foreach ($roles as $r): ?>
                <a href="roles.php?role=<?= $r['id'] ?>" class="list-group-item <?= $selectedRoleId===$r['id']?'active':'' ?>" style="background:<?= $selectedRoleId===$r['id']?'rgba(197,160,89,0.15)':'transparent' ?>;border-color:var(--border-subtle);color:<?= $selectedRoleId===$r['id']?'var(--gold-primary)':'var(--text-secondary)' ?>;"><?= e($r['name']) ?><?= $r['id']===1?'<span class="badge badge-gold ms-2">Admin</span>':'' ?></a>
                <?php endforeach; ?>
            </div>
        </div></div>
    </div>
    <div class="col-lg-9">
        <div class="card"><div class="card-body">
            <h5 class="card-title"><?= e(getRole($selectedRoleId)['name'] ?? 'Unknown') ?> - Permissions</h5>
            <p style="color:var(--text-muted);font-size:13px;"><?= e(getRole($selectedRoleId)['description'] ?? '') ?></p>
            
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="role_id" value="<?= $selectedRoleId ?>">
                <input type="hidden" name="save_permissions" value="1">
                
                <?php foreach ($allPermissions as $module => $permissions): ?>
                <div class="mb-4">
                    <h6 style="color:var(--gold-primary);text-transform:uppercase;font-size:12px;letter-spacing:0.05em;border-bottom:1px solid var(--border-subtle);padding-bottom:8px;margin-bottom:12px;"><?= e(ucfirst($module)) ?></h6>
                    <div class="row g-2">
                        <?php foreach ($permissions as $perm): ?>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= $perm['id'] ?>" id="perm_<?= $perm['id'] ?>" <?= in_array($perm['id'], $rolePermIds)||$selectedRoleId===1 ? 'checked' : '' ?> <?= $selectedRoleId===1?'disabled':'' ?>>
                                <label class="form-check-label" for="perm_<?= $perm['id'] ?>" style="font-size:12px;color:var(--text-secondary);"><?= e(str_replace('_', ' ', $perm['name'])) ?></label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if ($selectedRoleId !== 1): ?>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Save Permissions</button>
                <?php endif; ?>
            </form>
        </div></div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
