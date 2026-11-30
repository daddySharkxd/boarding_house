<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Manage Users';
$pdo = getDb();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $errors[] = 'Username and password are required.';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO admins (username, password) VALUES (:username, :password)');
                $stmt->execute([
                    'username' => $username,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                redirectWithMessage('/boarding-house-system/users/index.php', 'User added successfully.');
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $errors[] = 'That username is already in use.';
                } else {
                    throw $e;
                }
            }
        }
    } elseif ($action === 'delete') {
        $userId = (int) ($_POST['user_id'] ?? 0);
        if ($userId > 0) {
            $stmt = $pdo->prepare('DELETE FROM admins WHERE id = :id');
            $stmt->execute(['id' => $userId]);
            redirectWithMessage('/boarding-house-system/users/index.php', 'User removed.');
        }
    }
}

$users = $pdo->query('SELECT id, username, created_at FROM admins ORDER BY id')->fetchAll();
include __DIR__ . '/../includes/header.php';
$pageEyebrow = 'Administration';
$pageHeading = 'Manage Users';
$pageDescription = 'Create and remove administrator accounts for this system.';
include __DIR__ . '/../includes/page-header.php';
?>

<?php if ($errors): ?>
    <div class="flash-message flash-error">
        <?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<div class="panel">
    <div class="panel-header"><h3>Add User</h3></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="action" value="add">
        <div class="field-group">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" required maxlength="100" value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="field-group">
            <label for="password">Password</label>
            <div class="password-input-wrap">
                <input id="password" name="password" type="password" required minlength="6" autocomplete="new-password">
                <button class="password-toggle" type="button" aria-label="Show password" aria-controls="password" aria-pressed="false" title="Show password">
                    <svg class="password-icon-show" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <svg class="password-icon-hide" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 3 18 18"></path>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.1 3.9"></path>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div class="field-group full-width">
            <button class="btn btn-primary" type="submit">Add User</button>
        </div>
    </form>
</div>

<div class="panel" style="margin-top: 18px;">
    <div class="panel-header"><h3>System Users</h3></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>ID</th><th>Username</th><th>Created</th><th>Action</th></tr></thead>
            <tbody>
                <?php if (!$users): ?>
                    <tr><td colspan="4" class="muted-text">No users found.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= (int) $user['id']; ?></td>
                            <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($user['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="action-links">
                                <form method="post" onsubmit="return confirm('Remove this user?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?= (int) $user['id']; ?>">
                                    <button class="danger" type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
