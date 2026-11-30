<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Add Payment';
$pdo = getDb();

$tenants = $pdo->query('SELECT t.tenant_id, CONCAT(t.first_name, " ", t.surname) AS tenant_name, t.room_no, r.rent FROM tenants t LEFT JOIN rooms r ON r.room_no = t.room_no ORDER BY t.tenant_id')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenantId = trim($_POST['tenant_id'] ?? '');
    $month = trim($_POST['month'] ?? '');
    $monthlyRent = trim($_POST['monthly_rent'] ?? '');
    $amountPaid = trim($_POST['amount_paid'] ?? '');
    $paymentDate = trim($_POST['payment_date'] ?? '');
    $paymentMethod = trim($_POST['payments'] ?? '');

    $errors = [];

    if ($tenantId === '' || $month === '' || $monthlyRent === '' || $amountPaid === '' || $paymentMethod === '') {
        $errors[] = 'All payment fields are required.';
    }

    if (!is_numeric($monthlyRent) || (float) $monthlyRent < 0) {
        $errors[] = 'Monthly rent must be valid.';
    }

    if (!is_numeric($amountPaid) || (float) $amountPaid < 0) {
        $errors[] = 'Amount paid must be valid.';
    }

    if (empty($errors)) {
        $tenantStmt = $pdo->prepare('SELECT tenant_id, room_no FROM tenants WHERE tenant_id = :tenant_id LIMIT 1');
        $tenantStmt->execute(['tenant_id' => (int) $tenantId]);
        $tenant = $tenantStmt->fetch();

        if (!$tenant) {
            $errors[] = 'Selected tenant does not exist.';
        }
    }

    if (empty($errors)) {
        $balance = max(0, (float) $monthlyRent - (float) $amountPaid);
        $paymentStatus = (float) $amountPaid >= (float) $monthlyRent ? 'Fully Paid' : ((float) $amountPaid > 0 ? 'Partial' : 'Unpaid');

        $stmt = $pdo->prepare(
            'INSERT INTO tenant_payments (tenant_id, room_no, month, monthly_rent, amount_paid, balance, payment_date, payments) VALUES (:tenant_id, :room_no, :month, :monthly_rent, :amount_paid, :balance, :payment_date, :payments)'
        );
        $stmt->execute([
            'tenant_id' => (int) $tenantId,
            'room_no' => (int) $tenant['room_no'],
            'month' => $month,
            'monthly_rent' => (float) $monthlyRent,
            'amount_paid' => (float) $amountPaid,
            'balance' => $balance,
            'payment_date' => $paymentDate ?: null,
            'payments' => $paymentStatus === 'Fully Paid' ? 'Fully Paid' : ($paymentStatus === 'Partial' ? 'Partial' : 'Unpaid'),
        ]);

        redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment recorded successfully.');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Add Payment</h2>
            <a href="/boarding-house-system/payments/index.php" class="btn btn-secondary">Back to List</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="form-grid">
                <div class="field-group">
                    <label for="tenant_id">Tenant</label>
                    <select id="tenant_id" name="tenant_id" required>
                        <option value="">Select tenant</option>
                        <?php foreach ($tenants as $tenant): ?>
                            <option value="<?= (int) $tenant['tenant_id']; ?>" <?= ($_POST['tenant_id'] ?? '') == $tenant['tenant_id'] ? 'selected' : ''; ?>><?= htmlspecialchars($tenant['tenant_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-group">
                    <label for="month">Month</label>
                    <input id="month" name="month" type="month" value="<?= htmlspecialchars($_POST['month'] ?? date('Y-m'), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="monthly_rent">Monthly Rent</label>
                    <input id="monthly_rent" name="monthly_rent" type="number" step="0.01" min="0" value="<?= htmlspecialchars($_POST['monthly_rent'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="amount_paid">Amount Paid</label>
                    <input id="amount_paid" name="amount_paid" type="number" step="0.01" min="0" value="<?= htmlspecialchars($_POST['amount_paid'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="payment_date">Payment Date</label>
                    <input id="payment_date" name="payment_date" type="date" value="<?= htmlspecialchars($_POST['payment_date'] ?? date('Y-m-d'), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="payments">Payment Method/Status</label>
                    <select id="payments" name="payments" required>
                        <option value="">Select method</option>
                        <option value="Cash" <?= (($_POST['payments'] ?? '') === 'Cash') ? 'selected' : ''; ?>>Cash</option>
                        <option value="GCash" <?= (($_POST['payments'] ?? '') === 'GCash') ? 'selected' : ''; ?>>GCash</option>
                        <option value="Bank Transfer" <?= (($_POST['payments'] ?? '') === 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="Partial" <?= (($_POST['payments'] ?? '') === 'Partial') ? 'selected' : ''; ?>>Partial</option>
                        <option value="Fully Paid" <?= (($_POST['payments'] ?? '') === 'Fully Paid') ? 'selected' : ''; ?>>Fully Paid</option>
                    </select>
                </div>
            </div>

            <div id="tenant-payment-details" class="room-summary-box visible"></div>
            <div id="payment-balance" class="alert alert-success" style="margin-top: 16px;">Balance: ₱0.00</div>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" class="btn btn-primary">Save Payment</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
