<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Room Monitoring';
$pdo = getDb();
$rooms = $pdo->query('SELECT * FROM room_status ORDER BY room_no')->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Monitoring';
$pageHeading = 'Room occupancy overview';
$pageDescription = 'Live bed-space availability and room status.';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="room-status-grid">
    <?php foreach ($rooms as $room): ?>
        <?php $statusClass = strtolower(str_replace(' ', '-', $room['status'])); ?>
        <div class="room-status-card status-<?= htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>">
            <h4>Room <?= htmlspecialchars($room['room_no'], ENT_QUOTES, 'UTF-8'); ?></h4>
            <p><?= htmlspecialchars($room['room_type'], ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="occupancy-meter">
                <span style="width: <?= min(100, (($room['occupied'] / max(1, (int) $room['capacity'])) * 100)); ?>%"></span>
            </div>
            <small>Occupied: <?= (int) $room['occupied']; ?> / <?= (int) $room['capacity']; ?></small>
            <div class="meta-row">
                <span>Available: <?= (int) $room['available_slots']; ?></span>
                <span>Rent: ₱<?= number_format((float) $room['rent'], 2); ?></span>
            </div>
            <span class="status-badge status-<?= htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?></span>
            <div style="margin-top: 12px;">
                <a href="/boarding-house-system/rooms/view.php?id=<?= (int) $room['room_no']; ?>" class="btn btn-primary btn-block">View Tenants</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
