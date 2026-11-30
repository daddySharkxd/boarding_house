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
<aside id="app-sidebar" class="sidebar border-r border-white/10 bg-house-900 text-white">
    <div class="brand-block">
        <div class="brand-mark bg-house-500" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/><path d="M8 10h.01M16 10h.01"/></svg>
        </div>
        <div>
            <div class="brand-name">Boarding House</div>
            <small>Management</small>
        </div>
    </div>

    <nav class="sidebar-nav" aria-label="Main navigation">
        <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="<?= $dashboardLink; ?>" <?= $currentPage === 'dashboard.php' ? 'aria-current="page"' : ''; ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg> Dashboard
        </a>
        <a class="nav-link <?= strpos($currentPage, 'tenant') !== false ? 'active' : ''; ?>" href="<?= $tenantsLink; ?>" <?= strpos($currentPage, 'tenant') !== false ? 'aria-current="page"' : ''; ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg> Tenants
        </a>
        <a class="nav-link <?= strpos($currentPage, 'room') !== false ? 'active' : ''; ?>" href="<?= $roomsLink; ?>" <?= strpos($currentPage, 'room') !== false ? 'aria-current="page"' : ''; ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20v-8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8"/><path d="M3 16h18M5 10V6a2 2 0 0 1 2-2h3v6M14 4h3a2 2 0 0 1 2 2v4"/></svg> Rooms
        </a>
        <a class="nav-link <?= strpos($currentPage, 'payment') !== false ? 'active' : ''; ?>" href="<?= $paymentsLink; ?>" <?= strpos($currentPage, 'payment') !== false ? 'aria-current="page"' : ''; ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20M7 15h3"/></svg> Payments
        </a>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/users/') !== false ? 'active' : ''; ?>" href="<?= $usersLink; ?>" <?= strpos($_SERVER['PHP_SELF'], '/users/') !== false ? 'aria-current="page"' : ''; ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg> Manage Users
        </a>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'active' : ''; ?>" href="<?= $reportsLink; ?>" <?= strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'aria-current="page"' : ''; ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-5 5"/><path d="M15 9h4v4"/></svg> Reports
        </a>
        <a class="nav-link report-sub-link <?= $currentPage === 'income.php' ? 'active' : ''; ?>" href="<?= $incomeReportLink; ?>">
            <span aria-hidden="true">↳</span> Monthly Income Summary
        </a>
        <a class="nav-link report-sub-link <?= $currentPage === 'unpaid.php' ? 'active' : ''; ?>" href="<?= $unpaidReportLink; ?>">
            <span aria-hidden="true">↳</span> Unpaid Balances
        </a>
    </nav>
</aside>
