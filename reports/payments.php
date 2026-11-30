<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Payment Report';
$pdo = getDb();
$payments = $pdo->query(
    'SELECT tp.*, CONCAT(t.first_name, " ", t.surname) AS tenant_name
     FROM tenant_payments tp
     LEFT JOIN tenants t ON t.tenant_id = tp.tenant_id
     ORDER BY tp.payment_id DESC'
)->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Reports';
$pageHeading = 'Payment report';
$pageDescription = 'Payment history by tenant, room, month, and balance.';
$pageActionLabel = 'Print Report';
$pageActionType = 'print';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tenant</th>
                    <th>Room</th>
                    <th>Month</th>
                    <th>Amount Paid</th>
                    <th>Balance</th>
                    <th>Method</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= htmlspecialchars($payment['payment_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($payment['tenant_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($payment['room_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($payment['month'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>₱<?= number_format((float) $payment['amount_paid'], 2); ?></td>
                        <td>₱<?= number_format((float) $payment['balance'], 2); ?></td>
                        <td><?= htmlspecialchars($payment['payments'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
