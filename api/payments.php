<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
$pdo = getDb();

$tenantId = $_GET['tenant_id'] ?? null;

if (!$tenantId) {
    echo json_encode(['success' => false, 'message' => 'Tenant not selected.']);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT t.tenant_id, CONCAT(t.first_name, " ", t.surname) AS tenant_name, t.room_no, r.rent, (
        SELECT COALESCE(SUM(tp.monthly_rent - tp.amount_paid), 0)
        FROM tenant_payments tp
        WHERE tp.tenant_id = t.tenant_id
    ) AS outstanding
     FROM tenants t
     LEFT JOIN rooms r ON r.room_no = t.room_no
     WHERE t.tenant_id = :tenant_id'
);
$stmt->execute(['tenant_id' => (int) $tenantId]);
$tenant = $stmt->fetch();

if (!$tenant) {
    echo json_encode(['success' => false, 'message' => 'Tenant not found.']);
    exit;
}

echo json_encode(['success' => true, 'data' => $tenant]);
