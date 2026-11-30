<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$pdo = getDb();

$summary = [
    'total_rooms' => (int) $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn(),
    'total_tenants' => (int) $pdo->query('SELECT COUNT(*) FROM tenants')->fetchColumn(),
    'available_slots' => (int) $pdo->query('SELECT COALESCE(SUM(available_slots), 0) FROM room_status')->fetchColumn(),
    'fully_occupied_rooms' => (int) $pdo->query("SELECT COUNT(*) FROM room_status WHERE status = 'Full'")->fetchColumn(),
];

echo json_encode(['success' => true, 'data' => $summary]);
