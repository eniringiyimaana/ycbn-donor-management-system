<?php
/**
 * YCBN DMS - Logout
 * 
 * Logs out the current user and redirects to login page
 */

// Load required files
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Perform logout
logout();

// Redirect to login page with logout message
redirect(APP_URL . '/login.php?logout=1');