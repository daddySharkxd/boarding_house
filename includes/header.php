<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') : 'Boarding House Management'; ?> | Boarding House System</title>
    <script>
        tailwind = {
            config: {
                theme: {
                    extend: {
                        colors: {
                            house: {
                                50: '#eff8f5',
                                100: '#d9eee7',
                                500: '#168477',
                                600: '#116f65',
                                700: '#125b54',
                                900: '#142b28'
                            },
                            brass: '#c58a36'
                        },
                        boxShadow: {
                            card: '0 1px 2px rgba(20, 43, 40, 0.05), 0 8px 24px rgba(20, 43, 40, 0.04)'
                        }
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="/boarding-house-system/assets/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5f7f6] text-slate-900 antialiased">
    <?php if (isset($_SESSION['admin_id']) && (int) $_SESSION['admin_id'] > 0): ?>
        <div class="app-shell min-h-screen bg-[#f5f7f6]">
            <?php include __DIR__ . '/sidebar.php'; ?>
            <div class="main-panel min-w-0 flex-1">
                <header class="topbar sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
                    <button class="sidebar-toggle rounded-lg border border-slate-200 bg-white text-slate-700 shadow-sm" type="button" aria-label="Toggle menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <div class="topbar-title min-w-0">
                        <h1 class="truncate text-lg font-semibold tracking-normal text-slate-900"><?= htmlspecialchars($pageTitle ?? 'Dashboard', ENT_QUOTES, 'UTF-8'); ?></h1>
                    </div>
                    <div class="topbar-actions flex items-center gap-3">
                        <span class="admin-badge hidden sm:inline-flex"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></span>
                        <a class="logout-link rounded-lg px-3 py-2 text-sm font-semibold" href="/boarding-house-system/logout.php">Log out</a>
                    </div>
                </header>
                <?php if ($flash): ?>
                    <div class="flash-message flash-<?= htmlspecialchars($flash['type'] ?? 'success', ENT_QUOTES, 'UTF-8'); ?>">
                        <?= htmlspecialchars($flash['message'] ?? 'Success', ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                <main class="content-area mx-auto w-full max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
    <?php else: ?>
        <?php if ($flash): ?>
            <div class="flash-message flash-<?= htmlspecialchars($flash['type'] ?? 'success', ENT_QUOTES, 'UTF-8'); ?> auth-flash">
                <?= htmlspecialchars($flash['message'] ?? 'Success', ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
