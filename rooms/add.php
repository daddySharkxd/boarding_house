<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Add Room';
$pdo = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomNo = trim($_POST['room_no'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $roomType = trim($_POST['room'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $rent = trim($_POST['rent'] ?? '');
    $status = trim($_POST['status'] ?? 'Available');

    $errors = [];

    if ($roomNo === '' || $roomType === '' || $capacity === '' || $rent === '') {
        $errors[] = 'Room number, type, capacity, and rent are required.';
    }

    if (!is_numeric($capacity) || (int) $capacity <= 0) {
        $errors[] = 'Capacity must be a positive number.';
    }

    if (!is_numeric($rent) || (float) $rent < 0) {
        $errors[] = 'Monthly rent must be a valid amount.';
    }

    if (empty($errors)) {
        $exists = $pdo->prepare('SELECT room_no FROM rooms WHERE room_no = :room_no LIMIT 1');
        $exists->execute(['room_no' => (int) $roomNo]);
        if ($exists->fetch()) {
            $errors[] = 'A room with this number already exists.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO rooms (room_no, contact, room, capacity, rent, status) VALUES (:room_no, :contact, :room, :capacity, :rent, :status)'
        );
        $stmt->execute([
            'room_no' => (int) $roomNo,
            'contact' => $contact,
            'room' => $roomType,
            'capacity' => (int) $capacity,
            'rent' => (float) $rent,
            'status' => $status,
        ]);

        redirectWithMessage('/boarding-house-system/rooms/index.php', 'Room added successfully.');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <h2>Add Room</h2>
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
                    <input id="room_no" name="room_no" type="number" min="1" value="<?= htmlspecialchars($_POST['room_no'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="contact">Contact</label>
                    <input id="contact" name="contact" type="text" value="<?= htmlspecialchars($_POST['contact'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="field-group">
                    <label for="room">Room Type</label>
                    <select id="room" name="room" required>
                        <option value="">Select room type</option>
                        <option value="Shared" <?= (($_POST['room'] ?? '') === 'Shared') ? 'selected' : ''; ?>>Shared</option>
                        <option value="Double" <?= (($_POST['room'] ?? '') === 'Double') ? 'selected' : ''; ?>>Double</option>
                        <option value="Single" <?= (($_POST['room'] ?? '') === 'Single') ? 'selected' : ''; ?>>Single</option>
                        <option value="Dormitory" <?= (($_POST['room'] ?? '') === 'Dormitory') ? 'selected' : ''; ?>>Dormitory</option>
                    </select>
                </div>
                <div class="field-group">
                    <label for="capacity">Capacity</label>
                    <input id="capacity" name="capacity" type="number" min="1" value="<?= htmlspecialchars($_POST['capacity'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="rent">Monthly Rent</label>
                    <input id="rent" name="rent" type="number" step="0.01" min="0" value="<?= htmlspecialchars($_POST['rent'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Available" <?= (($_POST['status'] ?? 'Available') === 'Available') ? 'selected' : ''; ?>>Available</option>
                        <option value="Maintenance" <?= (($_POST['status'] ?? 'Available') === 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" class="btn btn-primary">Save Room</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
