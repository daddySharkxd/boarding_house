<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$pdo = getDb();
$roomId = $_GET['room_id'] ?? null;

if ($roomId === null || $roomId === '') {
    $rooms = $pdo->query(
        "SELECT r.room_no, r.room AS room_type, r.capacity, COALESCE(COUNT(t.tenant_id), 0) AS occupied, (r.capacity - COALESCE(COUNT(t.tenant_id), 0)) AS available_slots, r.rent, r.status
         FROM rooms r
         LEFT JOIN tenants t ON t.room_no = r.room_no
         GROUP BY r.room_no, r.room, r.capacity, r.rent, r.status
         ORDER BY r.room_no"
    )->fetchAll();

    echo json_encode(['success' => true, 'data' => $rooms]);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT r.room_no, r.room AS room_type, r.capacity, COALESCE(COUNT(t.tenant_id), 0) AS occupied,
            (r.capacity - COALESCE(COUNT(t.tenant_id), 0)) AS available_slots, r.rent, r.status
     FROM rooms r
     LEFT JOIN tenants t ON t.room_no = r.room_no
     WHERE r.room_no = :room_no
     GROUP BY r.room_no, r.room, r.capacity, r.rent, r.status"
);
$stmt->execute(['room_no' => (int) $roomId]);
$room = $stmt->fetch();

if (!$room) {
    echo json_encode(['success' => false, 'message' => 'Room not found.']);
    exit;
}

echo json_encode(['success' => true, 'data' => $room]);
