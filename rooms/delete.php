<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$roomNo = (int) ($_GET['id'] ?? 0);

if ($roomNo <= 0) {
    redirectWithMessage('/boarding-house-system/rooms/index.php', 'Invalid room selected.', 'danger');
}

$check = $pdo->prepare('SELECT tenant_id FROM tenants WHERE room_no = :room_no LIMIT 1');
$check->execute(['room_no' => $roomNo]);
if ($check->fetch()) {
    redirectWithMessage('/boarding-house-system/rooms/index.php', 'Unable to delete room because tenants are currently assigned.', 'danger');
}

$stmt = $pdo->prepare('DELETE FROM rooms WHERE room_no = :room_no');
$stmt->execute(['room_no' => $roomNo]);

redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room deleted successfully.');
