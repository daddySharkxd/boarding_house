<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$paymentId = (int) ($_GET['id'] ?? 0);
$pageTitle = 'Payment Details';

if ($paymentId <= 0) {
    redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment record not found.', 'danger');
}

$stmt = $pdo->prepare(
    'SELECT tp.*, CONCAT(t.first_name, " ", t.surname) AS tenant_name
     FROM tenant_payments tp
     LEFT JOIN tenants t ON t.tenant_id = tp.tenant_id
     WHERE tp.payment_id = :payment_id LIMIT 1'
);
$stmt->execute(['payment_id' => $paymentId]);
$payment = $stmt->fetch();

if (!$payment) {
    redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment record not found.', 'danger');
}

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Payment Details</h2>
            <div class="action-links">
                <a href="/boarding-house-system/payments/edit.php?id=<?= (int) $payment['payment_id']; ?>">Edit</a>
                <a href="/boarding-house-system/payments/index.php">Back to list</a>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-item"><strong>Payment ID</strong> <?= htmlspecialchars($payment['payment_id'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Tenant</strong> <?= htmlspecialchars($payment['tenant_name'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Room</strong> <?= htmlspecialchars($payment['room_no'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Month</strong> <?= htmlspecialchars($payment['month'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Monthly Rent</strong> ₱<?= number_format((float) $payment['monthly_rent'], 2); ?></div>
            <div class="summary-item"><strong>Amount Paid</strong> ₱<?= number_format((float) $payment['amount_paid'], 2); ?></div>
            <div class="summary-item"><strong>Balance</strong> ₱<?= number_format((float) $payment['balance'], 2); ?></div>
            <div class="summary-item"><strong>Payment Date</strong> <?= htmlspecialchars($payment['payment_date'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Method</strong> <?= htmlspecialchars($payment['payments'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
