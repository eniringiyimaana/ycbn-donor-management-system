<?php
/**
 * YCBN DMS - User Profile
 */

require_once __DIR__ . '/includes/header.php';
requireAuth();

$user = currentUser();
$pageTitle = 'My Profile';
require_once __DIR__ . '/includes/page-start.php';
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card"><div class="card-body text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;border-radius:16px;background-color:<?= e(getAvatarColor($user['full_name'])) ?>;color:#fff;font-size:28px;font-weight:600;">
                <?= e(getInitials($user['full_name'])) ?>
            </div>
            <h4 style="color:var(--text-primary);font-weight:400;"><?= e($user['full_name']) ?></h4>
            <p class="mb-1"><span class="badge badge-purple"><?= e($user['role_name']) ?></span></p>
            <p class="mb-0" style="color:var(--text-muted);font-size:12px;">Member since <?= formatDate($user['created_at']) ?></p>
        </div></div>
        <div class="card mt-3"><div class="card-body">
            <h6 class="card-title">Account Info</h6>
            <div class="mb-2"><i class="bi bi-envelope me-2 text-gold"></i><?= e($user['email']) ?></div>
            <?php if ($user['phone']): ?><div class="mb-2"><i class="bi bi-telephone me-2 text-gold"></i><?= e($user['phone']) ?></div><?php endif; ?>
            <div class="mb-0"><i class="bi bi-clock me-2 text-gold"></i>Last login: <?= $user['last_login'] ? timeAgo($user['last_login']) : 'Never' ?></div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Edit Profile</h5>
            <form method="POST" class="needs-validation" novalidate>
                <?= csrfField() ?>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" class="form-control" value="<?= e($user['full_name']) ?>" disabled></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
                    <div class="col-md-6"><label class="form-label">Phone</label><input type="tel" class="form-control" value="<?= e($user['phone'] ?? '') ?>" disabled></div>
                    <div class="col-md-6"><label class="form-label">Role</label><input type="text" class="form-control" value="<?= e($user['role_name']) ?>" disabled></div>
                </div>
                <div class="mt-3"><a href="change-password.php" class="btn btn-secondary"><i class="bi bi-shield-lock me-2"></i>Change Password</a></div>
            </form>
        </div></div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
