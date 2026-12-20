<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pageTitle = 'Admin Dashboard';
$currentPage = 'dashboard';

// Fetch statistics
$totalEmployees = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'employee'")->fetchColumn();
$totalTasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$completedTasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status = 'Completed'")->fetchColumn();
$pendingTasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status = 'Pending'")->fetchColumn();
$totalHoursLogged = $pdo->query("SELECT COALESCE(SUM(total_hours), 0) FROM timesheets WHERE status = 'Approved'")->fetchColumn();

// Fetch recent tasks
$stmtTasks = $pdo->query("SELECT t.*, u.name as employee_name FROM tasks t JOIN users u ON t.assigned_to = u.id ORDER BY t.id DESC LIMIT 5");
$recentTasks = $stmtTasks->fetchAll();

// Fetch recent timesheets
$stmtTimesheets = $pdo->query("SELECT ts.*, u.name as employee_name FROM timesheets ts JOIN users u ON ts.employee_id = u.id ORDER BY ts.id DESC LIMIT 5");
$recentTimesheets = $stmtTimesheets->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — Task Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.main.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary"><i class="fa-solid fa-users"></i></div>
        <div class="stat-details">
            <h3><?= $totalEmployees ?></h3>
            <p>Total Employees</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i class="fa-solid fa-list-check"></i></div>
        <div class="stat-details">
            <h3><?= $totalTasks ?></h3>
            <p>Assigned Tasks</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i class="fa-solid fa-circle-check"></i></div>
        <div class="stat-details">
            <h3><?= $completedTasks ?></h3>
            <p>Completed Tasks</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger"><i class="fa-solid fa-hourglass-half"></i></div>
        <div class="stat-details">
            <h3><?= $pendingTasks ?></h3>
            <p>Pending Tasks</p>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 32px;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <h3>Task Status Distribution</h3>
        </div>
        <div class="card-body" style="display: flex; justify-content: center; align-items: center; height: 260px;">
            <canvas id="taskChart" style="max-height: 240px;"></canvas>
        </div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <h3>Hours Summary</h3>
        </div>
        <div class="card-body" style="text-align: center; padding-top: 40px;">
            <div style="font-size: 3rem; font-weight: 700; color: var(--accent);"><?= number_format($totalHoursLogged, 1) ?>h</div>
            <p style="color: var(--text-muted); margin-top: 8px;">Total Approved Work Hours</p>
            <a href="timesheets.php" class="btn btn-primary btn-sm" style="margin-top: 20px;">Review Timesheets</a>
        </div>
    </div>
</div>

<!-- Recent Tasks Table -->
<div class="card">
    <div class="card-header">
        <h3>Recent Tasks Assigned</h3>
        <a href="tasks.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Task Title</th>
                    <th>Assigned To</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentTasks)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No tasks found.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentTasks as $task): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($task['title']) ?></strong></td>
                            <td><?= htmlspecialchars($task['employee_name']) ?></td>
                            <td><span class="badge <?= strtolower($task['priority']) ?>"><?= $task['priority'] ?></span></td>
                            <td><span class="badge <?= strtolower(str_replace(' ', '', $task['status'])) ?>"><?= $task['status'] ?></span></td>
                            <td><?= $task['due_date'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const ctx = document.getElementById('taskChart').getContext('2d');
    const taskChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'In Progress'],
            datasets: [{
                data: [<?= $completedTasks ?>, <?= $pendingTasks ?>, <?= $totalTasks - $completedTasks - $pendingTasks ?>],
                backgroundColor: ['#10B981', '#F59E0B', '#2563EB'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
