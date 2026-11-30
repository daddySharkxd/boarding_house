<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$tenantId = (int) ($_GET['id'] ?? 0);
$pageTitle = 'Tenant Details';

if ($tenantId <= 0) {
    redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant not found.', 'danger');
}

$stmt = $pdo->prepare(
    'SELECT t.*, r.room AS room_type, r.rent, CONCAT(t.first_name, " ", t.surname) AS full_name
     FROM tenants t
     LEFT JOIN rooms r ON r.room_no = t.room_no
     WHERE t.tenant_id = :tenant_id LIMIT 1'
);
$stmt->execute(['tenant_id' => $tenantId]);
$tenant = $stmt->fetch();

if (!$tenant) {
    redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant not found.', 'danger');
}

$payments = $pdo->prepare(
    'SELECT * FROM tenant_payments WHERE tenant_id = :tenant_id ORDER BY payment_id DESC'
);
$payments->execute(['tenant_id' => $tenantId]);
$history = $payments->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Tenant: <?= htmlspecialchars($tenant['full_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="action-links">
                <a href="/boarding-house-system/tenants/edit.php?id=<?= (int) $tenant['tenant_id']; ?>">Edit</a>
                <a href="/boarding-house-system/tenants/index.php">Back to list</a>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-item"><strong>Tenant ID</strong> <?= htmlspecialchars($tenant['tenant_id'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Room</strong> <?= htmlspecialchars($tenant['room_no'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Surname</strong> <?= htmlspecialchars($tenant['surname'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>First Name</strong> <?= htmlspecialchars($tenant['first_name'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Middle Initial</strong> <?= htmlspecialchars($tenant['middle_initial'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Gender</strong> <?= htmlspecialchars($tenant['gender'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Contact</strong> <?= htmlspecialchars($tenant['contact'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Guardian</strong> <?= htmlspecialchars($tenant['guardian'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="summary-item"><strong>Monthly Rent</strong> ₱<?= number_format((float) ($tenant['rent'] ?? 0), 2); ?></div>
        </div>

        <div class="panel" style="margin-top: 20px;">
            <div class="panel-header">
                <h3>Payment History</h3>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Rent</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                            <tr>
                                <td colspan="6" class="muted-text">No payments recorded for this tenant.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($history as $payment): ?>
                                <tr>
                                    <td><?= htmlspecialchars($payment['month'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>₱<?= number_format((float) $payment['monthly_rent'], 2); ?></td>
                                    <td>₱<?= number_format((float) $payment['amount_paid'], 2); ?></td>
                                    <td>₱<?= number_format((float) $payment['balance'], 2); ?></td>
                                    <td><?= htmlspecialchars($payment['payment_date'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($payment['payments'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
