<?php
require_once __DIR__ . '/../includes/auth.php';
requireEmployee();

$pageTitle = 'Employee Dashboard';
$currentPage = 'dashboard';

$userId = $_SESSION['user_id'];

// Stats
$myTasksCount = $pdo->query("SELECT COUNT(*) FROM tasks WHERE assigned_to = $userId")->fetchColumn();
$pendingTasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE assigned_to = $userId AND status = 'Pending'")->fetchColumn();
$completedTasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE assigned_to = $userId AND status = 'Completed'")->fetchColumn();
$totalHours = $pdo->query("SELECT COALESCE(SUM(total_hours), 0) FROM timesheets WHERE employee_id = $userId AND status = 'Approved'")->fetchColumn();

// Recent active tasks
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE assigned_to = ? AND status != 'Completed' ORDER BY due_date ASC LIMIT 5");
$stmt->execute([$userId]);
$activeTasks = $stmt->fetchAll();

// Notifications
$stmtNotif = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmtNotif->execute([$userId]);
$notifications = $stmtNotif->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — Task Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.main.css">
</head>
<body>

<?php include '../includes/employee_sidebar.php'; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary"><i class="fa-solid fa-briefcase"></i></div>
        <div class="stat-details">
            <h3><?= $myTasksCount ?></h3>
            <p>Assigned Tasks</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i class="fa-solid fa-spinner"></i></div>
        <div class="stat-details">
            <h3><?= $pendingTasks ?></h3>
            <p>Pending / In Progress</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i class="fa-solid fa-check-double"></i></div>
        <div class="stat-details">
            <h3><?= $completedTasks ?></h3>
            <p>Tasks Completed</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon primary" style="background-color: #F1F5F9; color: var(--primary);"><i class="fa-solid fa-stopwatch"></i></div>
        <div class="stat-details">
            <h3><?= number_format($totalHours, 1) ?>h</h3>
            <p>Worked Hours</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px;">
    <div class="card">
        <div class="card-header">
            <h3>My Active Tasks</h3>
            <a href="tasks.php" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="card-body table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activeTasks)): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No active tasks assigned.</td></tr>
                    <?php else: ?>
                        <?php foreach ($activeTasks as $task): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($task['title']) ?></strong></td>
                                <td><span class="badge <?= strtolower($task['priority']) ?>"><?= $task['priority'] ?></span></td>
                                <td><?= $task['due_date'] ?></td>
                                <td><span class="badge <?= strtolower(str_replace(' ', '', $task['status'])) ?>"><?= $task['status'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Recent Notifications</h3>
        </div>
        <div class="card-body">
            <?php if (empty($notifications)): ?>
                <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; padding: 20px;">No new notifications.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($notifications as $n): ?>
                        <div style="padding: 12px; border-left: 4px solid <?= $n['type'] === 'success' ? 'var(--success)' : ($n['type'] === 'danger' ? 'var(--danger)' : 'var(--accent)') ?>; background: #F8FAFC; border-radius: 4px;">
                            <h5 style="font-size: 0.85rem; font-weight: 700;"><?= htmlspecialchars($n['title']) ?></h5>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;"><?= htmlspecialchars($n['message']) ?></p>
                            <span style="font-size: 0.7rem; color: #94A3B8; display: block; margin-top: 4px;"><?= date('M j, g:i a', strtotime($n['created_at'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
