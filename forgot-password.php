<?php
/**
 * YCBN DMS - Forgot Password
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeEmail($_POST['email'] ?? '');
    if ($email) { $success = true; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | <?= e(APP_SHORT_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="<?= ASSETS_URL ?>/css/custom.css?v=<?= e(APP_VERSION) ?>" rel="stylesheet">
</head>
<body class="login-page">
    <div style="position:fixed;inset:0;z-index:0;overflow:hidden;"><div style="position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(ellipse at 30% 20%, rgba(197,160,89,0.06) 0%, transparent 50%),radial-gradient(ellipse at 70% 80%, rgba(96,165,250,0.04) 0%, transparent 50%);"></div></div>
    
    <div class="login-card">
        <div class="text-center">
            <a href="login.php" class="d-inline-flex align-items-center gap-2 mb-3" style="color:var(--gold-primary);font-size:13px;"><i class="bi bi-arrow-left"></i>Back to Login</a>
            <div class="login-logo"><i class="bi bi-key"></i></div>
            <h1 class="login-title">Reset Password</h1>
            <p class="login-subtitle">Enter your email and we'll send you a reset link</p>
        </div>
        
        <?php if ($success): ?>
        <div class="text-center py-4">
            <i class="bi bi-check-circle" style="font-size:48px;color:var(--success)"></i>
            <p class="mt-3" style="color:var(--text-secondary)">If an account exists with this email, you will receive password reset instructions.</p>
        </div>
        <?php else: ?>
        <form method="POST" novalidate>
            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:rgba(255,255,255,0.04);border-color:rgba(255,255,255,0.08);color:var(--text-muted);"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required style="border-left:0;">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-2"></i>Send Reset Link</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
