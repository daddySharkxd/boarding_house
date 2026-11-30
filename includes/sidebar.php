<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$dashboardLink = '/boarding-house-system/dashboard.php';
$tenantsLink = '/boarding-house-system/tenants/index.php';
$roomsLink = '/boarding-house-system/rooms/index.php';
$paymentsLink = '/boarding-house-system/payments/index.php';
$usersLink = '/boarding-house-system/users/index.php';
$reportsLink = '/boarding-house-system/reports/tenants.php';
$incomeReportLink = '/boarding-house-system/reports/income.php';
$unpaidReportLink = '/boarding-house-system/reports/unpaid.php';
?>
<aside class="sidebar border-r border-white/10 bg-house-900 text-white">
    <div class="brand-block">
        <div class="brand-mark bg-house-500">BH</div>
        <div>
            <div class="brand-name">Boarding House</div>
            <small>Management</small>
        </div>
    </div>

    <nav class="sidebar-nav" aria-label="Main navigation">
        <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="<?= $dashboardLink; ?>" <?= $currentPage === 'dashboard.php' ? 'aria-current="page"' : ''; ?>>
            <span>🏠</span> Dashboard
        </a>
        <a class="nav-link <?= strpos($currentPage, 'tenant') !== false ? 'active' : ''; ?>" href="<?= $tenantsLink; ?>" <?= strpos($currentPage, 'tenant') !== false ? 'aria-current="page"' : ''; ?>>
            <span>👥</span> Tenants
        </a>
        <a class="nav-link <?= strpos($currentPage, 'room') !== false ? 'active' : ''; ?>" href="<?= $roomsLink; ?>" <?= strpos($currentPage, 'room') !== false ? 'aria-current="page"' : ''; ?>>
            <span>🛏️</span> Rooms
        </a>
        <a class="nav-link <?= strpos($currentPage, 'payment') !== false ? 'active' : ''; ?>" href="<?= $paymentsLink; ?>" <?= strpos($currentPage, 'payment') !== false ? 'aria-current="page"' : ''; ?>>
            <span>💰</span> Payments
        </a>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/users/') !== false ? 'active' : ''; ?>" href="<?= $usersLink; ?>" <?= strpos($_SERVER['PHP_SELF'], '/users/') !== false ? 'aria-current="page"' : ''; ?>>
            <span>👤</span> Manage Users
        </a>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'active' : ''; ?>" href="<?= $reportsLink; ?>" <?= strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'aria-current="page"' : ''; ?>>
            <span>📊</span> Reports
        </a>
        <a class="nav-link report-sub-link <?= $currentPage === 'income.php' ? 'active' : ''; ?>" href="<?= $incomeReportLink; ?>">
            <span>↳</span> Monthly Income Summary
        </a>
        <a class="nav-link report-sub-link <?= $currentPage === 'unpaid.php' ? 'active' : ''; ?>" href="<?= $unpaidReportLink; ?>">
            <span>↳</span> Unpaid Balances
        </a>
    </nav>
</aside>
