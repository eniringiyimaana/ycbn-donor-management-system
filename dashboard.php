<?php
/**
 * YCBN DMS - Dashboard
 * Main dashboard with summary cards, charts, recent activity
 */

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/page-start.php';

// Get dashboard statistics
$stats = getDashboardStats();
$monthlyDonations = getMonthlyDonations();
$donorTypes = getDonorTypeDistribution();
$recentDonations = getRecentDonations(5);
$recentDonors = getRecentDonors(5);
$deadlines = getUpcomingDeadlines(5);

// Get default currency
$defaultCurrency = getSetting('default_currency', 'USD');
$currencySymbol = getCurrencySymbol($defaultCurrency);

// Prepare chart data
$donorTypeLabels = array_column($donorTypes, 'donor_type');
$donorTypeData = array_column($donorTypes, 'count');
$donorTypeColors = ['#c5a059', '#60a5fa'];
?>

<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 style="font-weight:300;color:var(--text-primary);">Welcome back, <?= e(explode(' ', $currentUserData['full_name'])[0]) ?></h2>
                <p class="mb-0" style="color:var(--text-muted);font-size:14px;"><?= date('l, F j, Y') ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-lg-4 col-md-4 col-6">
        <div class="summary-card h-100">
            <div class="summary-icon gold"><i class="bi bi-people"></i></div>
            <div class="summary-info">
                <div class="summary-label">Total Donors</div>
                <div class="summary-value" data-target="<?= $stats['total_donors'] ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6">
        <div class="summary-card h-100">
            <div class="summary-icon green"><i class="bi bi-heart"></i></div>
            <div class="summary-info">
                <div class="summary-label">Total Donations</div>
                <div class="summary-value" data-target="<?= $stats['total_donations'] ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6">
        <div class="summary-card h-100">
            <div class="summary-icon gold"><i class="bi bi-currency-dollar"></i></div>
            <div class="summary-info">
                <div class="summary-label">Total Amount</div>
                <div class="summary-value gold-shimmer" data-target="<?= (int)$stats['total_amount'] ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6">
        <div class="summary-card h-100">
            <div class="summary-icon blue"><i class="bi bi-megaphone"></i></div>
            <div class="summary-info">
                <div class="summary-label">Active Campaigns</div>
                <div class="summary-value" data-target="<?= $stats['active_campaigns'] ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6">
        <div class="summary-card h-100">
            <div class="summary-icon purple"><i class="bi bi-handshake"></i></div>
            <div class="summary-info">
                <div class="summary-label">Active Partners</div>
                <div class="summary-value" data-target="<?= $stats['active_partners'] ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6">
        <div class="summary-card h-100">
            <div class="summary-icon red"><i class="bi bi-exclamation-circle"></i></div>
            <div class="summary-info">
                <div class="summary-label">Pending Verify</div>
                <div class="summary-value" data-target="<?= $stats['pending_verifications'] ?>">0</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Monthly Donations (<?= date('Y') ?>)</h5>
                <div class="chart-container">
                    <canvas id="monthlyDonationsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Donor Distribution</h5>
                <div class="chart-container">
                    <canvas id="donorTypeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Campaign Performance</h5>
                <div class="chart-container">
                    <canvas id="campaignChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Recent Activity</h5>
                <div class="timeline mt-3">
                    <?php foreach ($recentDonations as $i => $donation): ?>
                    <div class="timeline-item <?= $i === 0 ? 'success' : 'info' ?>">
                        <div class="timeline-content">
                            <div class="timeline-title">New Donation - <?= formatCurrency((float)$donation['amount'], $donation['currency']) ?></div>
                            <div class="timeline-text"><?= e($donation['donor_name']) ?> via <?= ucwords(str_replace('_', ' ', $donation['payment_method'])) ?></div>
                            <div class="timeline-time"><?= timeAgo($donation['created_at']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Tables Row -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Recent Donations</h5>
                    <a href="donations.php" class="btn btn-sm btn-secondary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Donor</th>
                                <th class="text-end">Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentDonations as $donation): ?>
                            <tr>
                                <td><a href="receipt.php?id=<?= $donation['id'] ?>"><?= e($donation['receipt_number']) ?></a></td>
                                <td><?= e($donation['donor_name']) ?></td>
                                <td class="text-end"><?= formatCurrency((float)$donation['amount'], $donation['currency']) ?></td>
                                <td><?= statusBadge($donation['status']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Upcoming Deadlines</h5>
                    <a href="grants.php" class="btn btn-sm btn-secondary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Type</th>
                                <th>Due Date</th>
                                <th>Days Left</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($deadlines as $deadline): 
                                $days = (strtotime($deadline['deadline']) - time()) / 86400;
                                $daysClass = $days < 7 ? 'text-red' : ($days < 14 ? 'text-yellow' : 'text-green');
                            ?>
                            <tr>
                                <td><?= e(truncate($deadline['title'], 30)) ?></td>
                                <td><span class="badge badge-blue"><?= e($deadline['type']) ?></span></td>
                                <td><?= formatDate($deadline['deadline']) ?></td>
                                <td class="<?= $daysClass ?> fw-bold"><?= ceil($days) ?> days</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Pass currency symbol to JavaScript
var CURRENCY_SYMBOL = '<?= e($currencySymbol) ?>';

// Number count-up animation
document.querySelectorAll('.summary-value[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target);
    animateNumber(el, target, 1500);
});

