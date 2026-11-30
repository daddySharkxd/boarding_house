<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$pageTitle = 'Edit Payment';
$paymentId = (int) ($_GET['id'] ?? 0);

if ($paymentId <= 0) {
    redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment record not found.', 'danger');
}

$paymentStmt = $pdo->prepare('SELECT * FROM tenant_payments WHERE payment_id = :payment_id LIMIT 1');
$paymentStmt->execute(['payment_id' => $paymentId]);
$payment = $paymentStmt->fetch();

if (!$payment) {
    redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment record not found.', 'danger');
}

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
        $errors[] = 'All required payment fields must be provided.';
    }

    if (empty($errors)) {
        $balance = max(0, (float) $monthlyRent - (float) $amountPaid);
        $status = (float) $amountPaid >= (float) $monthlyRent ? 'Fully Paid' : ((float) $amountPaid > 0 ? 'Partial' : 'Unpaid');

        $query = $pdo->prepare(
            'UPDATE tenant_payments SET tenant_id = :tenant_id, room_no = :room_no, month = :month, monthly_rent = :monthly_rent, amount_paid = :amount_paid, balance = :balance, payment_date = :payment_date, payments = :payments WHERE payment_id = :payment_id'
        );
        $tenantInfo = $pdo->prepare('SELECT room_no FROM tenants WHERE tenant_id = :tenant_id LIMIT 1');
        $tenantInfo->execute(['tenant_id' => (int) $tenantId]);
        $tenant = $tenantInfo->fetch();

        if (!$tenant) {
            $errors[] = 'Selected tenant is invalid.';
        }

        if (empty($errors)) {
            $query->execute([
                'tenant_id' => (int) $tenantId,
                'room_no' => (int) $tenant['room_no'],
                'month' => $month,
                'monthly_rent' => (float) $monthlyRent,
                'amount_paid' => (float) $amountPaid,
                'balance' => $balance,
                'payment_date' => $paymentDate ?: null,
                'payments' => $status === 'Fully Paid' ? 'Fully Paid' : ($status === 'Partial' ? 'Partial' : 'Unpaid'),
                'payment_id' => $paymentId,
            ]);

            redirectWithMessage('/boarding-house-system/payments/index.php', 'Payment updated successfully.');
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Edit Payment</h2>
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
                            <option value="<?= (int) $tenant['tenant_id']; ?>" <?= (((string) ($_POST['tenant_id'] ?? $payment['tenant_id'])) === (string) $tenant['tenant_id']) ? 'selected' : ''; ?>><?= htmlspecialchars($tenant['tenant_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-group">
                    <label for="month">Month</label>
                    <input id="month" name="month" type="month" value="<?= htmlspecialchars($_POST['month'] ?? $payment['month'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="monthly_rent">Monthly Rent</label>
                    <input id="monthly_rent" name="monthly_rent" type="number" step="0.01" min="0" value="<?= htmlspecialchars($_POST['monthly_rent'] ?? $payment['monthly_rent'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="amount_paid">Amount Paid</label>
                    <input id="amount_paid" name="amount_paid" type="number" step="0.01" min="0" value="<?= htmlspecialchars($_POST['amount_paid'] ?? $payment['amount_paid'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="payment_date">Payment Date</label>
                    <input id="payment_date" name="payment_date" type="date" value="<?= htmlspecialchars($_POST['payment_date'] ?? $payment['payment_date'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="payments">Payment Method/Status</label>
                    <select id="payments" name="payments" required>
                        <option value="">Select method</option>
                        <option value="Cash" <?= (($_POST['payments'] ?? $payment['payments']) === 'Cash') ? 'selected' : ''; ?>>Cash</option>
                        <option value="GCash" <?= (($_POST['payments'] ?? $payment['payments']) === 'GCash') ? 'selected' : ''; ?>>GCash</option>
                        <option value="Bank Transfer" <?= (($_POST['payments'] ?? $payment['payments']) === 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="Partial" <?= (($_POST['payments'] ?? $payment['payments']) === 'Partial') ? 'selected' : ''; ?>>Partial</option>
                        <option value="Fully Paid" <?= (($_POST['payments'] ?? $payment['payments']) === 'Fully Paid') ? 'selected' : ''; ?>>Fully Paid</option>
                    </select>
                </div>
            </div>

            <div id="tenant-payment-details" class="room-summary-box visible"></div>
            <div id="payment-balance" class="alert alert-success" style="margin-top: 16px;">Balance: ₱0.00</div>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" class="btn btn-primary">Update Payment</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
