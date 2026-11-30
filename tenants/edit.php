<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getDb();
$pageTitle = 'Edit Tenant';
$tenantId = (int) ($_GET['id'] ?? 0);

if ($tenantId <= 0) {
    redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant not found.', 'danger');
}

$stmt = $pdo->prepare('SELECT * FROM tenants WHERE tenant_id = :tenant_id LIMIT 1');
$stmt->execute(['tenant_id' => $tenantId]);
$tenant = $stmt->fetch();

if (!$tenant) {
    redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant not found.', 'danger');
}

$rooms = $pdo->query('SELECT r.*, COALESCE(t.occupied, 0) AS occupied, (r.capacity - COALESCE(t.occupied, 0)) AS available_slots FROM rooms r LEFT JOIN (SELECT room_no, SUM(bed_spaces) AS occupied FROM tenants GROUP BY room_no) t ON t.room_no = r.room_no ORDER BY r.room_no')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomNo = trim($_POST['room_no'] ?? '');
    $bedSpaces = filter_var($_POST['bed_spaces'] ?? null, FILTER_VALIDATE_INT);
    $surname = trim($_POST['surname'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $middleInitial = trim($_POST['middle_initial'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $guardian = trim($_POST['guardian'] ?? '');

    $errors = [];

    if ($roomNo === '' || $surname === '' || $firstName === '' || $gender === '' || $contact === '') {
        $errors[] = 'Please fill in the required tenant details.';
    }

    if ($bedSpaces === false || $bedSpaces === null || $bedSpaces < 1) {
        $errors[] = 'Bed spaces must be a whole number greater than zero.';
    }

    if (empty($errors)) {
        $pdo->beginTransaction();
        $roomStmt = $pdo->prepare('SELECT room_no, capacity FROM rooms WHERE room_no = :room_no LIMIT 1 FOR UPDATE');
        $roomStmt->execute(['room_no' => (int) $roomNo]);
        $room = $roomStmt->fetch();

        if (!$room) {
            $errors[] = 'Selected room does not exist.';
        } else {
            $occupancyStmt = $pdo->prepare('SELECT COALESCE(SUM(bed_spaces), 0) FROM tenants WHERE room_no = :room_no AND tenant_id != :tenant_id');
            $occupancyStmt->execute(['room_no' => (int) $roomNo, 'tenant_id' => $tenantId]);
            $occupied = (int) $occupancyStmt->fetchColumn();

            if ($occupied + $bedSpaces > (int) $room['capacity']) {
                $errors[] = 'Cannot assign this tenant. The selected bed spaces exceed this room\'s remaining capacity.';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE tenants SET room_no = :room_no, bed_spaces = :bed_spaces, surname = :surname, first_name = :first_name, middle_initial = :middle_initial, gender = :gender, contact = :contact, address = :address, guardian = :guardian WHERE tenant_id = :tenant_id'
        );
        $stmt->execute([
            'room_no' => (int) $roomNo,
            'bed_spaces' => $bedSpaces,
            'surname' => $surname,
            'first_name' => $firstName,
            'middle_initial' => $middleInitial,
            'gender' => $gender,
            'contact' => $contact,
            'address' => $address,
            'guardian' => $guardian,
            'tenant_id' => $tenantId,
        ]);

        $pdo->commit();
        redirectWithMessage('/boarding-house-system/tenants/index.php', 'Tenant updated successfully.');
    }

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Edit Tenant</h2>
            <a href="/boarding-house-system/tenants/index.php" class="btn btn-secondary">Back to List</a>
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
                    <label for="room_no">Room</label>
                    <select id="room_no" name="room_no" required>
                        <option value="">Select room</option>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?= (int) $room['room_no']; ?>" <?= ((string) ($_POST['room_no'] ?? $tenant['room_no'])) === (string) $room['room_no'] ? 'selected' : ''; ?>>Room <?= htmlspecialchars($room['room_no'], ENT_QUOTES, 'UTF-8'); ?> - <?= htmlspecialchars($room['room'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-group">
                    <label for="bed_spaces">Bed spaces</label>
                    <input id="bed_spaces" name="bed_spaces" type="number" min="1" step="1" value="<?= htmlspecialchars($_POST['bed_spaces'] ?? $tenant['bed_spaces'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="surname">Surname</label>
                    <input id="surname" name="surname" type="text" value="<?= htmlspecialchars($_POST['surname'] ?? $tenant['surname'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="first_name">First Name</label>
                    <input id="first_name" name="first_name" type="text" value="<?= htmlspecialchars($_POST['first_name'] ?? $tenant['first_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="middle_initial">Middle Initial</label>
                    <input id="middle_initial" name="middle_initial" type="text" value="<?= htmlspecialchars($_POST['middle_initial'] ?? $tenant['middle_initial'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="field-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male" <?= (($_POST['gender'] ?? $tenant['gender']) === 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?= (($_POST['gender'] ?? $tenant['gender']) === 'Female') ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <div class="field-group">
                    <label for="contact">Contact</label>
                    <input id="contact" name="contact" type="text" value="<?= htmlspecialchars($_POST['contact'] ?? $tenant['contact'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group full-width">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" required><?= htmlspecialchars($_POST['address'] ?? $tenant['address'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="field-group full-width">
                    <label for="guardian">Guardian</label>
                    <input id="guardian" name="guardian" type="text" value="<?= htmlspecialchars($_POST['guardian'] ?? $tenant['guardian'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>

            <div class="room-summary-box" id="room-details"></div>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" class="btn btn-primary">Update Tenant</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
