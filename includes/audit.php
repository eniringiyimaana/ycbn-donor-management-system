<?php
/**
 * YCBN Donor Management System - Audit Logging
 */

if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

require_once __DIR__ . '/database.php';

/**
 * Log an action to the audit log
 */
function logAction(
    ?int $userId,
    string $action,
    string $module,
    ?int $recordId = null,
    ?string $recordType = null,
    ?array $details = null,
    ?array $oldValues = null,
    ?array $newValues = null
): void {
    try {
        Database::execute(
            "INSERT INTO audit_logs 
             (user_id, action, module, record_id, record_type, old_values, new_values, description, ip_address, user_agent) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $userId,
                $action,
                $module,
                $recordId,
                $recordType,
                $oldValues ? json_encode($oldValues) : null,
                $newValues ? json_encode($newValues) : null,
                $details ? json_encode($details) : null,
                getClientIp(),
                $_SERVER['HTTP_USER_AGENT'] ?? null
            ]
        );
    } catch (Exception $e) {
        error_log("Audit logging failed: " . $e->getMessage());
    }
}

/**
 * Get audit logs with pagination
 */
function getAuditLogs(
    ?string $action = null,
    ?string $module = null,
    ?int $userId = null,
    ?string $dateFrom = null,
    ?string $dateTo = null,
    int $page = 1,
    int $perPage = 25
): array {
    $where = [];
    $params = [];
    
    if ($action) {
        $where[] = "al.action = ?";
        $params[] = $action;
    }
    if ($module) {
        $where[] = "al.module = ?";
        $params[] = $module;
    }
    if ($userId) {
        $where[] = "al.user_id = ?";
        $params[] = $userId;
    }
    if ($dateFrom) {
        $where[] = "al.created_at >= ?";
        $params[] = $dateFrom . ' 00:00:00';
    }
    if ($dateTo) {
        $where[] = "al.created_at <= ?";
        $params[] = $dateTo . ' 23:59:59';
    }
    
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    
    return Database::paginate(
        "SELECT al.*, u.full_name as user_name, u.email as user_email
         FROM audit_logs al
         LEFT JOIN users u ON al.user_id = u.id
         {$whereClause}
         ORDER BY al.created_at DESC",
        $params,
        $page,
        $perPage
    );
}

/**
 * Get audit statistics for dashboard
 */
function getAuditStats(): array {
    $today = date('Y-m-d');
    
    return [
        'total_today' => Database::count('audit_logs', 'DATE(created_at) = ?', [$today]),
        'failed_logins' => Database::count('audit_logs', 'action = ? AND DATE(created_at) = ?', ['failed_login', $today]),
        'creations' => Database::count('audit_logs', 'action = ? AND DATE(created_at) = ?', ['create', $today]),
        'updates' => Database::count('audit_logs', 'action = ? AND DATE(created_at) = ?', ['update', $today]),
        'deletions' => Database::count('audit_logs', 'action = ? AND DATE(created_at) = ?', ['delete', $today]),
    ];
}
