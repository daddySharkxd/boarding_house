<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$tenantId = (int) ($_GET['id'] ?? 0);

if ($tenantId <= 0) {
    redirectWithMessage('/boarding-house-system/tenants/index.php', 'Invalid tenant selected.', 'danger');
}

$stmt = $pdo->prepare('SELECT tenant_id FROM tenants WHERE tenant_id = :tenant_id LIMIT 1');
$stmt->execute(['tenant_id' => $tenantId]);
if (!$stmt->fetch()) {
    redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant not found.', 'danger');
}

$deleteStmt = $pdo->prepare('DELETE FROM tenants WHERE tenant_id = :tenant_id');
$deleteStmt->execute(['tenant_id' => $tenantId]);

redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant deleted successfully.');
