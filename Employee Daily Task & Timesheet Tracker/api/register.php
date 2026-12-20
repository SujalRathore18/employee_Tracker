<?php
require_once __DIR__ . '/includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? 'Engineering');
    $designation = trim($_POST['designation'] ?? 'Software Developer');
    $phone = trim($_POST['phone'] ?? '+1 (555) 000-0000');

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Email address is already registered.';
        } else {
            try {
                $pdo->beginTransaction();

                $hashedPass = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'employee', 'active')");
                $stmt->execute([$name, $email, $hashedPass]);
                $userId = $pdo->lastInsertId();

                $stmt = $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, CURDATE(), 60000.00)");
                $stmt->execute([$userId, $department, $designation, $phone]);

                $pdo->commit();
                header('Location: login.php?success=' . urlencode('Registration successful! Please login.'));
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Registration failed: ' . $e->getMessage();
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
    <title>Employee Registration — Task & Timesheet Tracker</title>
    <link rel="stylesheet" href="assets/css/style.main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .register-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 500px;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .register-header {
            background: #090D16;
            color: #FFFFFF;
            padding: 24px 32px;
            text-align: center;
        }
        .register-header h2 { font-size: 1.35rem; font-weight: 700; }
        .register-header p { color: #94A3B8; font-size: 0.85rem; margin-top: 4px; }
        .register-body { padding: 32px; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="register-header">
        <h2>Employee Registration</h2>
        <p>Create your secure profile in the tracker</p>
    </div>
    <div class="register-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select name="department" class="form-control">
                        <option value="Engineering">Engineering</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="Quality Assurance">Quality Assurance</option>
                        <option value="Marketing">Marketing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" placeholder="Software Engineer" value="Software Engineer">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000" value="+1 (555) 123-4567">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">Register Account</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 0.85rem; color: var(--text-muted);">
            Already have an account? <a href="login.php" style="color: var(--accent); text-decoration: none; font-weight: 600;">Sign In</a>
        </div>
    </div>
</div>

</body>
</html>
