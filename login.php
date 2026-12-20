<?php
require_once __DIR__ . '/includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'inactive') {
                $error = 'Your account has been deactivated. Please contact admin.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                createNotification($pdo, $user['id'], 'Successful Login', 'You logged into the system successfully.', 'success');

                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: employee/dashboard.php');
                }
                exit;
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Employee Daily Task & Timesheet Tracker</title>
    <link rel="stylesheet" href="assets/css/style.main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <i class="fa-solid fa-chart-line"></i>
        <h2>Task & Timesheet Tracker</h2>
        <p>Sign in to your secure professional portal</p>
    </div>
    <div class="login-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <div class="demo-credentials">
            <h4>Quick Demo Access:</h4>
            <p>Click below to instantly autofill test credentials:</p>
            <div class="demo-buttons">
                <button type="button" class="btn-demo" onclick="fillDemo('admin@tracker.com', 'admin123')">Fill Admin</button>
                <button type="button" class="btn-demo" onclick="fillDemo('employee@tracker.com', 'employee123')">Fill Employee</button>
            </div>
        </div>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="name@company.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Sign In</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 0.85rem; color: var(--text-muted);">
            Don't have an account? <a href="register.php" style="color: var(--accent); text-decoration: none; font-weight: 600;">Register as Employee</a>
        </div>
        <div style="text-align: center; margin-top: 10px; font-size: 0.8rem;">
            <a href="database/schema.sql" target="_blank" style="color: #64748B; text-decoration: underline;">View Database Schema (.sql)</a>
        </div>
    </div>
</div>

<script>
function fillDemo(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
}
</script>

</body>
</html>
