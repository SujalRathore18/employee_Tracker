<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pageTitle = 'Timesheet Approvals';
$currentPage = 'timesheets';

$success = '';
$error = '';

// Handle Approval / Rejection
if (isset($_POST['action'])) {
    $tsId = intval($_POST['ts_id']);
    $action = $_POST['action']; // Approved or Rejected
    $remarks = trim($_POST['remarks'] ?? '');

    try {
        $stmt = $pdo->prepare("UPDATE timesheets SET status = ?, admin_remarks = ? WHERE id = ?");
        $stmt->execute([$action, $remarks, $tsId]);

        // Notify employee
        $ts = $pdo->query("SELECT employee_id, date FROM timesheets WHERE id = $tsId")->fetch();
        createNotification($pdo, $ts['employee_id'], "Timesheet $action", "Your timesheet for " . $ts['date'] . " was $action.", strtolower($action) === 'approved' ? 'success' : 'danger');

        $success = "Timesheet $action successfully.";
    } catch (Exception $e) {
        $error = "Error updating timesheet: " . $e->getMessage();
    }
}

// Fetch pending timesheets
$stmtPending = $pdo->query("SELECT ts.*, u.name as employee_name
                            FROM timesheets ts
                            JOIN users u ON ts.employee_id = u.id
                            WHERE ts.status = 'Pending'
                            ORDER BY ts.date DESC");
$pendingTimesheets = $stmtPending->fetchAll();

// Fetch processed timesheets
$stmtProcessed = $pdo->query("SELECT ts.*, u.name as employee_name
                              FROM timesheets ts
                              JOIN users u ON ts.employee_id = u.id
                              WHERE ts.status != 'Pending'
                              ORDER BY ts.date DESC LIMIT 50");
$processedTimesheets = $stmtProcessed->fetchAll();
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

<div class="card">
    <div class="card-header">
        <h3>Pending Approvals</h3>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Date</th>
                    <th>Hours</th>
                    <th>Work Summary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingTimesheets)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No pending timesheets to approve.</td></tr>
                <?php else: ?>
                    <?php foreach ($pendingTimesheets as $ts): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($ts['employee_name']) ?></strong></td>
                            <td><?= $ts['date'] ?></td>
                            <td><span class="badge progress"><?= $ts['clock_in'] ?> - <?= $ts['clock_out'] ?> (<?= $ts['total_hours'] ?>h)</span></td>
                            <td style="max-width: 300px;"><?= htmlspecialchars($ts['work_summary']) ?></td>
                            <td>
                                <form action="timesheets.php" method="POST" style="display: flex; gap: 8px;">
                                    <input type="hidden" name="ts_id" value="<?= $ts['id'] ?>">
                                    <input type="text" name="remarks" placeholder="Remarks..." class="form-control" style="width: 120px; padding: 4px 8px; font-size: 0.8rem;">
                                    <button type="submit" name="action" value="Approved" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></button>
                                    <button type="submit" name="action" value="Rejected" class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Recent Processed Timesheets</h3>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Date</th>
                    <th>Total Hours</th>
                    <th>Status</th>
                    <th>Admin Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($processedTimesheets as $ts): ?>
                    <tr>
                        <td><?= htmlspecialchars($ts['employee_name']) ?></td>
                        <td><?= $ts['date'] ?></td>
                        <td><?= $ts['total_hours'] ?>h</td>
                        <td><span class="badge <?= strtolower($ts['status']) ?>"><?= $ts['status'] ?></span></td>
                        <td><i style="color: var(--text-muted);"><?= htmlspecialchars($ts['admin_remarks'] ?? 'No remarks') ?></i></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
