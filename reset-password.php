<?php
/**
 * YCBN DMS - Reset Password
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Password | <?= e(APP_SHORT_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="<?= ASSETS_URL ?>/css/custom.css?v=<?= e(APP_VERSION) ?>" rel="stylesheet">
</head>
<body class="login-page">
    <div style="position:fixed;inset:0;z-index:0;overflow:hidden;"><div style="position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(ellipse at 30% 20%, rgba(197,160,89,0.06) 0%, transparent 50%),radial-gradient(ellipse at 70% 80%, rgba(96,165,250,0.04) 0%, transparent 50%);"></div></div>
    <div class="login-card">
        <div class="text-center">
            <div class="login-logo"><i class="bi bi-shield-lock"></i></div>
            <h1 class="login-title">Create New Password</h1>
        </div>
        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control password-strength-input" required autofocus>
                <div class="password-strength d-flex gap-1 mt-2"><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div><div class="strength-segment flex-fill" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.06);"></div></div>
                <div class="password-strength-label"></div>
            </div>
            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="<?= ASSETS_URL ?>/js/custom.js?v=<?= e(APP_VERSION) ?>"></script>
</body>
</html>
