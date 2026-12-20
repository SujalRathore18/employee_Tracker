<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pageTitle = 'Task Management';
$currentPage = 'tasks';

$success = '';
$error = '';

// Handle Task Deletion
if (isset($_GET['delete'])) {
    $taskId = intval($_GET['delete']);
    try {
        $pdo->prepare("DELETE FROM tasks WHERE id = ?")->execute([$taskId]);
        $success = 'Task deleted successfully.';
    } catch (Exception $e) {
        $error = 'Error deleting task: ' . $e->getMessage();
    }
}

// Handle Add / Edit Task
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $assigned_to = intval($_POST['assigned_to'] ?? 0);
    $priority = trim($_POST['priority'] ?? 'Medium');
    $status = trim($_POST['status'] ?? 'Pending');
    $due_date = trim($_POST['due_date'] ?? date('Y-m-d'));
    $editId = intval($_POST['edit_id'] ?? 0);

    if (empty($title) || $assigned_to <= 0) {
        $error = 'Task title and assigned employee are required.';
    } else {
        if ($editId > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, assigned_to = ?, priority = ?, status = ?, due_date = ? WHERE id = ?");
                $stmt->execute([$title, $description, $assigned_to, $priority, $status, $due_date, $editId]);
                $success = 'Task updated successfully.';
            } catch (Exception $e) {
                $error = 'Error updating task: ' . $e->getMessage();
            }
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO tasks (title, description, assigned_to, assigned_by, priority, status, due_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $description, $assigned_to, $_SESSION['user_id'], $priority, $status, $due_date]);

                // Create notification for employee
                createNotification($pdo, $assigned_to, 'New Task Assigned', 'You have been assigned a new task: ' . $title, 'info');

                $success = 'Task assigned successfully.';
            } catch (Exception $e) {
                $error = 'Error assigning task: ' . $e->getMessage();
            }
        }
    }
}

// Fetch all employees for dropdown
$employees = $pdo->query("SELECT u.id, u.name FROM users u WHERE u.role = 'employee' ORDER BY u.name ASC")->fetchAll();

// Fetch all tasks
$stmtTasks = $pdo->query("SELECT t.*, u.name as employee_name, a.name as admin_name
                          FROM tasks t
                          JOIN users u ON t.assigned_to = u.id
                          JOIN users a ON t.assigned_by = a.id
                          ORDER BY t.id DESC");
$tasks = $stmtTasks->fetchAll();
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

<?php include '../includes/admin_sidebar.php'; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>All Assigned Tasks</h3>
        <button class="btn btn-primary btn-sm" onclick="openTaskModal()"><i class="fa-solid fa-plus"></i> Assign New Task</button>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Title & Description</th>
                    <th>Assigned To</th>
                    <th>Assigned By</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tasks)): ?>
                    <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">No tasks recorded yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($task['title']) ?></strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;"><?= htmlspecialchars(substr($task['description'], 0, 60)) ?>...</div>
                            </td>
                            <td><?= htmlspecialchars($task['employee_name']) ?></td>
                            <td><?= htmlspecialchars($task['admin_name']) ?></td>
                            <td><span class="badge <?= strtolower($task['priority']) ?>"><?= $task['priority'] ?></span></td>
                            <td><span class="badge <?= strtolower(str_replace(' ', '', $task['status'])) ?>"><?= $task['status'] ?></span></td>
                            <td><?= $task['due_date'] ?></td>
                            <td>
                                <button class="btn btn-secondary btn-sm" onclick='editTask(<?= json_encode($task) ?>)'><i class="fa-solid fa-pen"></i></button>
                                <a href="tasks.php?delete=<?= $task['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this task?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Task Modal -->
<div id="taskModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; width: 100%; max-width: 550px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow-lg);">
        <div style="background: var(--primary); color: #FFFFFF; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center;">
            <h3 id="taskModalTitle" style="font-size: 1.1rem;">Assign New Task</h3>
            <button onclick="closeTaskModal()" style="background: none; border: none; color: #FFFFFF; font-size: 1.2rem; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="tasks.php" method="POST" style="padding: 24px;">
            <input type="hidden" name="edit_id" id="task_edit_id" value="">
            <div class="form-group">
                <label class="form-label">Task Title</label>
                <input type="text" name="title" id="task_title" class="form-control" placeholder="e.g. Implement user authentication module" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description & Requirements</label>
                <textarea name="description" id="task_desc" class="form-control" rows="3" placeholder="Provide clear task instructions..."></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Assign To Employee</label>
                    <select name="assigned_to" id="task_assigned_to" class="form-control" required>
                        <option value="">Select Employee</option>
                        <?php foreach ($employees as $emp): ?>
                            <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Priority</label>
                    <select name="priority" id="task_priority" class="form-control">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                        <option value="Urgent">Urgent</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" id="task_status" class="form-control">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" id="task_due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn btn-secondary" onclick="closeTaskModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Task</button>
            </div>
        </form>
    </div>
</div>

<script>
function openTaskModal() {
    document.getElementById('taskModalTitle').innerText = 'Assign New Task';
    document.getElementById('task_edit_id').value = '';
    document.getElementById('task_title').value = '';
    document.getElementById('task_desc').value = '';
    document.getElementById('task_assigned_to').value = '';
    document.getElementById('task_priority').value = 'Medium';
    document.getElementById('task_status').value = 'Pending';
    document.getElementById('taskModal').style.display = 'flex';
}

function editTask(task) {
    document.getElementById('taskModalTitle').innerText = 'Edit Task';
    document.getElementById('task_edit_id').value = task.id;
    document.getElementById('task_title').value = task.title;
    document.getElementById('task_desc').value = task.description;
    document.getElementById('task_assigned_to').value = task.assigned_to;
    document.getElementById('task_priority').value = task.priority;
    document.getElementById('task_status').value = task.status;
    document.getElementById('task_due_date').value = task.due_date;
    document.getElementById('taskModal').style.display = 'flex';
}

function closeTaskModal() {
    document.getElementById('taskModal').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
