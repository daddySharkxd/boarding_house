<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Tenants with Unpaid Balances';
$pdo = getDb();
$tenants = $pdo->query(
    "SELECT t.tenant_id, CONCAT(t.first_name, ' ', t.surname) AS tenant_name, t.room_no,
            COALESCE(SUM(tp.monthly_rent - tp.amount_paid), 0) AS outstanding
     FROM tenants t
     LEFT JOIN tenant_payments tp ON tp.tenant_id = t.tenant_id
     GROUP BY t.tenant_id, t.first_name, t.surname, t.room_no
     HAVING outstanding > 0
     ORDER BY outstanding DESC"
)->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Reports';
$pageHeading = 'Tenants with unpaid balances';
$pageDescription = 'Accounts with rent still due across recorded billing periods.';
$pageActionLabel = 'Print Report';
$pageActionType = 'print';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Tenant</th><th>Room</th><th>Outstanding Balance</th></tr></thead>
            <tbody>
                <?php if (!$tenants): ?>
                    <tr><td colspan="3" class="muted-text">No tenants have unpaid balances.</td></tr>
                <?php else: ?>
                    <?php foreach ($tenants as $tenant): ?>
                        <tr>
                            <td><?= htmlspecialchars($tenant['tenant_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['room_no'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>₱<?= number_format((float) $tenant['outstanding'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
