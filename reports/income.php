<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Monthly Income Summary';
$pdo = getDb();
$selectedMonth = $_GET['month'] ?? date('Y-m');

$query = 'SELECT * FROM monthly_income';
$params = [];
if ($selectedMonth !== '') {
    $query .= ' WHERE month = :month';
    $params['month'] = $selectedMonth;
}
$query .= ' ORDER BY month DESC';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$incomeRows = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Reports';
$pageHeading = 'Monthly income summary';
$pageDescription = 'Expected rent, payments collected, and remaining balances by month.';
$pageActionLabel = 'Print Report';
$pageActionType = 'print';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <form method="GET" class="form-grid" style="margin-bottom: 0;">
        <div class="field-group">
            <label for="month">Filter by month</label>
            <input id="month" name="month" type="month" value="<?= htmlspecialchars($selectedMonth, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="field-group" style="justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">Apply Filter</button>
        </div>
    </form>
</div>

<div class="panel" style="margin-top: 18px;">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Expected Income</th>
                    <th>Collected</th>
                    <th>Remaining Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($incomeRows)): ?>
                    <tr>
                        <td colspan="4" class="muted-text">No income records found for the selected month.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($incomeRows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['month'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>₱<?= number_format((float) $row['expected_income'], 2); ?></td>
                            <td>₱<?= number_format((float) $row['collected'], 2); ?></td>
                            <td>₱<?= number_format((float) $row['remaining_balance'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
