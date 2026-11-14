<?php
/**
 * YCBN Donor Management System - Helper Functions
 */

if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

/**
 * Format currency amount
 */
/**
 * Format currency amount
 */
function formatCurrency(float $amount, string $currency = 'USD'): string {
    $symbols = [
        'USD' => '$',
        'UGX' => 'USh',
        'GHS' => 'GH₵',
        'EUR' => '€',
        'GBP' => '£',
        'NGN' => '₦',
        'KES' => 'KSh',
        'TZS' => 'TSh',
        'CAD' => 'C$',
        'AUD' => 'A$',
        'ZAR' => 'R',
        'RWF' => 'FRw',
        'ETB' => 'Br'
    ];
    
    $symbol = $symbols[$currency] ?? $currency . ' ';
    return $symbol . number_format($amount, 2);
}
/**
 * Format date for display
 */
function formatDate(?string $date): string {
    if (!$date) return 'N/A';
    return date(DISPLAY_DATE_FORMAT, strtotime($date));
}

/**
 * Format datetime for display
 */
function formatDateTime(?string $datetime): string {
    if (!$datetime) return 'N/A';
    return date(DISPLAY_DATETIME_FORMAT, strtotime($datetime));
}

/**
 * Format time ago
 */
function timeAgo(?string $datetime): string {
    if (!$datetime) return 'Never';
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hour' . (floor($diff / 3600) > 1 ? 's' : '') . ' ago';
    if ($diff < 604800) return floor($diff / 86400) . ' day' . (floor($diff / 86400) > 1 ? 's' : '') . ' ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' week' . (floor($diff / 604800) > 1 ? 's' : '') . ' ago';
    return date(DISPLAY_DATE_FORMAT, $time);
}

/**
 * Get initials from name
 */
function getInitials(string $name): string {
    $parts = explode(' ', trim($name));
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= strtoupper($part[0] ?? '');
    }
    return $initials;
}

/**
 * Generate avatar color based on name
 */
function getAvatarColor(string $name): string {
    $colors = ['#c5a059', '#4ade80', '#60a5fa', '#f472b6', '#a78bfa', '#fb923c', '#2dd4bf', '#f87171'];
    $hash = crc32($name);
    return $colors[abs($hash) % count($colors)];
}

/**
 * Get status badge HTML
 */
function statusBadge(string $status, string $type = 'default'): string {
    $classes = [
        'default' => [
            'active' => 'badge-gold', 'inactive' => 'badge-gray', 'pending' => 'badge-blue',
            'verified' => 'badge-green', 'rejected' => 'badge-red', 'completed' => 'badge-green',
            'draft' => 'badge-gray', 'submitted' => 'badge-blue', 'under_review' => 'badge-blue',
            'approved' => 'badge-green', 'closed' => 'badge-red', 'open' => 'badge-green',
            'expired' => 'badge-red', 'upcoming' => 'badge-blue', 'ongoing' => 'badge-green',
            'cancelled' => 'badge-red', 'one_time' => 'badge-gold', 'recurring' => 'badge-green',
            'in_kind' => 'badge-blue', 'success' => 'badge-green', 'failed' => 'badge-red',
            'manual' => 'badge-blue', 'scheduled' => 'badge-purple', 'in_progress' => 'badge-blue',
        ],
        'payment' => [
            'cash' => 'bg-green-500', 'bank_transfer' => 'bg-blue-500',
            'mobile_money' => 'bg-purple-500', 'cheque' => 'bg-orange-500', 'other' => 'bg-gray-500'
        ],
        'donation' => [
            'one_time' => 'badge-gold', 'recurring' => 'badge-green', 'in_kind' => 'badge-blue'
        ]
    ];
    
    $badgeClass = $classes[$type][$status] ?? 'badge-gray';
    $displayStatus = ucwords(str_replace('_', ' ', $status));
    return '<span class="badge ' . $badgeClass . '">' . e($displayStatus) . '</span>';
}

/**
 * Get payment method badge
 */
function paymentMethodBadge(string $method): string {
    $icons = [
        'cash' => 'bi-cash',
        'bank_transfer' => 'bi-bank',
        'mobile_money' => 'bi-phone',
        'cheque' => 'bi-journal-text',
        'other' => 'bi-question-circle'
    ];
    $colors = [
        'cash' => 'badge-green',
        'bank_transfer' => 'badge-blue',
        'mobile_money' => 'badge-purple',
        'cheque' => 'badge-orange',
        'other' => 'badge-gray'
    ];
    $display = ucwords(str_replace('_', ' ', $method));
    $color = $colors[$method] ?? 'badge-gray';
    return '<span class="badge ' . $color . '"><i class="bi ' . ($icons[$method] ?? '') . ' me-1"></i>' . e($display) . '</span>';
}

