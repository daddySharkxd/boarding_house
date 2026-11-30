<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Edit Room';
$pdo = getDb();
$roomNo = (int) ($_GET['id'] ?? 0);

if ($roomNo <= 0) {
    redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room not found.', 'danger');
}

$stmt = $pdo->prepare('SELECT * FROM rooms WHERE room_no = :room_no LIMIT 1');
$stmt->execute(['room_no' => $roomNo]);
$room = $stmt->fetch();

if (!$room) {
    redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room not found.', 'danger');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact = trim($_POST['contact'] ?? '');
    $roomType = trim($_POST['room'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $rent = trim($_POST['rent'] ?? '');
    $status = trim($_POST['status'] ?? 'Available');

    $errors = [];

    if ($roomType === '' || $capacity === '' || $rent === '') {
        $errors[] = 'Room type, capacity, and rent are required.';
    }

    if (!is_numeric($capacity) || (int) $capacity <= 0) {
        $errors[] = 'Capacity must be a positive number.';
    }

    if (!is_numeric($rent) || (float) $rent < 0) {
        $errors[] = 'Rent must be a valid amount.';
    }

    if (empty($errors)) {
        $update = $pdo->prepare(
            'UPDATE rooms SET contact = :contact, room = :room, capacity = :capacity, rent = :rent, status = :status WHERE room_no = :room_no'
        );
        $update->execute([
            'contact' => $contact,
            'room' => $roomType,
            'capacity' => (int) $capacity,
            'rent' => (float) $rent,
            'status' => $status,
            'room_no' => $roomNo,
        ]);

        redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room updated successfully.');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Edit Room</h2>
            <a href="/boarding-house-system/rooms/index.php" class="btn btn-secondary">Back to List</a>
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
                    <label for="room_no">Room Number</label>
                    <input id="room_no" type="number" value="<?= htmlspecialchars($room['room_no'], ENT_QUOTES, 'UTF-8'); ?>" disabled>
                </div>
                <div class="field-group">
                    <label for="contact">Contact</label>
                    <input id="contact" name="contact" type="text" value="<?= htmlspecialchars($_POST['contact'] ?? $room['contact'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="field-group">
                    <label for="room">Room Type</label>
                    <select id="room" name="room" required>
                        <option value="">Select room type</option>
                        <option value="Shared" <?= (($_POST['room'] ?? $room['room']) === 'Shared') ? 'selected' : ''; ?>>Shared</option>
                        <option value="Double" <?= (($_POST['room'] ?? $room['room']) === 'Double') ? 'selected' : ''; ?>>Double</option>
                        <option value="Single" <?= (($_POST['room'] ?? $room['room']) === 'Single') ? 'selected' : ''; ?>>Single</option>
                        <option value="Dormitory" <?= (($_POST['room'] ?? $room['room']) === 'Dormitory') ? 'selected' : ''; ?>>Dormitory</option>
                    </select>
                </div>
                <div class="field-group">
                    <label for="capacity">Capacity</label>
                    <input id="capacity" name="capacity" type="number" min="1" value="<?= htmlspecialchars($_POST['capacity'] ?? $room['capacity'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="rent">Monthly Rent</label>
                    <input id="rent" name="rent" type="number" step="0.01" min="0" value="<?= htmlspecialchars($_POST['rent'] ?? $room['rent'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Available" <?= (($_POST['status'] ?? $room['status']) === 'Available') ? 'selected' : ''; ?>>Available</option>
                        <option value="Partially Occupied" <?= (($_POST['status'] ?? $room['status']) === 'Partially Occupied') ? 'selected' : ''; ?>>Partially Occupied</option>
                        <option value="Full" <?= (($_POST['status'] ?? $room['status']) === 'Full') ? 'selected' : ''; ?>>Full</option>
                        <option value="Maintenance" <?= (($_POST['status'] ?? $room['status']) === 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" class="btn btn-primary">Update Room</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
