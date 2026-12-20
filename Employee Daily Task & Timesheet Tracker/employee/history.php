<?php
require_once __DIR__ . '/../includes/auth.php';
requireEmployee();

$pageTitle = 'My Timesheet History';
$currentPage = 'history';

$userId = $_SESSION['user_id'];

// Fetch all previous timesheets
$stmt = $pdo->prepare("SELECT * FROM timesheets WHERE employee_id = ? ORDER BY date DESC");
$stmt->execute([$userId]);
$timesheets = $stmt->fetchAll();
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

<div class="card">
    <div class="card-header">
        <h3>Previous Timesheets Log</h3>
        <a href="timesheet.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Submit New Timesheet</a>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Hours</th>
                    <th>Work Summary</th>
                    <th>Approval Status</th>
                    <th>Admin Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($timesheets)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No timesheet records submitted yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($timesheets as $ts): ?>
                        <tr>
                            <td><strong><?= $ts['date'] ?></strong></td>
                            <td><?= $ts['clock_in'] ?> – <?= $ts['clock_out'] ?> (<strong><?= $ts['total_hours'] ?>h</strong>)</td>
                            <td style="max-width: 320px;"><?= htmlspecialchars($ts['work_summary']) ?></td>
                            <td><span class="badge <?= strtolower($ts['status']) ?>"><?= $ts['status'] ?></span></td>
                            <td><i style="color: var(--text-muted);"><?= htmlspecialchars($ts['admin_remarks'] ?? 'None') ?></i></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
