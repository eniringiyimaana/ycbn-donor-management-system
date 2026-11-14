<?php
/**
 * YCBN DMS - Dashboard API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');
if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorized'], 401); }

$action = sanitize($_GET['action'] ?? '');

switch ($action) {
    case 'summary':
        jsonResponse(['success' => true, 'stats' => getDashboardStats()]);
        break;
    case 'charts':
        jsonResponse(['success' => true, 'monthly' => getMonthlyDonations(), 'donorTypes' => getDonorTypeDistribution()]);
        break;
    case 'recent':
        jsonResponse(['success' => true, 'donations' => getRecentDonations(5), 'donors' => getRecentDonors(5), 'deadlines' => getUpcomingDeadlines(5)]);
        break;
    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
