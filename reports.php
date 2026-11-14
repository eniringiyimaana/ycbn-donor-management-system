<?php
/**
 * YCBN DMS - Reports & Analytics
 * Generate and export reports
 */

require_once __DIR__ . '/includes/header.php';
requirePermission('reports_view');

$pageTitle = 'Reports & Analytics';
require_once __DIR__ . '/includes/page-start.php';

// Get data for reports
$donorStats = Database::select("SELECT country, donor_type, COUNT(*) as count FROM donors WHERE is_active = 1 GROUP BY country, donor_type ORDER BY count DESC LIMIT 10");
$monthlyDonations = getMonthlyDonations();
$campaigns = Database::select("SELECT name, goal_amount, amount_raised FROM campaigns ORDER BY amount_raised DESC LIMIT 8");
$proposalStats = Database::select("SELECT status, COUNT(*) as count FROM proposals GROUP BY status");
$grantStats = Database::select("SELECT funder, SUM(amount) as total FROM grants GROUP BY funder ORDER BY total DESC LIMIT 8");
$partnerStats = Database::select("SELECT partnership_type, COUNT(*) as count, status FROM partnerships GROUP BY partnership_type, status");

// Active tab
$activeTab = sanitize($_GET['tab'] ?? 'donation');
?>

<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item"><button class="nav-link <?= $activeTab==='donation'?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#tab-donation" type="button">Donation Reports</button></li>
    <li class="nav-item"><button class="nav-link <?= $activeTab==='donor'?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#tab-donor" type="button">Donor Reports</button></li>
    <li class="nav-item"><button class="nav-link <?= $activeTab==='campaign'?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#tab-campaign" type="button">Campaign Reports</button></li>
    <li class="nav-item"><button class="nav-link <?= $activeTab==='proposal'?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#tab-proposal" type="button">Proposal Reports</button></li>
    <li class="nav-item"><button class="nav-link <?= $activeTab==='grant'?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#tab-grant" type="button">Grant Reports</button></li>
    <li class="nav-item"><button class="nav-link <?= $activeTab==='partner'?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#tab-partner" type="button">Partnership Reports</button></li>
</ul>

