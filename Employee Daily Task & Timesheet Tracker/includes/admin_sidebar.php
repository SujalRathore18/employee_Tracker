<?php
$currentPage = $currentPage ?? 'dashboard';
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <h2><i class="fa-solid fa-chart-line"></i> <span>Tracker Pro</span></h2>
    </div>
    <ul class="sidebar-menu">
        <li class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <a href="dashboard.php"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
        </li>
        <li class="<?= $currentPage === 'employees' ? 'active' : '' ?>">
            <a href="employees.php"><i class="fa-solid fa-users"></i> <span>Employees</span></a>
        </li>
        <li class="<?= $currentPage === 'tasks' ? 'active' : '' ?>">
            <a href="tasks.php"><i class="fa-solid fa-list-check"></i> <span>Tasks Management</span></a>
        </li>
        <li class="<?= $currentPage === 'timesheets' ? 'active' : '' ?>">
            <a href="timesheets.php"><i class="fa-solid fa-clock"></i> <span>Timesheets</span></a>
        </li>
        <li class="<?= $currentPage === 'reports' ? 'active' : '' ?>">
            <a href="reports.php"><i class="fa-solid fa-chart-pie"></i> <span>Reports</span></a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <div class="user-mini">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['name'] ?? 'Admin', 0, 1)) ?>
            </div>
            <div class="user-info">
                <h4><?= htmlspecialchars($_SESSION['name'] ?? 'Administrator') ?></h4>
                <p>System Admin</p>
            </div>
        </div>
    </div>
</div>

<div class="main-wrapper">
    <header class="header">
        <div class="header-title">
            <h1><?= htmlspecialchars($pageTitle ?? 'Admin Portal') ?></h1>
        </div>
        <div class="header-actions">
            <span style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-regular fa-calendar"></i> <?= date('F j, Y') ?></span>
            <a href="../logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </header>
    <div class="content-body">
