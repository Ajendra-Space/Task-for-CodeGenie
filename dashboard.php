<?php require_once __DIR__ . '/dashboard.php'; ?>
<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Dashboard';
$activeMenu = 'Dashbaord.php';

$stats = [
    'total_users' => 0,
    'total_transactions' => 0,
    'total_success' => 0,
];

$totalsQuery = db()->query('SELECT COUNT(*) AS total_users FROM assdt_users');
if ($totalsQuery) {
    $stats['total_users'] = (int)$totalsQuery->fetch_assoc()['total_users'];
}

$txQuery = db()->query('SELECT COUNT(*) AS total_transactions, SUM(status = "SUCCESS") AS total_success FROM assdt_service_consumption_table');
if ($txQuery) {
    $row = $txQuery->fetch_assoc();
    $stats['total_transactions'] = (int)$row['total_transactions'];
    $stats['total_success'] = (int)$row['total_success'];
}

include __DIR__ . '/includes/app-header.php';
include __DIR__ . '/includes/sidebar.php';
?>
    <section id="main-content">
        <section class="wrapper">
            <div class="row">
                <div class="col-md-4">
                    <section class="panel">
                        <div class="panel-body">
                            <h4>Total Users</h4>
                            <p class="h2"><?= number_format($stats['total_users']); ?></p>
                        </div>
                    </section>
                </div>
                <div class="col-md-4">
                    <section class="panel">
                        <div class="panel-body">
                            <h4>Transactions Logged</h4>
                            <p class="h2"><?= number_format($stats['total_transactions']); ?></p>
                        </div>
                    </section>
                </div>
                <div class="col-md-4">
                    <section class="panel">
                        <div class="panel-body">
                            <h4>Successful Transactions</h4>
                            <p class="h2"><?= number_format($stats['total_success']); ?></p>
                        </div>
                    </section>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Welcome back, <?= htmlspecialchars(currentUser()['full_name']); ?>!
                        </header>
                        <div class="panel-body">
                            <p>This dashboard provides quick shortcuts to each question tab using the dynamic sidebar, and live data is served directly from the provided database dump.</p>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </section>
<?php include __DIR__ . '/includes/app-footer.php'; ?>

