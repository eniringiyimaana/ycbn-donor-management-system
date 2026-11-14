<?php
/**
 * YCBN Donor Management System - Configuration
 * Database and application settings
 */

// Prevent direct access
if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

// Error reporting (disable in production)
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '1');

// Database configuration
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'ycbn_dms');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('APP_NAME', 'YCBN Donor Management System');
define('APP_SHORT_NAME', 'YCBN DMS');
define('APP_VERSION', '1.0.0');

// Fix: Get the base path correctly
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$basePath = rtrim($scriptDir, '/') . '/';
define('APP_BASE_PATH', $basePath);

// Fix: APP_URL with correct subdirectory
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
define('APP_URL', $protocol . '://' . $host . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

define('APP_TIMEZONE', 'Africa/Accra');

// Path definitions
define('BASE_PATH', dirname(__DIR__));
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('ASSETS_URL', APP_URL . '/assets');
define('UPLOADS_URL', APP_URL . '/uploads');

// Upload directories
define('UPLOAD_RECEIPTS', UPLOADS_PATH . '/receipts');
define('UPLOAD_MOUS', UPLOADS_PATH . '/mous');
define('UPLOAD_AGREEMENTS', UPLOADS_PATH . '/agreements');
define('UPLOAD_PROPOSALS', UPLOADS_PATH . '/proposals');
define('UPLOAD_REPORTS', UPLOADS_PATH . '/reports');
define('UPLOAD_DONORS', UPLOADS_PATH . '/donors');
define('UPLOAD_CAMPAIGNS', UPLOADS_PATH . '/campaigns');
define('UPLOAD_DOCUMENTS', UPLOADS_PATH . '/documents');
define('UPLOAD_BACKUPS', UPLOADS_PATH . '/backups');

// Security settings
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 30); // minutes

// Password policy
define('PWD_MIN_LENGTH', 8);
define('PWD_REQUIRE_UPPERCASE', true);
define('PWD_REQUIRE_LOWERCASE', true);
define('PWD_REQUIRE_NUMBERS', true);
define('PWD_REQUIRE_SPECIAL', true);

// File upload settings
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES', [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'text/csv',
    'application/zip'
]);

// Pagination
define('DEFAULT_PAGE_SIZE', 25);
define('PAGE_SIZE_OPTIONS', [10, 25, 50, 100]);

// Date format
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'M d, Y');
define('DISPLAY_DATETIME_FORMAT', 'M d, Y h:i A');

// Set timezone
date_default_timezone_set(APP_TIMEZONE);