<div class="tab-content">
    <!-- Donation Report -->
    <div class="tab-pane fade <?= $activeTab==='donation'?'show active':'' ?>" id="tab-donation">
        <div class="row g-4">
            <div class="col-lg-8"><div class="card"><div class="card-body"><h5 class="card-title">Monthly Donations (<?= date('Y') ?>)</h5><div class="chart-container"><canvas id="reportMonthlyChart"></canvas></div></div></div></div>
            <div class="col-lg-4"><div class="card"><div class="card-body"><h5 class="card-title">Donation Summary</h5><div class="mt-4"><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">Total Donations</span><span style="color:var(--text-primary);font-weight:500;"><?= Database::count('donations') ?></span></div><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">Total Amount</span><span style="color:var(--gold-primary);font-weight:500;"><?= formatCurrency(Database::sum('donations', 'amount', "status='verified'")) ?></span></div><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">This Month</span><span style="color:var(--success);font-weight:500;"><?= formatCurrency(Database::sum('donations', 'amount', "status='verified' AND MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")) ?></span></div><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">Average</span><span style="color:var(--text-primary);font-weight:500;"><?= formatCurrency(Database::sum('donations', 'amount', "status='verified'") / max(1, Database::count('donations', "status='verified'"))) ?></span></div><div class="d-flex justify-content-between"><span style="color:var(--text-muted)">Pending</span><span style="color:var(--warning);font-weight:500;"><?= Database::count('donations', "status='pending'") ?></span></div></div></div></div></div>
        </div>
        <div class="mt-4 text-end"><?php if (hasPermission('reports_export')): ?><a href="api/reports.php?action=export&type=donation&format=csv" class="btn btn-sm btn-secondary"><i class="bi bi-download me-2"></i>Export CSV</a><?php endif; ?></div>
    </div>

    <!-- Donor Report -->
    <div class="tab-pane fade <?= $activeTab==='donor'?'show active':'' ?>" id="tab-donor">
        <div class="row g-4">
            <div class="col-lg-6"><div class="card"><div class="card-body"><h5 class="card-title">Donors by Country</h5><div class="chart-container"><canvas id="reportDonorCountryChart"></canvas></div></div></div></div>
            <div class="col-lg-6"><div class="card"><div class="card-body"><h5 class="card-title">Donor Type Distribution</h5><div class="chart-container"><canvas id="reportDonorTypeChart"></canvas></div></div></div></div>
        </div>
        <div class="mt-4"><div class="card"><div class="card-body"><h5 class="card-title">Donor List</h5><div class="table-responsive"><table class="table"><thead><tr><th>Name/Organization</th><th>Type</th><th>Country</th><th>Total Donated</th></tr></thead><tbody><?php $topDonors = Database::select("SELECT d.*, COALESCE(SUM(dn.amount),0) as total FROM donors d LEFT JOIN donations dn ON d.id=dn.donor_id AND dn.status='verified' WHERE d.is_active=1 GROUP BY d.id ORDER BY total DESC LIMIT 15"); foreach ($topDonors as $td): ?><tr><td><?= e($td['donor_type']==='individual'?$td['first_name'].' '.$td['last_name']:$td['organization_name']) ?></td><td><?= statusBadge($td['donor_type']) ?></td><td><?= e($td['country']??'N/A') ?></td><td class="text-end"><?= formatCurrency((float)$td['total']) ?></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
        <div class="mt-4 text-end"><?php if (hasPermission('reports_export')): ?><a href="api/reports.php?action=export&type=donor&format=csv" class="btn btn-sm btn-secondary"><i class="bi bi-download me-2"></i>Export CSV</a><?php endif; ?></div>
    </div>

    <!-- Campaign Report -->
    <div class="tab-pane fade <?= $activeTab==='campaign'?'show active':'' ?>" id="tab-campaign">
        <div class="card"><div class="card-body"><h5 class="card-title">Campaign Performance</h5><div class="chart-container"><canvas id="reportCampaignChart"></canvas></div></div></div>
        <div class="mt-4 text-end"><?php if (hasPermission('reports_export')): ?><a href="api/reports.php?action=export&type=campaign&format=csv" class="btn btn-sm btn-secondary"><i class="bi bi-download me-2"></i>Export CSV</a><?php endif; ?></div>
    </div>

    <!-- Proposal Report -->
    <div class="tab-pane fade <?= $activeTab==='proposal'?'show active':'' ?>" id="tab-proposal">
        <div class="row g-4">
            <div class="col-lg-6"><div class="card"><div class="card-body"><h5 class="card-title">Proposal Status Distribution</h5><div class="chart-container"><canvas id="reportProposalChart"></canvas></div></div></div></div>
            <div class="col-lg-6"><div class="card"><div class="card-body"><h5 class="card-title">Proposal Statistics</h5><div class="mt-4"><?php $total = Database::count('proposals'); $approved = Database::count('proposals', "status='approved'"); $rate = $total > 0 ? round(($approved/$total)*100,1) : 0; ?><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">Total Proposals</span><span style="color:var(--text-primary);font-weight:500;"><?= $total ?></span></div><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">Approved</span><span style="color:var(--success);font-weight:500;"><?= $approved ?></span></div><div class="d-flex justify-content-between mb-3"><span style="color:var(--text-muted)">Rejected</span><span style="color:var(--danger);font-weight:500;"><?= Database::count('proposals', "status='rejected'") ?></span></div><div class="d-flex justify-content-between"><span style="color:var(--text-muted)">Success Rate</span><span style="color:var(--gold-primary);font-weight:500;"><?= $rate ?>%</span></div></div></div></div></div>
        </div>
        <div class="mt-4 text-end"><?php if (hasPermission('reports_export')): ?><a href="api/reports.php?action=export&type=proposal&format=csv" class="btn btn-sm btn-secondary"><i class="bi bi-download me-2"></i>Export CSV</a><?php endif; ?></div>
    </div>

    <!-- Grant Report -->
    <div class="tab-pane fade <?= $activeTab==='grant'?'show active':'' ?>" id="tab-grant">
        <div class="card"><div class="card-body"><h5 class="card-title">Grant Distribution by Funder</h5><div class="chart-container"><canvas id="reportGrantChart"></canvas></div></div></div>
        <div class="mt-4 text-end"><?php if (hasPermission('reports_export')): ?><a href="api/reports.php?action=export&type=grant&format=csv" class="btn btn-sm btn-secondary"><i class="bi bi-download me-2"></i>Export CSV</a><?php endif; ?></div>
    </div>

    <!-- Partnership Report -->
    <div class="tab-pane fade <?= $activeTab==='partner'?'show active':'' ?>" id="tab-partner">
        <div class="row g-4">
            <div class="col-lg-6"><div class="card"><div class="card-body"><h5 class="card-title">Partnerships by Type</h5><div class="chart-container"><canvas id="reportPartnerTypeChart"></canvas></div></div></div></div>
            <div class="col-lg-6"><div class="card"><div class="card-body"><h5 class="card-title">Active vs Expired</h5><div class="chart-container"><canvas id="reportPartnerStatusChart"></canvas></div></div></div></div>
        </div>
        <div class="mt-4 text-end"><?php if (hasPermission('reports_export')): ?><a href="api/reports.php?action=export&type=partner&format=csv" class="btn btn-sm btn-secondary"><i class="bi bi-download me-2"></i>Export CSV</a><?php endif; ?></div>
    </div>
</div>

