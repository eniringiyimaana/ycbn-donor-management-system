<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/security.php';

$hash = hashPassword('Admin@123');
Database::execute(
    "UPDATE users SET password_hash = ? WHERE email = 'admin@ycbn.org'",
    [$hash]
);
echo "Password updated successfully!\n";
echo "New hash: " . $hash . "\n";
echo "\nLogin with:\n";
echo "Email: admin@ycbn.org\n";
echo "Password: Admin@123\n";
?>