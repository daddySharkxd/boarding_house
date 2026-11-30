<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Payments';
$pdo = getDb();

$search = trim($_GET['q'] ?? '');
$query = 'SELECT tp.*, CONCAT(t.first_name, " ", t.surname) AS tenant_name
          FROM tenant_payments tp
          LEFT JOIN tenants t ON t.tenant_id = tp.tenant_id';
$params = [];
if ($search !== '') {
    $query .= ' WHERE LOWER(CONCAT(t.first_name, " ", t.surname, " ", tp.month, " ", tp.payments, " ", tp.room_no)) LIKE :search';
    $params['search'] = '%' . strtolower($search) . '%';
}
$query .= ' ORDER BY tp.payment_id DESC';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$payments = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Payments';
$pageHeading = 'Payment records';
$pageDescription = 'Review monthly charges, collections, and outstanding balances.';
$pageActionLabel = 'Add Payment';
$pageActionHref = '/boarding-house-system/payments/add.php';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Search</h3>
    </div>
    <div class="form-grid">
        <div class="field-group full-width">
            <input type="text" data-search-table="payments-table" placeholder="Search tenant, room, month, or status" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>
</div>

<div class="panel" style="margin-top: 18px;">
    <div class="table-wrap">
        <table class="table" id="payments-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tenant</th>
                    <th>Room</th>
                    <th>Month</th>
                    <th>Monthly Rent</th>
                    <th>Amount Paid</th>
                    <th>Balance</th>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="10" class="muted-text">No payment records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['payment_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($payment['tenant_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($payment['room_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($payment['month'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>₱<?= number_format((float) $payment['monthly_rent'], 2); ?></td>
                            <td>₱<?= number_format((float) $payment['amount_paid'], 2); ?></td>
                            <td>₱<?= number_format((float) $payment['balance'], 2); ?></td>
                            <td><?= htmlspecialchars($payment['payment_date'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($payment['payments'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="action-links">
                                <a href="/boarding-house-system/payments/view.php?id=<?= (int) $payment['payment_id']; ?>">View</a>
                                <a href="/boarding-house-system/payments/edit.php?id=<?= (int) $payment['payment_id']; ?>">Edit</a>
                                <a href="/boarding-house-system/payments/delete.php?id=<?= (int) $payment['payment_id']; ?>" class="danger" data-confirm-delete="Are you sure you want to delete this payment record?">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