<script>
// Monthly Donations
new Chart(document.getElementById('reportMonthlyChart'), {
    type: 'bar', data: { labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], datasets: [{ label: 'Donations', data: <?= json_encode($monthlyDonations) ?>, backgroundColor: 'rgba(197,160,89,0.8)', borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { backgroundColor: 'rgba(36,36,36,0.95)', titleColor: '#c5a059', bodyColor: '#e8e8e8', borderColor: 'rgba(197,160,89,0.3)', borderWidth: 1, cornerRadius: 8, callbacks: { label: ctx => '$' + ctx.parsed.y.toLocaleString() } } }, scales: { x: { grid: { display: false }, ticks: { color: '#888', font: { size: 11 } } }, y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#888', font: { size: 11 } } } } }
});

// Donor Country
<?php $countryData = array_slice($donorStats, 0, 8); ?>
new Chart(document.getElementById('reportDonorCountryChart'), {
    type: 'bar', data: { labels: <?= json_encode(array_column($countryData, 'country')) ?>, datasets: [{ label: 'Donors', data: <?= json_encode(array_column($countryData, 'count')) ?>, backgroundColor: 'rgba(96,165,250,0.8)', borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#888', font: { size: 11 } } }, y: { grid: { display: false }, ticks: { color: '#c5c5c5', font: { size: 11 } } } } }
});

// Donor Type
new Chart(document.getElementById('reportDonorTypeChart'), {
    type: 'doughnut', data: { labels: <?= json_encode(array_map('ucwords', array_column(Database::select("SELECT donor_type, COUNT(*) as count FROM donors WHERE is_active=1 GROUP BY donor_type"), 'donor_type'))) ?>, datasets: [{ data: <?= json_encode(array_column(Database::select("SELECT donor_type, COUNT(*) as count FROM donors WHERE is_active=1 GROUP BY donor_type"), 'count')) ?>, backgroundColor: ['#c5a059','#60a5fa'], borderWidth: 0 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { color: '#c5c5c5', font: { size: 12 }, padding: 16 } } } }
});

// Campaign
new Chart(document.getElementById('reportCampaignChart'), {
    type: 'bar', data: { labels: <?= json_encode(array_map(function($n){return truncate($n,15);}, array_column($campaigns, 'name'))) ?>, datasets: [{ label: 'Goal', data: <?= json_encode(array_column($campaigns, 'goal_amount')) ?>, backgroundColor: 'rgba(255,255,255,0.08)', borderRadius: 4 }, { label: 'Raised', data: <?= json_encode(array_column($campaigns, 'amount_raised')) ?>, backgroundColor: 'rgba(197,160,89,0.8)', borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { position: 'top', labels: { color: '#c5c5c5' } } }, scales: { x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#888', font: { size: 11 } } }, y: { grid: { display: false }, ticks: { color: '#c5c5c5', font: { size: 11 } } } } }
});

// Proposal
new Chart(document.getElementById('reportProposalChart'), {
    type: 'doughnut', data: { labels: <?= json_encode(array_map('ucwords', array_column($proposalStats, 'status'))) ?>, datasets: [{ data: <?= json_encode(array_column($proposalStats, 'count')) ?>, backgroundColor: ['#888','#60a5fa','#fbbf24','#4ade80','#f87171'], borderWidth: 0 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { position: 'bottom', labels: { color: '#c5c5c5', font: { size: 12 }, padding: 16 } } } }
});

// Grant
new Chart(document.getElementById('reportGrantChart'), {
    type: 'bar', data: { labels: <?= json_encode(array_map(function($n){return truncate($n,15);}, array_column($grantStats, 'funder'))) ?>, datasets: [{ label: 'Amount', data: <?= json_encode(array_column($grantStats, 'total')) ?>, backgroundColor: 'rgba(167,139,250,0.8)', borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => '$' + ctx.parsed.x.toLocaleString() } } }, scales: { x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#888', font: { size: 11 } } }, y: { grid: { display: false }, ticks: { color: '#c5c5c5', font: { size: 11 } } } } }
});

// Partner Type
<?php $partnerTypeData = Database::select("SELECT partnership_type, COUNT(*) as count FROM partnerships GROUP BY partnership_type"); ?>
new Chart(document.getElementById('reportPartnerTypeChart'), {
    type: 'bar', data: { labels: <?= json_encode(array_map('ucwords', array_column($partnerTypeData, 'partnership_type'))) ?>, datasets: [{ label: 'Count', data: <?= json_encode(array_column($partnerTypeData, 'count')) ?>, backgroundColor: ['#c5a059','#60a5fa','#a78bfa','#fb923c','#2dd4bf'], borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { color: '#c5c5c5', font: { size: 11 } } }, y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#888', font: { size: 11 } } } } }
});

// Partner Status
<?php $partnerStatusData = Database::select("SELECT status, COUNT(*) as count FROM partnerships GROUP BY status"); ?>
new Chart(document.getElementById('reportPartnerStatusChart'), {
    type: 'doughnut', data: { labels: <?= json_encode(array_map('ucwords', array_column($partnerStatusData, 'status'))) ?>, datasets: [{ data: <?= json_encode(array_column($partnerStatusData, 'count')) ?>, backgroundColor: ['#4ade80','#f87171','#888'], borderWidth: 0 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { color: '#c5c5c5', font: { size: 12 }, padding: 16 } } } }
});
</script>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>
