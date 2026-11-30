<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$paymentId = (int) ($_GET['id'] ?? 0);

if ($paymentId <= 0) {
    redirectWithMessage('/boarding-house-system/payments/index.php', 'Invalid payment selected.', 'danger');
}

$stmt = $pdo->prepare('DELETE FROM tenant_payments WHERE payment_id = :payment_id');
$stmt->execute(['payment_id' => $paymentId]);

redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment deleted successfully.');
