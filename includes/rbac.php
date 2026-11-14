<?php
/**
 * YCBN Donor Management System - Role-Based Access Control
 */

if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

require_once __DIR__ . '/database.php';

/**
 * Check if current user has a specific permission
 */
function hasPermission(string $permission): bool {
    if (!isset($_SESSION['user_id'], $_SESSION['role_id'])) {
        return false;
    }
    
    // Admin bypass - role_id 1 has all permissions
    if ($_SESSION['role_id'] === 1) {
        return true;
    }
    
    $result = Database::selectOne(
        "SELECT COUNT(*) as count 
         FROM role_permissions rp
         JOIN permissions p ON rp.permission_id = p.id
         WHERE rp.role_id = ? AND p.name = ?",
        [$_SESSION['role_id'], $permission]
    );
    
    return ($result['count'] ?? 0) > 0;
}

/**
 * Check if user has any of the given permissions
 */
function hasAnyPermission(array $permissions): bool {
    foreach ($permissions as $permission) {
        if (hasPermission($permission)) {
            return true;
        }
    }
    return false;
}

/**
 * Check if user has all of the given permissions
 */
function hasAllPermissions(array $permissions): bool {
    foreach ($permissions as $permission) {
        if (!hasPermission($permission)) {
            return false;
        }
    }
    return true;
}

/**
 * Require a specific permission - die if not authorized
 */
function requirePermission(string $permission): void {
    if (!hasPermission($permission)) {
        http_response_code(403);
        if (isAjaxRequest()) {
            jsonResponse(['error' => 'Access denied: You do not have permission to perform this action']);
        }
        die('<div class="alert alert-danger">Access denied. You do not have permission to access this page.</div>');
    }
}

/**
 * Get all permissions for a role
 */
function getRolePermissions(int $roleId): array {
    return Database::select(
        "SELECT p.id, p.name, p.module, p.description 
         FROM role_permissions rp
         JOIN permissions p ON rp.permission_id = p.id
         WHERE rp.role_id = ?
         ORDER BY p.module, p.name",
        [$roleId]
    );
}

/**
 * Get all available permissions grouped by module
 */
function getAllPermissions(): array {
    $permissions = Database::select(
        "SELECT * FROM permissions ORDER BY module, name"
    );
    
    $grouped = [];
    foreach ($permissions as $perm) {
        $grouped[$perm['module']][] = $perm;
    }
    return $grouped;
}

/**
 * Get all roles
 */
function getRoles(): array {
    return Database::select("SELECT * FROM roles WHERE is_active = 1 ORDER BY name");
}

/**
 * Get role by ID
 */
function getRole(int $roleId): ?array {
    return Database::selectOne("SELECT * FROM roles WHERE id = ?", [$roleId]);
}

/**
 * Assign permissions to role
 */
function assignRolePermissions(int $roleId, array $permissionIds): bool {
    try {
        Database::beginTransaction();
        
        // Remove existing permissions
        Database::execute("DELETE FROM role_permissions WHERE role_id = ?", [$roleId]);
        
        // Insert new permissions
        foreach ($permissionIds as $permId) {
            Database::execute(
                "INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)",
                [$roleId, (int)$permId]
            );
        }
        
        Database::commit();
        return true;
    } catch (Exception $e) {
        Database::rollBack();
        error_log("Failed to assign permissions: " . $e->getMessage());
        return false;
    }
}

/**
 * Navigation items with required permissions
 */
function getNavigation(): array {
    return [
        ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => 'dashboard.php', 'perm' => 'dashboard_view'],
        ['label' => 'Donors', 'icon' => 'bi-people', 'url' => 'donors.php', 'perm' => 'donors_view'],
        ['label' => 'Donations', 'icon' => 'bi-heart', 'url' => 'donations.php', 'perm' => 'donations_view'],
        ['label' => 'Campaigns', 'icon' => 'bi-megaphone', 'url' => 'campaigns.php', 'perm' => 'campaigns_view'],
        ['label' => 'Partners', 'icon' => 'bi-handshake', 'url' => 'partners.php', 'perm' => 'partners_view'],
        ['label' => 'Opportunities', 'icon' => 'bi-briefcase', 'url' => 'opportunities.php', 'perm' => 'opportunities_view'],
        ['label' => 'Proposals', 'icon' => 'bi-file-earmark-text', 'url' => 'proposals.php', 'perm' => 'proposals_view'],
        ['label' => 'Grants', 'icon' => 'bi-award', 'url' => 'grants.php', 'perm' => 'grants_view'],
        ['label' => 'Communications', 'icon' => 'bi-envelope', 'url' => 'communications.php', 'perm' => 'communications_view'],
        ['label' => 'Events', 'icon' => 'bi-calendar-event', 'url' => 'events.php', 'perm' => 'events_view'],
        ['label' => 'Documents', 'icon' => 'bi-folder', 'url' => 'documents.php', 'perm' => 'documents_view'],
        ['label' => 'Reports', 'icon' => 'bi-bar-chart', 'url' => 'reports.php', 'perm' => 'reports_view'],
        ['label' => 'Users', 'icon' => 'bi-shield-lock', 'url' => 'users.php', 'perm' => 'users_view', 'submenu' => [
            ['label' => 'All Users', 'url' => 'users.php', 'perm' => 'users_view'],
            ['label' => 'Roles', 'url' => 'roles.php', 'perm' => 'roles_manage'],
            ['label' => 'Login History', 'url' => 'login-history.php', 'perm' => 'users_view'],
        ]],
        ['label' => 'Audit Logs', 'icon' => 'bi-journal-text', 'url' => 'audit-logs.php', 'perm' => 'audit_view'],
        ['label' => 'Backups', 'icon' => 'bi-database', 'url' => 'backups.php', 'perm' => 'backup_manage'],
        ['label' => 'Settings', 'icon' => 'bi-gear', 'url' => 'settings.php', 'perm' => 'settings_view'],
    ];
}

/**
 * Get filtered navigation based on user permissions
 */
function getFilteredNavigation(): array {
    $nav = getNavigation();
    $filtered = [];
    
    foreach ($nav as $item) {
        if (hasPermission($item['perm'])) {
            if (!empty($item['submenu'])) {
                $item['submenu'] = array_filter($item['submenu'], function($sub) {
                    return hasPermission($sub['perm']);
                });
                if (empty($item['submenu'])) {
                    continue;
                }
            }
            $filtered[] = $item;
        }
    }
    
    return $filtered;
}
