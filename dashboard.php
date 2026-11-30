<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Dashboard';
$pdo = getDb();

$totalRooms = (int) $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
$totalTenants = (int) $pdo->query('SELECT COUNT(*) FROM tenants')->fetchColumn();
$availableSlots = (int) $pdo->query('SELECT COALESCE(SUM(available_slots), 0) FROM room_status')->fetchColumn();
$fullyOccupiedRooms = (int) $pdo->query("SELECT COUNT(*) FROM room_status WHERE BINARY status = BINARY 'Full'")->fetchColumn();

$expectedIncome = (float) $pdo->query(
    "SELECT COALESCE(SUM(rent * tenant_count), 0) FROM rooms r LEFT JOIN (SELECT room_no, COUNT(*) AS tenant_count FROM tenants GROUP BY room_no) t ON t.room_no = r.room_no"
)->fetchColumn();

$currentMonth = date('Y-m');
$collectedStmt = $pdo->prepare('SELECT COALESCE(SUM(amount_paid), 0) FROM tenant_payments WHERE month = :month');
$collectedStmt->execute(['month' => $currentMonth]);
$collectedThisMonth = (float) $collectedStmt->fetchColumn();

$outstandingBalance = $expectedIncome - $collectedThisMonth;

$roomStatusRows = $pdo->query('SELECT * FROM room_status ORDER BY room_no')->fetchAll();
$recentPayments = $pdo->query(
    "SELECT tp.payment_id, CONCAT(t.first_name, ' ', t.surname) AS tenant_name, tp.room_no, tp.month, tp.amount_paid, tp.balance, tp.payment_date, tp.payments
     FROM tenant_payments tp
     JOIN tenants t ON t.tenant_id = tp.tenant_id
     ORDER BY tp.payment_id DESC
     LIMIT 5"
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="dashboard-hero" aria-labelledby="dashboard-welcome">
    <div class="hero-copy">
        <p class="hero-eyebrow">YOUR PROPERTY, AT A GLANCE</p>
        <h2 id="dashboard-welcome">Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></h2>
        <p>Keep rooms, tenants, and monthly payments organized in one place.</p>
        <div class="hero-actions">
            <a class="hero-button" href="/boarding-house-system/tenants/index.php">Manage tenants <span aria-hidden="true">→</span></a>
            <a class="hero-text-link" href="/boarding-house-system/reports/income.php">View income report</a>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <span class="hero-orbit orbit-one"></span>
        <span class="hero-orbit orbit-two"></span>
        <div class="hero-house-card">
            <svg viewBox="0 0 96 96" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 43 33-27 33 27v37a4 4 0 0 1-4 4H19a4 4 0 0 1-4-4z"/>
                <path d="M38 84V57h20v27M27 48h.01M69 48h.01"/>
                <path d="M11 45 48 14l37 31"/>
            </svg>
            <span>Home operations</span>
            <strong>All in one place</strong>
        </div>
        <span class="hero-sparkle sparkle-one">✦</span>
        <span class="hero-sparkle sparkle-two">✧</span>
    </div>
</section>

<section class="dashboard-shortcuts" aria-label="Quick access">
    <a class="shortcut-card" href="/boarding-house-system/tenants/index.php">
        <span class="shortcut-icon lavender"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87"/></svg></span>
        <span class="shortcut-copy"><strong>Tenants</strong><small>Resident records and details</small></span><span class="shortcut-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="shortcut-card" href="/boarding-house-system/rooms/index.php">
        <span class="shortcut-icon peach"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20v-8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8"/><path d="M3 16h18M5 10V6a2 2 0 0 1 2-2h3v6M14 4h3a2 2 0 0 1 2 2v4"/></svg></span>
        <span class="shortcut-copy"><strong>Room management</strong><small>Availability and occupancy</small></span><span class="shortcut-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="shortcut-card" href="/boarding-house-system/payments/index.php">
        <span class="shortcut-icon mint"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20M7 15h3"/></svg></span>
        <span class="shortcut-copy"><strong>Payments</strong><small>Collections and balances</small></span><span class="shortcut-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="shortcut-card" href="/boarding-house-system/reports/tenants.php">
        <span class="shortcut-icon blue"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 14v4M12 9v9M17 5v13"/></svg></span>
        <span class="shortcut-copy"><strong>Reports</strong><small>Review property performance</small></span><span class="shortcut-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="shortcut-card" href="/boarding-house-system/users/index.php">
        <span class="shortcut-icon rose"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg></span>
        <span class="shortcut-copy"><strong>User management</strong><small>Manage administrator access</small></span><span class="shortcut-arrow" aria-hidden="true">↗</span>
    </a>
</section>

<div class="dashboard-section-heading">
    <div><p class="eyebrow">PROPERTY OVERVIEW</p><h2>At a glance</h2></div>
    <p>Live totals from your property records</p>
</div>
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg></div>
        <div>
            <p>Total Rooms</p>
            <h3><?= number_format($totalRooms); ?></h3>
        </div>
    </div>
    <div class="stat-card success">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87"/></svg></div>
        <div>
            <p>Total Tenants</p>
            <h3><?= number_format($totalTenants); ?></h3>
        </div>
    </div>
    <div class="stat-card blue">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20v-8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8M3 16h18M5 10V6a2 2 0 0 1 2-2h3v6M14 4h3a2 2 0 0 1 2 2v4"/></svg></div>
        <div>
            <p>Available Slots</p>
            <h3><?= number_format($availableSlots); ?></h3>
        </div>
    </div>
    <div class="stat-card danger">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3l-8-14a2 2 0 0 0-3.4-.1Z"/><path d="M12 9v4m0 4h.01"/></svg></div>
        <div>
            <p>Fully Occupied Rooms</p>
            <h3><?= number_format($fullyOccupiedRooms); ?></h3>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20M7 15h3"/></svg></div>
        <div>
            <p>Expected Monthly Income</p>
            <h3>₱<?= number_format($expectedIncome, 2); ?></h3>
        </div>
    </div>
    <div class="stat-card success">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7 10 17l-5-5"/><circle cx="12" cy="12" r="10"/></svg></div>
        <div>
            <p>Collected This Month</p>
            <h3>₱<?= number_format($collectedThisMonth, 2); ?></h3>
        </div>
    </div>
    <div class="stat-card danger">
        <div class="icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-5 5"/></svg></div>
        <div>
            <p>Outstanding Balance</p>
            <h3>₱<?= number_format($outstandingBalance, 2); ?></h3>
        </div>
    </div>
</div>

<div class="row-grid">
    <section class="panel">
        <div class="panel-header">
            <h3>Room occupancy overview</h3>
        </div>
        <div class="room-status-grid">
            <?php foreach ($roomStatusRows as $room): ?>
                <?php $statusClass = strtolower(str_replace(' ', '-', $room['status'])); ?>
                <div class="room-status-card status-<?= htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>">
                    <h4>Room <?= htmlspecialchars($room['room_no'], ENT_QUOTES, 'UTF-8'); ?></h4>
                    <p><?= htmlspecialchars($room['room_type'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="occupancy-meter">
                        <span style="width: <?= min(100, (($room['occupied'] / max(1, (int) $room['capacity'])) * 100)); ?>%"></span>
                    </div>
                    <small><?= (int) $room['occupied']; ?> / <?= (int) $room['capacity']; ?> occupied</small>
                    <div class="meta-row">
                        <span>Available: <?= (int) $room['available_slots']; ?></span>
                        <span>Rent: ₱<?= number_format((float) $room['rent'], 2); ?></span>
                    </div>
                    <span class="status-badge status-<?= htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h3>Recent payments</h3>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tenant</th>
                        <th>Month</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPayments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['tenant_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($payment['month'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>₱<?= number_format((float) $payment['amount_paid'], 2); ?></td>
                            <td>
                                <span class="status-badge <?= (float) $payment['balance'] <= 0 ? 'status-fully-paid' : 'status-partial'; ?>">
                                    <?= (float) $payment['balance'] <= 0 ? 'Fully Paid' : 'Partial'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
