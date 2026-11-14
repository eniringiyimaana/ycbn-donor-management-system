<?php
/**
 * YCBN DMS - Change Password
 */

require_once __DIR__ . '/includes/header.php';
requireAuth();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();
    $result = changePassword(currentUserId(), $_POST['current_password'] ?? '', $_POST['new_password'] ?? '');
    if ($result['success']) {
        $success = 'Password changed successfully';
        require_once __DIR__ . '/includes/audit.php';
        logAction(currentUserId(), 'password_change', 'auth', currentUserId(), 'user', []);
    } else {
        $error = $result['error'];
    }
}

$pageTitle = 'Change Password';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Change Password</h5>
                <?php if ($error): ?><div class="alert alert-danger" style="background:rgba(248,113,113,0.1);border-color:rgba(248,113,113,0.2);color:#f87171;font-size:13px;padding:10px 14px;border-radius:8px;"><i class="bi bi-exclamation-triangle me-2"></i><?= e($error) ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success" style="background:rgba(74,222,128,0.1);border-color:rgba(74,222,128,0.2);color:#4ade80;font-size:13px;padding:10px 14px;border-radius:8px;"><i class="bi bi-check-circle me-2"></i><?= e($success) ?></div><?php endif; ?>
                <form method="POST" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Current Password *</label>
                        <input type="password" name="current_password" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password *</label>
                        <input type="password" name="new_password" class="form-control password-strength-input" required>
                        <div class="password-strength d-flex gap-1 mt-2"><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div></div>
                        <div class="password-strength-label"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password *</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
