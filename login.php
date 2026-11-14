<?php
/**
 * YCBN DMS - Login Page
 * PHP 8.5+ Compatible
 */

// Enable error reporting for debugging
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php'; // <-- ADD THIS LINE

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeEmail($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (!$email || !$password) {
        $error = 'Please enter both email and password';
    } else {
        $result = authenticate($email, $password);
        if ($result['success']) {
            $redirect = $_GET['redirect'] ?? 'dashboard.php';
            redirect(APP_URL . '/' . ltrim($redirect, '/'));
        } else {
            $error = $result['error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= e(APP_SHORT_NAME) ?></title>
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #1e1e1e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            background: 
                radial-gradient(ellipse at 30% 20%, rgba(197,160,89,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 70% 80%, rgba(96,165,250,0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(74,222,128,0.03) 0%, transparent 60%);
            animation: bgPulse 20s ease-in-out infinite;
        }
        
        @keyframes bgPulse {
            0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.8; }
            50% { transform: rotate(2deg) scale(1.05); opacity: 1; }
        }
        
        /* Floating Particles */
        .particles {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(197,160,89,0.15);
            border-radius: 50%;
            animation: float linear infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10vh) rotate(720deg); opacity: 0; }
        }
        
        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: rgba(36, 36, 36, 0.85);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 48px 40px;
            box-shadow: 0 24px 80px rgba(0,0,0,0.6);
            animation: slideUp 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        .login-logo {
            width: 72px;
            height: 72px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(197,160,89,0.12);
            border-radius: 18px;
            color: #c5a059;
            font-size: 32px;
            font-weight: 700;
            border: 1px solid rgba(197,160,89,0.15);
            transition: all 0.3s ease;
        }
        
        .login-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 32px rgba(197,160,89,0.15);
        }
        
        .login-title {
            font-size: 28px;
            font-weight: 300;
            color: #e8e8e8;
            text-align: center;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }
        
        .login-subtitle {
            font-size: 14px;
            color: #888;
            text-align: center;
            margin-bottom: 32px;
        }
        
        /* Form Styles */
        .form-label {
            color: #c5c5c5;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        
        .input-group-text {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-right: none;
            color: #888;
            padding: 10px 14px;
        }
        
        .form-control {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 0 10px 10px 0;
            color: #e8e8e8;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            background: rgba(255,255,255,0.06);
            border-color: rgba(197,160,89,0.5);
            box-shadow: 0 0 0 3px rgba(197,160,89,0.1);
            color: #e8e8e8;
            outline: none;
        }
        
        .form-control::placeholder {
            color: #666;
        }
        
        .form-control.is-invalid {
            border-color: #f87171;
            box-shadow: 0 0 0 3px rgba(248,113,113,0.1);
        }
        
        .toggle-password {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-left: none;
            border-radius: 0 10px 10px 0;
            color: #888;
            cursor: pointer;
            padding: 10px 14px;
            transition: color 0.2s ease;
        }
        
        .toggle-password:hover {
            color: #c5a059;
        }
        
        .form-check-input {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            cursor: pointer;
        }
        
        .form-check-input:checked {
            background-color: #c5a059;
            border-color: #c5a059;
        }
        
        .form-check-label {
            color: #888;
            font-size: 13px;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #c5a059, #b08d4b);
            border: none;
            color: #1e1e1e;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            border-radius: 10px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 16px rgba(197,160,89,0.2);
            width: 100%;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(197,160,89,0.3);
            background: linear-gradient(135deg, #d4b76a, #c5a059);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-primary i {
            font-size: 18px;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-danger {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.2);
            color: #f87171;
        }
        
        .alert-success {
            background: rgba(74,222,128,0.1);
            border: 1px solid rgba(74,222,128,0.2);
            color: #4ade80;
        }
        
        .alert-warning {
            background: rgba(251,191,36,0.1);
            border: 1px solid rgba(251,191,36,0.2);
            color: #fbbf24;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #666;
        }
        
        .login-footer a {
            color: #c5a059;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .login-footer a:hover {
            color: #d4b76a;
        }
        
        .login-footer .divider {
            color: #444;
            margin: 0 8px;
        }
        
        .login-security {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            font-size: 11px;
            color: #666;
        }
        
        .login-security i {
            color: #4ade80;
            margin-right: 6px;
        }
        
        /* Demo Credentials */
        .demo-creds {
            margin-top: 16px;
            padding: 12px 16px;
            background: rgba(197,160,89,0.06);
            border: 1px solid rgba(197,160,89,0.1);
            border-radius: 10px;
            font-size: 12px;
            color: #888;
            text-align: center;
        }
        
        .demo-creds strong {
            color: #c5a059;
        }
        
        .demo-creds .cred {
            display: inline-block;
            background: rgba(255,255,255,0.04);
            padding: 2px 10px;
            border-radius: 4px;
            margin: 0 4px;
            font-family: 'Courier New', monospace;
            color: #c5c5c5;
        }
        
        @media (max-width: 480px) {
            .login-card { padding: 32px 24px; margin: 16px; }
            .login-title { font-size: 24px; }
            .login-logo { width: 60px; height: 60px; font-size: 26px; }
        }
    </style>
</head>
<body>
    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>
    
    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">YCBN</div>
        
        <!-- Title -->
        <h1 class="login-title">Welcome Back</h1>
        <p class="login-subtitle">Sign in to <?= e(APP_SHORT_NAME) ?></p>
        
        <!-- Error Messages -->
        <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <?= e($error) ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['timeout'])): ?>
        <div class="alert alert-warning">
            <i class="bi bi-clock-fill"></i>
            Your session has expired. Please sign in again.
        </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['logout'])): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            You have been successfully logged out.
        </div>
        <?php endif; ?>
        
        <!-- Login Form -->
        <form method="POST" action="login.php<?= isset($_GET['redirect']) ? '?redirect=' . e(urlencode($_GET['redirect'])) : '' ?>" novalidate>
            <?= csrfField() ?>
            
            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control <?= $error ? 'is-invalid' : '' ?>" 
                        placeholder="Enter your email" 
                        required 
                        autofocus
                        value="<?= e($_POST['email'] ?? '') ?>"
                    >
                </div>
            </div>
            
            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="form-control <?= $error ? 'is-invalid' : '' ?>" 
                        placeholder="Enter your password" 
                        required
                    >
                    <button class="toggle-password" type="button" onclick="togglePassword()">
                        <i class="bi bi-eye" id="passwordToggleIcon"></i>
                    </button>
                </div>
            </div>
            
            <!-- Remember Me & Forgot Password -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="forgot-password.php" style="font-size:13px;color:#c5a059;text-decoration:none;">
                    Forgot Password?
                </a>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-primary">
                <i class="bi bi-box-arrow-in-right"></i>
                Sign In
            </button>
        </form>
           
        
        
        <!-- Footer -->
        <div class="login-footer">
            &copy; <?= date('Y') ?> Youth Capacity Building Network
        </div>
    </div>
    
    <!-- Scripts -->
    <script>
        // Generate floating particles
        (function() {
            const container = document.getElementById('particles');
            const count = 20;
            
            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.width = (Math.random() * 4 + 2) + 'px';
                particle.style.height = particle.style.width;
                particle.style.animationDuration = (Math.random() * 20 + 15) + 's';
                particle.style.animationDelay = (Math.random() * 20) + 's';
                particle.style.opacity = Math.random() * 0.5 + 0.1;
                container.appendChild(particle);
            }
        })();
        
        // Toggle password visibility
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('passwordToggleIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
        
        // Enter key support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const form = document.querySelector('form');
                if (form) form.submit();
            }
        });
        
        // Auto-focus on page load
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.querySelector('input[name="email"]');
            if (emailInput) emailInput.focus();
        });
    </script>
</body>
</html>