<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirectWithMessage(string $url, string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type,
    ];
    header('Location: ' . $url);
    exit;
}

if (!isset($_SESSION['admin_id']) || (int) $_SESSION['admin_id'] <= 0) {
    unset($_SESSION['admin_id'], $_SESSION['admin_username']);
    header('Location: /boarding-house-system/login.php');
    exit;
}
