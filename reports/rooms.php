<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Room Occupancy Report';
$pdo = getDb();
$rooms = $pdo->query('SELECT * FROM room_status ORDER BY room_no')->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Reports';
$pageHeading = 'Room occupancy report';
$pageDescription = 'Capacity and availability across all rooms.';
$pageActionLabel = 'Print Report';
$pageActionType = 'print';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Occupied</th>
                    <th>Available</th>
                    <th>Rent</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= htmlspecialchars($room['room_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($room['room_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= (int) $room['capacity']; ?></td>
                        <td><?= (int) $room['occupied']; ?></td>
                        <td><?= (int) $room['available_slots']; ?></td>
                        <td>₱<?= number_format((float) $room['rent'], 2); ?></td>
                        <td><span class="status-badge status-<?= strtolower(str_replace(' ', '-', $room['status'])); ?>"><?= htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
