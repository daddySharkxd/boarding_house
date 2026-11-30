<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Tenants';
$pdo = getDb();

$search = trim($_GET['q'] ?? '');
$query = 'SELECT t.*, r.room AS room_type, r.rent,
          COALESCE((SELECT SUM(tp.monthly_rent - tp.amount_paid) FROM tenant_payments tp WHERE tp.tenant_id = t.tenant_id), 0) AS outstanding
          FROM tenants t
          LEFT JOIN rooms r ON r.room_no = t.room_no';
$params = [];
if ($search !== '') {
    $query .= ' WHERE LOWER(CONCAT(t.first_name, " ", t.surname, " ", t.contact, " ", t.room_no)) LIKE :search';
    $params['search'] = '%' . strtolower($search) . '%';
}
$query .= ' ORDER BY t.tenant_id DESC';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$tenants = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Tenants';
$pageHeading = 'Tenant records';
$pageDescription = 'Manage resident profiles, room assignments, and account balances.';
$pageActionLabel = 'Add Tenant';
$pageActionHref = '/boarding-house-system/tenants/add.php';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Search</h3>
    </div>
    <div class="form-grid">
        <div class="field-group full-width">
            <input type="text" data-search-table="tenant-table" placeholder="Search by name, room, or contact" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>
</div>

<div class="panel" style="margin-top: 18px;">
    <div class="table-wrap">
        <table class="table" id="tenant-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Room</th>
                    <th>Surname</th>
                    <th>First Name</th>
                    <th>M.I.</th>
                    <th>Gender</th>
                    <th>Contact</th>
                    <th>Guardian</th>
                    <th>Outstanding</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tenants)): ?>
                    <tr>
                        <td colspan="10" class="muted-text">No tenant records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tenants as $tenant): ?>
                        <tr>
                            <td><?= htmlspecialchars($tenant['tenant_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['room_no'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['surname'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['first_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['middle_initial'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['gender'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['contact'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($tenant['guardian'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>₱<?= number_format((float) $tenant['outstanding'], 2); ?></td>
                            <td class="action-links">
                                <a href="/boarding-house-system/tenants/view.php?id=<?= (int) $tenant['tenant_id']; ?>">View</a>
                                <a href="/boarding-house-system/tenants/edit.php?id=<?= (int) $tenant['tenant_id']; ?>">Edit</a>
                                <a href="/boarding-house-system/tenants/delete.php?id=<?= (int) $tenant['tenant_id']; ?>" class="danger" data-confirm-delete="Are you sure you want to delete this tenant?">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
