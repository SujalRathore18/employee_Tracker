<?php
require_once __DIR__ . '/../includes/auth.php';
requireEmployee();

$pageTitle = 'My Assigned Tasks';
$currentPage = 'tasks';

$userId = $_SESSION['user_id'];
$success = '';

// Update Task Status
if (isset($_POST['update_status'])) {
    $taskId = intval($_POST['task_id']);
    $newStatus = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ? AND assigned_to = ?");
    $stmt->execute([$newStatus, $taskId, $userId]);
    $success = "Task status updated to $newStatus.";
}

// Fetch all my tasks
$stmt = $pdo->prepare("SELECT t.*, u.name as assigned_by_name FROM tasks t JOIN users u ON t.assigned_by = u.id WHERE t.assigned_to = ? ORDER BY t.due_date ASC");
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll();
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

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>Tasks Assigned to Me</h3>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Title & Description</th>
                    <th>Assigned By</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tasks)): ?>
                    <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No tasks assigned to you yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td style="max-width: 300px;">
                                <strong><?= htmlspecialchars($task['title']) ?></strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;"><?= htmlspecialchars($task['description']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($task['assigned_by_name']) ?></td>
                            <td><span class="badge <?= strtolower($task['priority']) ?>"><?= $task['priority'] ?></span></td>
                            <td><?= $task['due_date'] ?></td>
                            <td><span class="badge <?= strtolower(str_replace(' ', '', $task['status'])) ?>"><?= $task['status'] ?></span></td>
                            <td>
                                <form action="tasks.php" method="POST">
                                    <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                    <select name="status" class="form-control" style="width: 130px; font-size: 0.8rem; padding: 4px;" onchange="this.form.submit()">
                                        <option value="Pending" <?= $task['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="In Progress" <?= $task['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="Completed" <?= $task['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
