<?php
$currentPage = $currentPage ?? 'dashboard';
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <h2><i class="fa-solid fa-chart-line"></i> <span>Employee Portal</span></h2>
    </div>
    <ul class="sidebar-menu">
        <li class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <a href="dashboard.php"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
        </li>
        <li class="<?= $currentPage === 'tasks' ? 'active' : '' ?>">
            <a href="tasks.php"><i class="fa-solid fa-list-check"></i> <span>My Tasks</span></a>
        </li>
        <li class="<?= $currentPage === 'timesheet' ? 'active' : '' ?>">
            <a href="timesheet.php"><i class="fa-solid fa-clock"></i> <span>Timesheet Entry</span></a>
        </li>
        <li class="<?= $currentPage === 'history' ? 'active' : '' ?>">
            <a href="history.php"><i class="fa-solid fa-history"></i> <span>Timesheet History</span></a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <div class="user-mini">
            <div class="user-avatar" style="background-color: var(--success);">
                <?= strtoupper(substr($_SESSION['name'] ?? 'Employee', 0, 1)) ?>
            </div>
            <div class="user-info">
                <h4><?= htmlspecialchars($_SESSION['name'] ?? 'Employee') ?></h4>
                <p>Staff Member</p>
            </div>
        </div>
    </div>
</div>

<div class="main-wrapper">
    <header class="header">
        <div class="header-title">
            <h1><?= htmlspecialchars($pageTitle ?? 'Employee Portal') ?></h1>
        </div>
        <div class="header-actions">
            <span style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-regular fa-calendar"></i> <?= date('F j, Y') ?></span>
            <a href="../logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </header>
    <div class="content-body">