/**
 * Get setting value
 */
function getSetting(string $key, $default = null) {
    $result = Database::selectOne(
        "SELECT setting_value FROM settings WHERE setting_key = ?",
        [$key]
    );
    return $result['setting_value'] ?? $default;
}

/**
 * Get all settings for a group
 */
function getSettingsByGroup(string $group): array {
    $results = Database::select(
        "SELECT setting_key, setting_value FROM settings WHERE setting_group = ?",
        [$group]
    );
    $settings = [];
    foreach ($results as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

/**
 * Update setting value
 */
function updateSetting(string $key, $value): bool {
    return Database::execute(
        "UPDATE settings SET setting_value = ? WHERE setting_key = ?",
        [$value, $key]
    ) > 0;
}

/**
 * Get dashboard statistics
 */
function getDashboardStats(): array {
    return [
        'total_donors' => Database::count('donors', 'is_active = 1'),
        'total_donations' => Database::count('donations'),
        'total_amount' => Database::sum('donations', 'amount', "status = 'verified'"),
        'active_campaigns' => Database::count('campaigns', "status = 'active'"),
        'active_partners' => Database::count('partnerships', "status = 'active'"),
        'pending_verifications' => Database::count('donations', "status = 'pending'"),
        'this_month_amount' => Database::sum('donations', 'amount', "status = 'verified' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())"),
        'total_grants' => Database::count('grants'),
        'active_grants' => Database::count('grants', "status = 'active'"),
        'total_users' => Database::count('users', 'is_active = 1'),
        'recent_donors_count' => Database::count('donors', 'created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)'),
    ];
}

/**
 * Get monthly donation data for charts
 */
function getMonthlyDonations(int $year = null): array {
    $year = $year ?? date('Y');
    $results = Database::select(
        "SELECT 
            MONTH(created_at) as month,
            COALESCE(SUM(amount), 0) as total
         FROM donations
         WHERE YEAR(created_at) = ? AND status = 'verified'
         GROUP BY MONTH(created_at)
         ORDER BY month",
        [$year]
    );
    
    $months = array_fill(1, 12, 0);
    foreach ($results as $row) {
        $months[(int)$row['month']] = (float)$row['total'];
    }
    return array_values($months);
}

/**
 * Get donor type distribution
 */
function getDonorTypeDistribution(): array {
    return Database::select(
        "SELECT donor_type, COUNT(*) as count FROM donors WHERE is_active = 1 GROUP BY donor_type"
    );
}

/**
 * Get recent donations
 */
function getRecentDonations(int $limit = 5): array {
    return Database::select(
        "SELECT d.*, CONCAT(COALESCE(dr.first_name, ''), ' ', COALESCE(dr.last_name, ''), COALESCE(dr.organization_name, '')) as donor_name
         FROM donations d
         JOIN donors dr ON d.donor_id = dr.id
         ORDER BY d.created_at DESC
         LIMIT ?",
        [$limit]
    );
}

/**
 * Get recent donors
 */
function getRecentDonors(int $limit = 5): array {
    return Database::select(
        "SELECT * FROM donors WHERE is_active = 1 ORDER BY created_at DESC LIMIT ?",
        [$limit]
    );
}

/**
 * Get upcoming deadlines
 */
function getUpcomingDeadlines(int $limit = 5): array {
    $deadlines = [];
    
    // Grant reporting deadlines
    $grants = Database::select(
        "SELECT title, next_reporting_deadline as deadline, 'Grant Report' as type
         FROM grants
         WHERE status = 'active' AND next_reporting_deadline >= CURDATE()
         ORDER BY next_reporting_deadline
         LIMIT ?",
        [$limit]
    );
    $deadlines = array_merge($deadlines, $grants);
    
    // Campaign end dates
    $campaigns = Database::select(
        "SELECT name as title, end_date as deadline, 'Campaign End' as type
         FROM campaigns
         WHERE status = 'active' AND end_date >= CURDATE()
         ORDER BY end_date
         LIMIT ?",
        [$limit]
    );
    $deadlines = array_merge($deadlines, $campaigns);
    
    // Funding opportunity deadlines
    $opps = Database::select(
        "SELECT title, deadline, 'Proposal Deadline' as type
         FROM funding_opportunities
         WHERE status IN ('researching', 'applying') AND deadline >= CURDATE()
         ORDER BY deadline
         LIMIT ?",
        [$limit]
    );
    $deadlines = array_merge($deadlines, $opps);
    
    // Sort by deadline and limit
    usort($deadlines, function($a, $b) {
        return strcmp($a['deadline'], $b['deadline']);
    });
    
    return array_slice($deadlines, 0, $limit);
}

/**
 * Get days remaining color class
 */
function deadlineColor(?string $deadline): string {
    if (!$deadline) return 'text-muted';
    $days = (strtotime($deadline) - time()) / 86400;
    if ($days < 7) return 'text-red-400';
    if ($days < 14) return 'text-yellow-400';
    return 'text-green-400';
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 50): string {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Build pagination HTML
 */
function pagination(array $paginator, string $baseUrl): string {
    if ($paginator['totalPages'] <= 1) return '';
    
    $html = '<nav aria-label="Page navigation"><ul class="pagination">';
    
    // Previous
    $prevClass = $paginator['hasPrev'] ? '' : ' disabled';
    $html .= '<li class="page-item' . $prevClass . '">';
    $html .= '<a class="page-link" href="' . $baseUrl . '&page=' . ($paginator['page'] - 1) . '">&laquo;</a></li>';
    
    // Page numbers
    $start = max(1, $paginator['page'] - 2);
    $end = min($paginator['totalPages'], $paginator['page'] + 2);
    
    if ($start > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=1">1</a></li>';
        if ($start > 2) $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $paginator['page'] ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . $baseUrl . '&page=' . $i . '">' . $i . '</a></li>';
    }
    
    if ($end < $paginator['totalPages']) {
        if ($end < $paginator['totalPages'] - 1) $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=' . $paginator['totalPages'] . '">' . $paginator['totalPages'] . '</a></li>';
    }
    
    // Next
    $nextClass = $paginator['hasNext'] ? '' : ' disabled';
    $html .= '<li class="page-item' . $nextClass . '">';
    $html .= '<a class="page-link" href="' . $baseUrl . '&page=' . ($paginator['page'] + 1) . '">&raquo;</a></li>';
    
    $html .= '</ul></nav>';
    return $html;
}

/**
 * Generate unique filename
 */
function generateFilename(string $prefix, string $extension): string {
    return $prefix . '_' . date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

/**
 * Safe redirect
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Flash message
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Get countries list
 */
function getCountries(): array {
    return [
        'Ghana' => 'Ghana',
        'Nigeria' => 'Nigeria',
        'United States' => 'United States',
        'United Kingdom' => 'United Kingdom',
        'Canada' => 'Canada',
        'Australia' => 'Australia',
        'Germany' => 'Germany',
        'France' => 'France',
        'South Africa' => 'South Africa',
        'Kenya' => 'Kenya',
        'Ivory Coast' => 'Ivory Coast',
        'Senegal' => 'Senegal',
        'Netherlands' => 'Netherlands',
        'Switzerland' => 'Switzerland',
        'Other' => 'Other'
    ];
}

/**
 * Get currencies list
 */
/**
 * Get currencies list
 */
function getCurrencies(): array {
    return [
        'USD' => 'US Dollar ($)',
        'UGX' => 'Ugandan Shilling (USh)',
        'GHS' => 'Ghana Cedi (GH₵)',
        'EUR' => 'Euro (€)',
        'GBP' => 'British Pound (£)',
        'NGN' => 'Nigerian Naira (₦)',
        'KES' => 'Kenyan Shilling (KSh)',
        'TZS' => 'Tanzanian Shilling (TSh)',
        'CAD' => 'Canadian Dollar (C$)',
        'AUD' => 'Australian Dollar (A$)',
        'ZAR' => 'South African Rand (R)',
        'RWF' => 'Rwandan Franc (FRw)',
        'ETB' => 'Ethiopian Birr (Br)'
    ];
}

/**
 * Get default currencies list
 */
function getDefaultCurrencies(): array {
    return [
        'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
        'UGX' => ['name' => 'Ugandan Shilling', 'symbol' => 'USh'],
        'GHS' => ['name' => 'Ghana Cedi', 'symbol' => 'GH₵'],
        'EUR' => ['name' => 'Euro', 'symbol' => '€'],
        'GBP' => ['name' => 'British Pound', 'symbol' => '£'],
        'NGN' => ['name' => 'Nigerian Naira', 'symbol' => '₦'],
        'KES' => ['name' => 'Kenyan Shilling', 'symbol' => 'KSh'],
        'TZS' => ['name' => 'Tanzanian Shilling', 'symbol' => 'TSh'],
        'CAD' => ['name' => 'Canadian Dollar', 'symbol' => 'C$'],
        'AUD' => ['name' => 'Australian Dollar', 'symbol' => 'A$'],
        'ZAR' => ['name' => 'South African Rand', 'symbol' => 'R'],
        'RWF' => ['name' => 'Rwandan Franc', 'symbol' => 'FRw'],
        'ETB' => ['name' => 'Ethiopian Birr', 'symbol' => 'Br']
    ];
}

/**
 * Get currency symbol
 */
function getCurrencySymbol(string $currency): string {
    $symbols = [
        'USD' => '$',
        'UGX' => 'USh',
        'GHS' => 'GH₵',
        'EUR' => '€',
        'GBP' => '£',
        'NGN' => '₦',
        'KES' => 'KSh',
        'TZS' => 'TSh',
        'CAD' => 'C$',
        'AUD' => 'A$',
        'ZAR' => 'R',
        'RWF' => 'FRw',
        'ETB' => 'Br'
    ];
    
    return $symbols[$currency] ?? $currency . ' ';
}


/**
 * Get the current theme
 */
function getCurrentTheme(): string {
    $theme = getSetting('app_theme', 'dark');
    
    // Handle system preference
    if ($theme === 'system') {
        // Check if user has a preference in localStorage via JavaScript
        // Default to dark if no preference
        return 'dark';
    }
    
    return $theme;
}

/**
 * Get the accent color
 */
function getAccentColor(): string {
    return getSetting('app_accent', 'gold');
}

/**
 * Get CSS variables for the current theme
 */
function getThemeCss(): string {
    $theme = getCurrentTheme();
    $accent = getAccentColor();
    
    $css = '';
    
    // Theme colors
    if ($theme === 'dark') {
        $css .= "
            :root {
                --bg-primary: #1e1e1e;
                --bg-secondary: #242424;
                --bg-elevated: #2a2a2a;
                --bg-sidebar: #1a1a1a;
                --text-primary: #e8e8e8;
                --text-secondary: #c5c5c5;
                --text-muted: #888888;
                --border-subtle: rgba(255,255,255,0.06);
            }
        ";
    } else {
        $css .= "
            :root {
                --bg-primary: #f5f5f5;
                --bg-secondary: #ffffff;
                --bg-elevated: #fafafa;
                --bg-sidebar: #ffffff;
                --text-primary: #1a1a1a;
                --text-secondary: #333333;
                --text-muted: #666666;
                --border-subtle: rgba(0,0,0,0.08);
            }
        ";
    }
    
    // Accent colors
    $accentColors = [
        'gold' => [
            'primary' => '#c5a059',
            'hover' => '#d4b76a',
            'muted' => '#8a7340',
            'rgb' => '197,160,89'
        ],
        'blue' => [
            'primary' => '#3b82f6',
            'hover' => '#60a5fa',
            'muted' => '#2563eb',
            'rgb' => '59,130,246'
        ],
        'green' => [
            'primary' => '#22c55e',
            'hover' => '#4ade80',
            'muted' => '#16a34a',
            'rgb' => '34,197,94'
        ],
        'purple' => [
            'primary' => '#8b5cf6',
            'hover' => '#a78bfa',
            'muted' => '#7c3aed',
            'rgb' => '139,92,246'
        ],
        'red' => [
            'primary' => '#ef4444',
            'hover' => '#f87171',
            'muted' => '#dc2626',
            'rgb' => '239,68,68'
        ],
        'orange' => [
            'primary' => '#f97316',
            'hover' => '#fb923c',
            'muted' => '#ea580c',
            'rgb' => '249,115,22'
        ]
    ];
    
    $accentColor = $accentColors[$accent] ?? $accentColors['gold'];
    
    $css .= "
        :root {
            --gold-primary: {$accentColor['primary']};
            --gold-hover: {$accentColor['hover']};
            --gold-muted: {$accentColor['muted']};
            --gold-rgb: {$accentColor['rgb']};
            --border-gold: rgba({$accentColor['rgb']}, 0.3);
        }
    ";
    
    // Sidebar style
    $sidebarStyle = getSetting('sidebar_style', 'default');
    if ($sidebarStyle === 'compact') {
        $css .= "
            :root {
                --sidebar-width: 200px;
            }
        ";
    } elseif ($sidebarStyle === 'expanded') {
        $css .= "
            :root {
                --sidebar-width: 300px;
            }
        ";
    }
    
    return $css;
}


