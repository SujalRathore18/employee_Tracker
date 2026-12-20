<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pageTitle = 'Performance & Timesheet Reports';
$currentPage = 'reports';

// Filter inputs
$month = $_GET['month'] ?? date('Y-m');
$empFilter = intval($_GET['emp'] ?? 0);

$query = "SELECT ts.*, u.name as employee_name, e.department, e.designation
          FROM timesheets ts
          JOIN users u ON ts.employee_id = u.id
          JOIN employees e ON u.id = e.user_id
          WHERE DATE_FORMAT(ts.date, '%Y-%m') = :month";

if ($empFilter > 0) {
    $query .= " AND ts.employee_id = :emp";
}

$query .= " ORDER BY ts.date DESC";

$stmt = $pdo->prepare($query);
$params = [':month' => $month];
if ($empFilter > 0) {
    $params[':emp'] = $empFilter;
}
$stmt->execute($params);
$reportData = $stmt->fetchAll();

// Calculate total hours
$totalReportHours = 0;
foreach ($reportData as $row) {
    if ($row['status'] === 'Approved') {
        $totalReportHours += $row['total_hours'];
    }
}

// Fetch employee list for filter
$allEmployees = $pdo->query("SELECT u.id, u.name FROM users u WHERE u.role = 'employee' ORDER BY u.name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — Task Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.main.css">
    <style>
        @media print {
            .sidebar, .header, .filter-bar, .btn-print { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            .card { box-shadow: none !important; border: 1px solid #000 !important; }
        }
    </style>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>

<div class="card filter-bar">
    <div class="card-body">
        <form action="reports.php" method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 180px;">
                <label class="form-label">Select Month</label>
                <input type="month" name="month" class="form-control" value="<?= htmlspecialchars($month) ?>">
            </div>
            <div style="flex: 1; min-width: 180px;">
                <label class="form-label">Employee</label>
                <select name="emp" class="form-control">
                    <option value="0">All Employees</option>
                    <?php foreach ($allEmployees as $emp): ?>
                        <option value="<?= $emp['id'] ?>" <?= $empFilter === $emp['id'] ? 'selected' : '' ?>><?= htmlspecialchars($emp['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Generate Report</button>
                <button type="button" class="btn btn-secondary btn-print" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Report Results for <?= date('F Y', strtotime($month . '-01')) ?></h3>
        <span class="badge approved" style="font-size: 0.9rem; padding: 6px 14px;">Total Approved: <?= number_format($totalReportHours, 1) ?> Hours</span>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Work Duration</th>
                    <th>Total Hours</th>
                    <th>Status</th>
                    <th>Work Summary</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr><td colspan="7" style="text-align: center; color: var(--text-muted); padding: 30px;">No report records found for the selected criteria.</td></tr>
                <?php else: ?>
                    <?php foreach ($reportData as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['employee_name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= $row['date'] ?></td>
                            <td><?= $row['clock_in'] ?> – <?= $row['clock_out'] ?></td>
                            <td><strong><?= $row['total_hours'] ?>h</strong></td>
                            <td><span class="badge <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                            <td style="max-width: 280px;"><?= htmlspecialchars($row['work_summary']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
