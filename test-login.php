<?php
// test-login.php - TEMPORARY - remove after testing
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Simple bypass - check hardcoded credentials
    if ($email === 'admin@ycbn.org' && $password === 'Admin@123') {
        // Create session directly
        session_start();
        $_SESSION['user_id'] = 1;
        $_SESSION['role_id'] = 1;
        $_SESSION['user_name'] = 'System Administrator';
        $_SESSION['user_email'] = 'admin@ycbn.org';
        $_SESSION['last_activity'] = time();
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Test Login</title></head>
<body>
    <form method="POST">
        <input type="email" name="email" value="admin@ycbn.org">
        <input type="password" name="password" value="Admin@123">
        <button type="submit">Login</button>
    </form>
</body>
</html>