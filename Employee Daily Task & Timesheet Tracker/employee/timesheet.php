<?php
require_once __DIR__ . '/../includes/auth.php';
requireEmployee();

$pageTitle = 'Daily Timesheet Entry';
$currentPage = 'timesheet';

$userId = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $clock_in = $_POST['clock_in'];
    $clock_out = $_POST['clock_out'];
    $work_summary = trim($_POST['work_summary']);

    // Validate
    if (empty($date) || empty($clock_in) || empty($clock_out) || empty($work_summary)) {
        $error = "All fields are required.";
    } else {
        // Calculate hours
        $time1 = new DateTime($clock_in);
        $time2 = new DateTime($clock_out);
        if ($time2 < $time1) {
            $error = "Clock out time cannot be earlier than clock in time.";
        } else {
            $interval = $time1->diff($time2);
            $total_hours = $interval->h + ($interval->i / 60);
            $total_hours = round($total_hours, 2);

            try {
                // Check if already exists for this date
                $check = $pdo->prepare("SELECT COUNT(*) FROM timesheets WHERE employee_id = ? AND date = ?");
                $check->execute([$userId, $date]);
                if ($check->fetchColumn() > 0) {
                    $error = "Timesheet already submitted for this date. Please check history.";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO timesheets (employee_id, date, clock_in, clock_out, total_hours, work_summary, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
                    $stmt->execute([$userId, $date, $clock_in, $clock_out, $total_hours, $work_summary]);
                    $success = "Daily timesheet submitted for approval successfully.";
                }
            } catch (Exception $e) {
                $error = "Error submitting timesheet: " . $e->getMessage();
            }
        }
    }
}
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

<div style="max-width: 800px; margin: 0 auto;">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3>Record Work Hours</h3>
        </div>
        <div class="card-body">
            <form action="timesheet.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Clock In Time</label>
                        <input type="time" name="clock_in" class="form-control" value="09:00" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Clock Out Time</label>
                        <input type="time" name="clock_out" class="form-control" value="18:00" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">What did you work on today? (Summary)</label>
                    <textarea name="work_summary" class="form-control" rows="5" placeholder="List tasks completed, meetings attended, or progress made..." required></textarea>
                </div>
                <div style="margin-top: 10px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;"><i class="fa-solid fa-paper-plane"></i> Submit Timesheet for Approval</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
