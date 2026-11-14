<?php
/**
 * YCBN DMS - Reports API
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';

header('Content-Type: application/json');
if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorized'], 401); }
requirePermission('reports_view');

$action = sanitize($_GET['action'] ?? '');
$type = sanitize($_GET['type'] ?? 'donation');
$format = sanitize($_GET['format'] ?? 'csv');

if ($action === 'export' && hasPermission('reports_export')) {
    $filename = 'ycbn_' . $type . '_report_' . date('Y-m-d') . '.' . $format;
    $data = [];
    $headers = [];
    
    switch ($type) {
        case 'donor':
            $headers = ['ID', 'Type', 'First Name', 'Last Name', 'Organization', 'Email', 'Phone', 'Country', 'Total Donated'];
            $data = Database::select("SELECT d.id, d.donor_type, d.first_name, d.last_name, d.organization_name, d.email, d.phone, d.country, COALESCE(SUM(dn.amount),0) as total FROM donors d LEFT JOIN donations dn ON d.id=dn.donor_id AND dn.status='verified' WHERE d.is_active=1 GROUP BY d.id ORDER BY total DESC");
            break;
        case 'donation':
            $headers = ['Receipt #', 'Donor', 'Amount', 'Currency', 'Type', 'Method', 'Status', 'Date'];
            $data = Database::select("SELECT d.receipt_number, CONCAT(COALESCE(dr.first_name,''),' ',COALESCE(dr.last_name,''),COALESCE(dr.organization_name,'')) as donor, d.amount, d.currency, d.donation_type, d.payment_method, d.status, d.created_at FROM donations d LEFT JOIN donors dr ON d.donor_id=dr.id ORDER BY d.created_at DESC");
            break;
        case 'campaign':
            $headers = ['Name', 'Goal', 'Raised', 'Currency', 'Start', 'End', 'Status'];
            $data = Database::select("SELECT name, goal_amount, amount_raised, currency, start_date, end_date, status FROM campaigns ORDER BY created_at DESC");
            break;
        case 'proposal':
            $headers = ['Title', 'Status', 'Amount', 'Currency', 'Submission Date'];
            $data = Database::select("SELECT p.title, p.status, p.amount_requested, p.currency, p.submission_date, o.funder FROM proposals p LEFT JOIN funding_opportunities o ON p.opportunity_id=o.id ORDER BY p.created_at DESC");
            break;
        case 'grant':
            $headers = ['Title', 'Funder', 'Amount', 'Currency', 'Type', 'Start', 'End', 'Status'];
            $data = Database::select("SELECT title, funder, amount, currency, grant_type, start_date, end_date, status FROM grants ORDER BY created_at DESC");
            break;
        case 'partner':
            $headers = ['Organization', 'Contact', 'Type', 'Status', 'Start', 'End'];
            $data = Database::select("SELECT organization_name, contact_person, partnership_type, status, start_date, end_date FROM partnerships ORDER BY created_at DESC");
            break;
    }
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $fp = fopen('php://output', 'w');
    fputcsv($fp, $headers);
    foreach ($data as $row) { fputcsv($fp, array_values($row)); }
    fclose($fp);
    exit;
}

jsonResponse(['error' => 'Invalid action'], 400);
