<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isAuthenticated = isset($_SESSION['admin_id']) && (int) $_SESSION['admin_id'] > 0;
$destination = $isAuthenticated ? 'dashboard.php' : 'login.php';
header('Location: /boarding-house-system/' . $destination);
exit;
