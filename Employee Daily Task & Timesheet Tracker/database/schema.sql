<?php
/**
 * Complete Database Schema Generator & Seeder
 */
require_once __DIR__ . '/../config/db.php';

try {
    // 1. Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'employee') NOT NULL DEFAULT 'employee',
        status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // 2. Employees Table (Extended profile)
    $pdo->exec("CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        department VARCHAR(100) NOT NULL,
        designation VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        joining_date DATE NOT NULL,
        salary DECIMAL(10,2) DEFAULT 0.00,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    // 3. Tasks Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        assigned_to INT NOT NULL,
        assigned_by INT NOT NULL,
        priority ENUM('Low', 'Medium', 'High', 'Urgent') DEFAULT 'Medium',
        status ENUM('Pending', 'In Progress', 'Completed') DEFAULT 'Pending',
        due_date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    // 4. Timesheets Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS timesheets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id INT NOT NULL,
        date DATE NOT NULL,
        clock_in TIME NOT NULL,
        clock_out TIME NOT NULL,
        total_hours DECIMAL(4,2) NOT NULL,
        work_summary TEXT NOT NULL,
        status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
        admin_remarks TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employee_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    // 5. Attendance Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id INT NOT NULL,
        date DATE NOT NULL,
        status ENUM('Present', 'Absent', 'Half-Day', 'Leave') DEFAULT 'Present',
        check_in TIME DEFAULT NULL,
        check_out TIME DEFAULT NULL,
        FOREIGN KEY (employee_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    // 6. Notifications Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(150) NOT NULL,
        message TEXT NOT NULL,
        type VARCHAR(50) DEFAULT 'info',
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    // Seed Default Admin if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['admin@tracker.com']);
    if ($stmt->fetchColumn() == 0) {
        $adminPass = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'admin', 'active')")
            ->execute(['System Administrator', 'admin@tracker.com', $adminPass]);
        $adminId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$adminId, 'Management', 'Chief Technology Officer', '+1 (555) 019-2834', '2024-01-15', 95000.00]);
    }

    // Seed Sample Employee if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['employee@tracker.com']);
    if ($stmt->fetchColumn() == 0) {
        $empPass = password_hash('employee123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'employee', 'active')")
            ->execute(['Alex Morgan', 'employee@tracker.com', $empPass]);
        $empId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$empId, 'Engineering', 'Full Stack Developer', '+1 (555) 432-8765', '2024-03-01', 68000.00]);

        // Sample Task
        $pdo->prepare("INSERT INTO tasks (title, description, assigned_to, assigned_by, priority, status, due_date) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute(['Develop REST API endpoints for user authentication', 'Implement JWT and session token validation for mobile and web clients.', $empId, 1, 'High', 'In Progress', date('Y-m-d', strtotime('+3 days'))]);

        // Sample Timesheet
        $pdo->prepare("INSERT INTO timesheets (employee_id, date, clock_in, clock_out, total_hours, work_summary, status) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute([$empId, date('Y-m-d', strtotime('-1 day')), '09:00:00', '17:30:00', 8.50, 'Completed API routing module and tested database connection strings.', 'Approved']);
    }

    // Seed Second Employee
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['sarah@tracker.com']);
    if ($stmt->fetchColumn() == 0) {
        $empPass2 = password_hash('password123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'employee', 'active')")
            ->execute(['Sarah Jenkins', 'sarah@tracker.com', $empPass2]);
        $empId2 = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$empId2, 'UI/UX Design', 'Senior Product Designer', '+1 (555) 789-0123', '2024-02-10', 72000.00]);

        $pdo->prepare("INSERT INTO tasks (title, description, assigned_to, assigned_by, priority, status, due_date) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute(['Design SaaS Dashboard Wireframes in Figma', 'Create high fidelity dark and light theme mockups for the analytics module.', $empId2, 1, 'Urgent', 'Pending', date('Y-m-d', strtotime('+5 days'))]);
    }

    echo "Database schema and seed data created successfully.";

} catch (PDOException $e) {
    echo "Database setup error: " . $e->getMessage();
}
?>
