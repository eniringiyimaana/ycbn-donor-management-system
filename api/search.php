<?php
/**
 * YCBN DMS - Global Search API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');
if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorized'], 401); }

$q = sanitize($_GET['q'] ?? '');
if (strlen($q) < 2) { jsonResponse(['success' => true, 'results' => []]); }

$p = "%$q%";
$results = [];

// Donors
$donors = Database::select("SELECT id, first_name, last_name, organization_name, donor_type FROM donors WHERE is_active=1 AND (first_name LIKE ? OR last_name LIKE ? OR organization_name LIKE ? OR email LIKE ?) LIMIT 5", [$p,$p,$p,$p]);
foreach ($donors as $d) {
    $results[] = ['type' => 'Donor', 'text' => ($d['donor_type']==='individual'?$d['first_name'].' '.$d['last_name']:$d['organization_name']), 'url' => 'donor-profile.php?id='.$d['id'], 'icon' => '<i class="bi bi-person me-2"></i>'];
}

// Campaigns
$campaigns = Database::select("SELECT id, name FROM campaigns WHERE name LIKE ? LIMIT 3", [$p]);
foreach ($campaigns as $c) {
    $results[] = ['type' => 'Campaign', 'text' => $c['name'], 'url' => 'campaign-detail.php?id='.$c['id'], 'icon' => '<i class="bi bi-megaphone me-2"></i>'];
}

// Grants
$grants = Database::select("SELECT id, title FROM grants WHERE title LIKE ? OR funder LIKE ? LIMIT 3", [$p,$p]);
foreach ($grants as $g) {
    $results[] = ['type' => 'Grant', 'text' => $g['title'], 'url' => 'grant-detail.php?id='.$g['id'], 'icon' => '<i class="bi bi-award me-2"></i>'];
}

jsonResponse(['success' => true, 'results' => $results]);
