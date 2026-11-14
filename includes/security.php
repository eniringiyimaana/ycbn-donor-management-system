<?php
/**
 * YCBN Donor Management System - Security Functions
 * XSS protection, CSRF protection, input validation, password hashing
 */

if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

require_once __DIR__ . '/config.php';

/**
 * Escape HTML entities to prevent XSS
 */
function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF token input field HTML
 */
function csrfField(): string {
    $token = generateCsrfToken();
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e($token) . '">';
}

/**
 * Validate CSRF token from request
 */
function validateCsrfToken(?string $token = null): bool {
    if ($token === null) {
        $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    }
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Validate CSRF or die
 */
function requireCsrfToken(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
        if (!validateCsrfToken()) {
            http_response_code(403);
            if (isAjaxRequest()) {
                jsonResponse(['error' => 'Invalid or missing CSRF token']);
            }
            die('Invalid CSRF token');
        }
    }
}

/**
 * Hash password using Argon2ID
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_ARGON2ID, [
        'memory_cost' => 65536,
        'time_cost' => 4,
        'threads' => 3
    ]);
}

/**
 * Verify password
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Check if password needs rehash
 */
function passwordNeedsRehash(string $hash): bool {
    return password_needs_rehash($hash, PASSWORD_ARGON2ID);
}

/**
 * Validate password against policy
 */
function validatePassword(string $password): array {
    $errors = [];
    
    if (strlen($password) < PWD_MIN_LENGTH) {
        $errors[] = "Password must be at least " . PWD_MIN_LENGTH . " characters long";
    }
    if (PWD_REQUIRE_UPPERCASE && !preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
    }
    if (PWD_REQUIRE_LOWERCASE && !preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter";
    }
    if (PWD_REQUIRE_NUMBERS && !preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number";
    }
    if (PWD_REQUIRE_SPECIAL && !preg_match('/[!@#$%^&*(),.?":{}|<>_+\-=\[\]\\;\'/`~]/', $password)) {
        $errors[] = "Password must contain at least one special character";
    }
    
    return $errors;
}

/**
 * Get password strength score (0-4)
 */
function passwordStrength(string $password): int {
    $score = 0;
    if (strlen($password) >= 8) $score++;
    if (strlen($password) >= 12) $score++;
    if (preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password)) $score++;
    if (preg_match('/[0-9]/', $password)) $score++;
    if (preg_match('/[^A-Za-z0-9]/', $password)) $score++;
    return min(4, (int) floor($score / 1.25));
}

/**
 * Sanitize input string
 */
function sanitize(string $input): string {
    return trim(strip_tags($input));
}

/**
 * Sanitize email
 */
function sanitizeEmail(string $email): string {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

/**
 * Validate email format
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate required field
 */
function required(string $value): bool {
    return !empty(trim($value));
}

/**
 * Validate numeric value
 */
function isNumeric($value): bool {
    return is_numeric($value);
}

/**
 * Validate date format
 */
function isValidDate(string $date, string $format = 'Y-m-d'): bool {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Check if request is AJAX
 */
function isAjaxRequest(): bool {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Send JSON response
 */
function jsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
    exit;
}

/**
 * Get client IP address
 */
function getClientIp(): string {
    $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ips = explode(',', $_SERVER[$key]);
            $ip = trim($ips[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

/**
 * Generate random token
 */
function generateToken(int $length = 32): string {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Generate receipt number
 */
function generateReceiptNumber(): string {
    $prefix = 'RCP-' . date('Y') . '-';
    $random = str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
    return $prefix . $random;
}

/**
 * Secure file upload
 */
function secureUpload(array $file, string $directory, array $allowedTypes, int $maxSize = MAX_UPLOAD_SIZE): array {
    $result = ['success' => false, 'path' => '', 'filename' => '', 'error' => ''];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds server limit',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form limit',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temp folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        $result['error'] = $errors[$file['error']] ?? 'Upload failed';
        return $result;
    }
    
    if ($file['size'] > $maxSize) {
        $result['error'] = 'File too large. Maximum size: ' . formatFileSize($maxSize);
        return $result;
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes, true)) {
        $result['error'] = 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes);
        return $result;
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = bin2hex(random_bytes(16)) . '.' . strtolower($ext);
    $uploadPath = rtrim($directory, '/') . '/' . $safeName;
    
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
    
    $realDir = realpath($directory);
    $realDest = realpath(dirname($uploadPath)) ?: $directory;
    if (strpos($realDest, $realDir) !== 0) {
        $result['error'] = 'Invalid destination directory';
        return $result;
    }
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $result['success'] = true;
        $result['path'] = $uploadPath;
        $result['filename'] = $safeName;
        $result['mime'] = $mimeType;
        $result['size'] = $file['size'];
    } else {
        $result['error'] = 'Failed to move uploaded file';
    }
    
    return $result;
}

/**
 * Format file size
 */
function formatFileSize(int $bytes): string {
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

/**
 * Rate limiting check (simple in-memory/session based)
 */
function checkRateLimit(string $key, int $maxAttempts = 5, int $windowSeconds = 60): bool {
    $now = time();
    if (!isset($_SESSION['rate_limit'][$key])) {
        $_SESSION['rate_limit'][$key] = ['attempts' => 0, 'reset_at' => $now + $windowSeconds];
    }
    
    if ($_SESSION['rate_limit'][$key]['reset_at'] < $now) {
        $_SESSION['rate_limit'][$key] = ['attempts' => 0, 'reset_at' => $now + $windowSeconds];
    }
    
    return $_SESSION['rate_limit'][$key]['attempts'] < $maxAttempts;
}

/**
 * Increment rate limit counter
 */
function incrementRateLimit(string $key): void {
    if (isset($_SESSION['rate_limit'][$key])) {
        $_SESSION['rate_limit'][$key]['attempts']++;
    }
}
