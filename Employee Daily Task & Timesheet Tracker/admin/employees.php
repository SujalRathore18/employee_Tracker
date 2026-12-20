<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pageTitle = 'Employee Management';
$currentPage = 'employees';

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $empId = intval($_GET['delete']);
    try {
        // Delete user (cascade deletes employee record)
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'employee'");
        $stmt->execute([$empId]);
        $success = 'Employee deleted successfully.';
    } catch (Exception $e) {
        $error = 'Error deleting employee: ' . $e->getMessage();
    }
}

// Handle Add/Edit Employee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $salary = floatval($_POST['salary'] ?? 0);
    $editId = intval($_POST['edit_id'] ?? 0);

    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } else {
        if ($editId > 0) {
            // Update
            try {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                $stmt->execute([$name, $email, $editId]);

                $stmtEmp = $pdo->prepare("UPDATE employees SET department = ?, designation = ?, phone = ?, salary = ? WHERE user_id = ?");
                $stmtEmp->execute([$department, $designation, $phone, $salary, $editId]);

                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $editId]);
                }
                $success = 'Employee updated successfully.';
            } catch (Exception $e) {
                $error = 'Error updating employee: ' . $e->getMessage();
            }
        } else {
            // Insert
            if (empty($password)) {
                $error = 'Password is required for new employees.';
            } else {
                try {
                    $pdo->beginTransaction();
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'employee', 'active')");
                    $stmt->execute([$name, $email, $hashed]);
                    $userId = $pdo->lastInsertId();

                    $stmtEmp = $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, CURDATE(), ?)");
                    $stmtEmp->execute([$userId, $department, $designation, $phone, $salary]);

                    $pdo->commit();
                    $success = 'Employee added successfully.';
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = 'Error adding employee: ' . $e->getMessage();
                }
            }
        }
    }
}

// Fetch all employees
$stmt = $pdo->query("SELECT u.id, u.name, u.email, u.status, e.department, e.designation, e.phone, e.joining_date, e.salary
                     FROM users u JOIN employees e ON u.id = e.user_id WHERE u.role = 'employee' ORDER BY u.id DESC");
$employees = $stmt->fetchAll();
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
        <h3>Employee Directory</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal()"><i class="fa-solid fa-user-plus"></i> Add New Employee</button>
    </div>
    <div class="card-body table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Phone</th>
                    <th>Joining Date</th>
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                    <tr><td colspan="8" style="text-align: center; color: var(--text-muted);">No employees registered yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($emp['name']) ?></strong></td>
                            <td><?= htmlspecialchars($emp['email']) ?></td>
                            <td><span class="badge progress"><?= htmlspecialchars($emp['department']) ?></span></td>
                            <td><?= htmlspecialchars($emp['designation']) ?></td>
                            <td><?= htmlspecialchars($emp['phone']) ?></td>
                            <td><?= htmlspecialchars($emp['joining_date']) ?></td>
                            <td>$<?= number_format($emp['salary'], 2) ?></td>
                            <td>
                                <button class="btn btn-secondary btn-sm" onclick='editEmployee(<?= json_encode($emp) ?>)'><i class="fa-solid fa-pen"></i></button>
                                <a href="employees.php?delete=<?= $emp['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this employee?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Employee Modal Form -->
<div id="empModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; width: 100%; max-width: 550px; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow-lg);">
        <div style="background: var(--primary); color: #FFFFFF; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center;">
            <h3 id="modalTitle" style="font-size: 1.1rem;">Add New Employee</h3>
            <button onclick="closeModal()" style="background: none; border: none; color: #FFFFFF; font-size: 1.2rem; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="employees.php" method="POST" style="padding: 24px; max-height: 80vh; overflow-y: auto;">
            <input type="hidden" name="edit_id" id="edit_id" value="">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" id="emp_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="emp_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password <span id="passHint" style="font-size: 0.75rem; color: var(--text-muted);">(Leave blank to keep current when editing)</span></label>
                <input type="password" name="password" id="emp_password" class="form-control" placeholder="••••••••">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select name="department" id="emp_dept" class="form-control">
                        <option value="Engineering">Engineering</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="Quality Assurance">Quality Assurance</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Management">Management</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" id="emp_desig" class="form-control" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" id="emp_phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Salary ($)</label>
                    <input type="number" step="0.01" name="salary" id="emp_salary" class="form-control" value="65000.00" required>
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Employee</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalTitle').innerText = 'Add New Employee';
    document.getElementById('edit_id').value = '';
    document.getElementById('emp_name').value = '';
    document.getElementById('emp_email').value = '';
    document.getElementById('emp_password').value = '';
    document.getElementById('emp_desig').value = 'Software Developer';
    document.getElementById('emp_phone').value = '+1 (555) ';
    document.getElementById('emp_salary').value = '65000.00';
    document.getElementById('empModal').style.display = 'flex';
}

function editEmployee(emp) {
    document.getElementById('modalTitle').innerText = 'Edit Employee';
    document.getElementById('edit_id').value = emp.id;
    document.getElementById('emp_name').value = emp.name;
    document.getElementById('emp_email').value = emp.email;
    document.getElementById('emp_password').value = '';
    document.getElementById('emp_dept').value = emp.department;
    document.getElementById('emp_desig').value = emp.designation;
    document.getElementById('emp_phone').value = emp.phone;
    document.getElementById('emp_salary').value = emp.salary;
    document.getElementById('empModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('empModal').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
