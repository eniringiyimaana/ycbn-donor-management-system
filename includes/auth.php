<?php
/**
 * YCBN Donor Management System - Authentication
 * Session management, login, logout
 */

if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';

// Session configuration
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', '1');
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);

if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', '1');
}

session_name('ycbn_session');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Idle timeout check
if (isset($_SESSION['last_activity']) && isset($_SESSION['user_id'])) {
    if (time() - $_SESSION['last_activity'] > 1800) { // 30 minutes idle
        $userId = $_SESSION['user_id'];
        session_destroy();
        // Log the timeout
        require_once __DIR__ . '/audit.php';
        logAction($userId, 'logout', 'auth', null, 'session_timeout', ['reason' => 'Idle timeout']);
        header('Location: ' . APP_URL . '/login.php?timeout=1');
        exit;
    }
}

// Update last activity
if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

/**
 * Require authentication - redirect to login if not logged in
 */
function requireAuth(): void {
    if (!isLoggedIn()) {
        $currentUrl = urlencode($_SERVER['REQUEST_URI'] ?? '/');
        header('Location: ' . APP_URL . '/login.php?redirect=' . $currentUrl);
        exit;
    }
}

/**
 * Get current user ID
 */
function currentUserId(): int {
    return $_SESSION['user_id'] ?? 0;
}

/**
 * Get current user role ID
 */
function currentUserRoleId(): int {
    return $_SESSION['role_id'] ?? 0;
}

/**
 * Get current user data
 */
function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    
    $user = Database::selectOne(
        "SELECT u.*, r.name as role_name 
         FROM users u 
         JOIN roles r ON u.role_id = r.id 
         WHERE u.id = ?",
        [currentUserId()]
    );
    return $user;
}

/**
 * Authenticate user with email and password
 */
function authenticate(string $email, string $password): array {
    require_once __DIR__ . '/audit.php';
    
    // Rate limiting
    $rateKey = 'login_' . getClientIp();
    if (!checkRateLimit($rateKey, MAX_LOGIN_ATTEMPTS, LOCKOUT_DURATION * 60)) {
        return ['success' => false, 'error' => 'Too many login attempts. Please try again later.'];
    }
    
    $user = Database::selectOne(
        "SELECT u.*, r.name as role_name 
         FROM users u 
         JOIN roles r ON u.role_id = r.id 
         WHERE u.email = ? AND u.is_active = 1",
        [sanitizeEmail($email)]
    );
    
    if (!$user) {
        incrementRateLimit($rateKey);
        logAction(null, 'failed_login', 'auth', null, 'user', ['email' => $email, 'reason' => 'User not found']);
        return ['success' => false, 'error' => 'Invalid email or password'];
    }
    
    // Check if account is locked
    if ($user['is_locked']) {
        logAction($user['id'], 'failed_login', 'auth', $user['id'], 'user', ['reason' => 'Account locked']);
        return ['success' => false, 'error' => 'Account is locked. Please contact an administrator.'];
    }
    
    // Verify password
    if (!verifyPassword($password, $user['password_hash'])) {
        incrementRateLimit($rateKey);
        
        // Increment login attempts
        Database::execute(
            "UPDATE users SET login_attempts = login_attempts + 1 WHERE id = ?",
            [$user['id']]
        );
        
        // Lock account if max attempts reached
        if ($user['login_attempts'] + 1 >= MAX_LOGIN_ATTEMPTS) {
            Database::execute(
                "UPDATE users SET is_locked = 1 WHERE id = ?",
                [$user['id']]
            );
            logAction($user['id'], 'failed_login', 'auth', $user['id'], 'user', ['reason' => 'Account locked - max attempts']);
            return ['success' => false, 'error' => 'Account locked due to too many failed attempts. Contact administrator.'];
        }
        
        logAction($user['id'], 'failed_login', 'auth', $user['id'], 'user', ['reason' => 'Invalid password', 'attempts' => $user['login_attempts'] + 1]);
        return ['success' => false, 'error' => 'Invalid email or password'];
    }
    
    // Check if password needs rehash
    if (passwordNeedsRehash($user['password_hash'])) {
        $newHash = hashPassword($password);
        Database::execute("UPDATE users SET password_hash = ? WHERE id = ?", [$newHash, $user['id']]);
    }
    
    // Clear login attempts and unlock
    Database::execute(
        "UPDATE users SET login_attempts = 0, is_locked = 0, last_login = NOW() WHERE id = ?",
        [$user['id']]
    );
    
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Set session data
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role_id'] = $user['role_id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role_name'] = $user['role_name'];
    $_SESSION['last_activity'] = time();
    
    // Clear rate limit on success
    unset($_SESSION['rate_limit'][$rateKey]);
    
    // Log successful login
    logAction($user['id'], 'login', 'auth', $user['id'], 'user', ['ip' => getClientIp()]);
    
    // Log login history
    Database::execute(
        "INSERT INTO login_history (user_id, action, ip_address, user_agent) VALUES (?, 'login', ?, ?)",
        [$user['id'], getClientIp(), $_SERVER['HTTP_USER_AGENT'] ?? '']
    );
    
    return ['success' => true, 'user' => $user];
}

/**
 * Logout user
 */
function logout(): void {
    require_once __DIR__ . '/audit.php';
    
    $userId = currentUserId();
    if ($userId) {
        logAction($userId, 'logout', 'auth', $userId, 'user', []);
        Database::execute(
            "INSERT INTO login_history (user_id, action, ip_address, user_agent) VALUES (?, 'logout', ?, ?)",
            [$userId, getClientIp(), $_SERVER['HTTP_USER_AGENT'] ?? '']
        );
    }
    
    // Clear session
    $_SESSION = [];
    
    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
    }
    
    session_destroy();
}

/**
 * Change user password
 */
function changePassword(int $userId, string $currentPassword, string $newPassword): array {
    $user = Database::selectOne("SELECT password_hash FROM users WHERE id = ?", [$userId]);
    if (!$user) {
        return ['success' => false, 'error' => 'User not found'];
    }
    
    if (!verifyPassword($currentPassword, $user['password_hash'])) {
        return ['success' => false, 'error' => 'Current password is incorrect'];
    }
    
    $errors = validatePassword($newPassword);
    if (!empty($errors)) {
        return ['success' => false, 'error' => implode(' ', $errors)];
    }
    
    $hash = hashPassword($newPassword);
    Database::execute(
        "UPDATE users SET password_hash = ?, password_changed_at = NOW() WHERE id = ?",
        [$hash, $userId]
    );
    
    return ['success' => true];
}

/**
 * Reset password (admin function)
 */
function resetPassword(int $userId, string $newPassword): array {
    $errors = validatePassword($newPassword);
    if (!empty($errors)) {
        return ['success' => false, 'error' => implode(' ', $errors)];
    }
    
    $hash = hashPassword($newPassword);
    Database::execute(
        "UPDATE users SET password_hash = ?, password_changed_at = NOW(), login_attempts = 0, is_locked = 0 WHERE id = ?",
        [$hash, $userId]
    );
    
    return ['success' => true];
}
