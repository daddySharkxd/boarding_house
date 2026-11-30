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
$pageEyebrow = 'Overview';
$pageHeading = 'Operations dashboard';
$pageDescription = 'Occupancy, collections, and balances at a glance.';
include __DIR__ . '/includes/page-header.php';
?>

<div class="stats-grid">
    <div class="stat-card primary">
        <div class="icon">🏠</div>
        <div>
            <p>Total Rooms</p>
            <h3><?= number_format($totalRooms); ?></h3>
        </div>
    </div>
    <div class="stat-card success">
        <div class="icon">👥</div>
        <div>
            <p>Total Tenants</p>
            <h3><?= number_format($totalTenants); ?></h3>
        </div>
    </div>
    <div class="stat-card blue">
        <div class="icon">🛏️</div>
        <div>
            <p>Available Slots</p>
            <h3><?= number_format($availableSlots); ?></h3>
        </div>
    </div>
    <div class="stat-card danger">
        <div class="icon">⚠️</div>
        <div>
            <p>Fully Occupied Rooms</p>
            <h3><?= number_format($fullyOccupiedRooms); ?></h3>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="icon">💵</div>
        <div>
            <p>Expected Monthly Income</p>
            <h3>₱<?= number_format($expectedIncome, 2); ?></h3>
        </div>
    </div>
    <div class="stat-card success">
        <div class="icon">✅</div>
        <div>
            <p>Collected This Month</p>
            <h3>₱<?= number_format($collectedThisMonth, 2); ?></h3>
        </div>
    </div>
    <div class="stat-card danger">
        <div class="icon">📉</div>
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
