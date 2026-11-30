<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Tenant Report';
$pdo = getDb();
$tenants = $pdo->query(
    'SELECT t.*, r.room AS room_type, COALESCE((SELECT SUM(tp.monthly_rent - tp.amount_paid) FROM tenant_payments tp WHERE tp.tenant_id = t.tenant_id), 0) AS outstanding
     FROM tenants t
     LEFT JOIN rooms r ON r.room_no = t.room_no
     ORDER BY t.tenant_id DESC'
)->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Reports';
$pageHeading = 'Tenant list';
$pageDescription = 'Tenant directory with room assignments and outstanding balances.';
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
                    <th>Room</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Guardian</th>
                    <th>Outstanding</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tenants as $tenant): ?>
                    <tr>
                        <td><?= htmlspecialchars($tenant['tenant_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($tenant['room_no'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($tenant['first_name'] . ' ' . $tenant['surname'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($tenant['contact'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($tenant['guardian'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>₱<?= number_format((float) $tenant['outstanding'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
