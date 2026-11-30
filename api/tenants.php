<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$pdo = getDb();
$tenantId = $_GET['tenant_id'] ?? null;

if ($tenantId === null || $tenantId === '') {
    $tenants = $pdo->query('SELECT tenant_id, CONCAT(first_name, " ", surname) AS tenant_name FROM tenants ORDER BY surname, first_name')->fetchAll();
    echo json_encode(['success' => true, 'data' => $tenants]);
    exit;
}

$stmt = $pdo->prepare('SELECT t.tenant_id, CONCAT(t.first_name, " ", t.surname) AS tenant_name, t.room_no, r.rent FROM tenants t LEFT JOIN rooms r ON r.room_no = t.room_no WHERE t.tenant_id = :tenant_id LIMIT 1');
$stmt->execute(['tenant_id' => (int) $tenantId]);
$tenant = $stmt->fetch();

if (!$tenant) {
    echo json_encode(['success' => false, 'message' => 'Tenant not found.']);
    exit;
}

echo json_encode(['success' => true, 'data' => $tenant]);