// Monthly Donations Chart
new Chart(document.getElementById('monthlyDonationsChart'), {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Donations',
            data: <?= json_encode($monthlyDonations) ?>,
            backgroundColor: 'rgba(197,160,89,0.8)',
            borderColor: '#c5a059',
            borderWidth: 0,
            borderRadius: 4,
            hoverBackgroundColor: '#d4b76a'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(36,36,36,0.95)',
                titleColor: '#c5a059',
                bodyColor: '#e8e8e8',
                borderColor: 'rgba(197,160,89,0.3)',
                borderWidth: 1,
                cornerRadius: 8,
                callbacks: {
                    label: function(ctx) {
                        return CURRENCY_SYMBOL + ctx.parsed.y.toLocaleString();
                    }
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { color: '#888888', font: { size: 11 } }
            },
            y: {
                grid: { color: 'rgba(255,255,255,0.04)' },
                ticks: { color: '#888888', font: { size: 11 } }
            }
        }
    }
});

// Donor Type Chart
new Chart(document.getElementById('donorTypeChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_map('ucwords', $donorTypeLabels)) ?>,
        datasets: [{
            data: <?= json_encode($donorTypeData) ?>,
            backgroundColor: ['#c5a059', '#60a5fa'],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: '#c5c5c5', font: { size: 12 }, padding: 16 }
            }
        }
    }
});

// Campaign Performance Chart
<?php
$campaigns = Database::select("SELECT name, goal_amount, amount_raised FROM campaigns WHERE status = 'active' ORDER BY amount_raised DESC LIMIT 6");
$campaignNames = array_column($campaigns, 'name');
$campaignProgress = array_map(function($c) { 
    return $c['goal_amount'] > 0 ? round(($c['amount_raised'] / $c['goal_amount']) * 100, 1) : 0;
}, $campaigns);
?>

new Chart(document.getElementById('campaignChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_map(function($n) { return truncate($n, 15); }, $campaignNames)) ?>,
        datasets: [{
            label: '% of Goal',
            data: <?= json_encode($campaignProgress) ?>,
            backgroundColor: 'rgba(197,160,89,0.8)',
            borderColor: '#c5a059',
            borderWidth: 0,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(36,36,36,0.95)',
                titleColor: '#c5a059',
                bodyColor: '#e8e8e8',
                borderColor: 'rgba(197,160,89,0.3)',
                borderWidth: 1,
                cornerRadius: 8,
                callbacks: {
                    label: function(ctx) {
                        return ctx.parsed.x + '% of goal';
                    }
                }
            }
        },
        scales: {
            x: {
                grid: { color: 'rgba(255,255,255,0.04)' },
                ticks: { color: '#888888', font: { size: 11 }, callback: v => v + '%' },
                max: 100
            },
            y: {
                grid: { display: false },
                ticks: { color: '#c5c5c5', font: { size: 11 } }
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/includes/page-end.php'; ?>