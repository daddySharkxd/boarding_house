<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Rooms';
$pdo = getDb();

$search = trim($_GET['q'] ?? '');
$query = 'SELECT r.*, COALESCE(COUNT(t.tenant_id), 0) AS occupied, (r.capacity - COALESCE(COUNT(t.tenant_id), 0)) AS available_slots
          FROM rooms r
          LEFT JOIN tenants t ON t.room_no = r.room_no';
$params = [];
if ($search !== '') {
    $query .= ' WHERE LOWER(CONCAT(r.room_no, " ", r.room, " ", r.status)) LIKE :search';
    $params['search'] = '%' . strtolower($search) . '%';
}
$query .= ' GROUP BY r.room_no, r.contact, r.room, r.capacity, r.rent, r.status ORDER BY r.room_no';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Rooms';
$pageHeading = 'Room management';
$pageDescription = 'Monitor room capacity, occupancy, and monthly rates.';
$pageActionLabel = 'Add Room';
$pageActionHref = '/boarding-house-system/rooms/add.php';
include __DIR__ . '/../includes/page-header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h3>Search</h3>
    </div>
    <div class="form-grid">
        <div class="field-group full-width">
            <input type="text" data-search-table="rooms-table" placeholder="Search room number, type, or status" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>
</div>

<div class="panel" style="margin-top: 18px;">
    <div class="table-wrap">
        <table class="table" id="rooms-table">
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Occupied</th>
                    <th>Available</th>
                    <th>Rent</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rooms)): ?>
                    <tr>
                        <td colspan="8" class="muted-text">No room records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?= htmlspecialchars($room['room_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($room['room'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= (int) $room['capacity']; ?></td>
                            <td><?= (int) $room['occupied']; ?></td>
                            <td><?= (int) $room['available_slots']; ?></td>
                            <td>₱<?= number_format((float) $room['rent'], 2); ?></td>
                            <td><span class="status-badge status-<?= strtolower(str_replace(' ', '-', $room['status'])); ?>"><?= htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="action-links">
                                <a href="/boarding-house-system/rooms/view.php?id=<?= (int) $room['room_no']; ?>">View</a>
                                <a href="/boarding-house-system/rooms/edit.php?id=<?= (int) $room['room_no']; ?>">Edit</a>
                                <a href="/boarding-house-system/rooms/delete.php?id=<?= (int) $room['room_no']; ?>" class="danger" data-confirm-delete="Are you sure you want to delete this room?">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
