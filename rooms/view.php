<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$roomNo = (int) ($_GET['id'] ?? 0);
$pageTitle = 'Room Details';

if ($roomNo <= 0) {
    redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room not found.', 'danger');
}

$room = $pdo->prepare('SELECT r.*, COALESCE(COUNT(t.tenant_id), 0) AS occupied, (r.capacity - COALESCE(COUNT(t.tenant_id), 0)) AS available_slots FROM rooms r LEFT JOIN tenants t ON t.room_no = r.room_no WHERE r.room_no = :room_no GROUP BY r.room_no, r.contact, r.room, r.capacity, r.rent, r.status LIMIT 1');
$room->execute(['room_no' => $roomNo]);
$roomData = $room->fetch();

if (!$roomData) {
    redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room not found.', 'danger');
}

$tenants = $pdo->prepare('SELECT tenant_id, CONCAT(first_name, " ", surname) AS full_name FROM tenants WHERE room_no = :room_no ORDER BY tenant_id');
$tenants->execute(['room_no' => $roomNo]);
$tenantList = $tenants->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Room <?= htmlspecialchars($roomData['room_no'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="action-links">
                <a href="/boarding-house-system/rooms/edit.php?id=<?= (int) $roomData['room_no']; ?>">Edit</a>
                <a href="/boarding-house-system/rooms/index.php">Back to list</a>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-item"><strong>Room Number</strong> <?= htmlspecialchars($roomData['room_no'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Room Type</strong> <?= htmlspecialchars($roomData['room'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Capacity</strong> <?= (int) $roomData['capacity']; ?></div>
            <div class="summary-item"><strong>Occupied</strong> <?= (int) $roomData['occupied']; ?></div>
            <div class="summary-item"><strong>Available</strong> <?= (int) $roomData['available_slots']; ?></div>
            <div class="summary-item"><strong>Rent</strong> ₱<?= number_format((float) $roomData['rent'], 2); ?></div>
            <div class="summary-item"><strong>Status</strong> <?= htmlspecialchars($roomData['status'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>

        <div class="panel" style="margin-top: 20px;">
            <div class="panel-header">
                <h3>Assigned Tenants</h3>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tenant ID</th>
                            <th>Tenant Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tenantList)): ?>
                            <tr>
                                <td colspan="2" class="muted-text">No tenants assigned to this room.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($tenantList as $person): ?>
                                <tr>
                                    <td><?= htmlspecialchars($person['tenant_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($person['full_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
