<?php
/**
 * Database Configuration File & Auto-Migrator
 * Uses PDO with secure error handling and character set
 */
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'employee_tracker';
$port = getenv('DB_PORT') ?: '3306';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Auto-create tables if missing
    $tables = $pdo->query("SHOW TABLES LIKE 'users'")->fetchAll();
    if (count($tables) === 0) {
        // Users Table
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'employee') NOT NULL DEFAULT 'employee',
            status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;");

        // Employees Table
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

        // Tasks Table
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

        // Timesheets Table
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

        // Attendance Table
        $pdo->exec("CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            date DATE NOT NULL,
            status ENUM('Present', 'Absent', 'Half-Day', 'Leave') DEFAULT 'Present',
            check_in TIME DEFAULT NULL,
            check_out TIME DEFAULT NULL,
            FOREIGN KEY (employee_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // Notifications Table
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

        // Seed Admin Account
        $adminPass = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'admin', 'active')")
            ->execute(['System Administrator', 'admin@tracker.com', $adminPass]);
        $adminId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$adminId, 'Management', 'Chief Technology Officer', '+1 (555) 019-2834', '2024-01-15', 95000.00]);

        // Seed First Employee
        $empPass = password_hash('employee123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'employee', 'active')")
            ->execute(['Alex Morgan', 'employee@tracker.com', $empPass]);
        $empId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO employees (user_id, department, designation, phone, joining_date, salary) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$empId, 'Engineering', 'Full Stack Developer', '+1 (555) 432-8765', '2024-03-01', 68000.00]);

        // Seed Sample Task
        $pdo->prepare("INSERT INTO tasks (title, description, assigned_to, assigned_by, priority, status, due_date) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute(['Develop REST API endpoints for user authentication', 'Implement JWT and session token validation for mobile and web clients.', $empId, $adminId, 'High', 'In Progress', date('Y-m-d', strtotime('+3 days'))]);

        // Seed Sample Timesheet
        $pdo->prepare("INSERT INTO timesheets (employee_id, date, clock_in, clock_out, total_hours, work_summary, status) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute([$empId, date('Y-m-d', strtotime('-1 day')), '09:00:00', '17:30:00', 8.50, 'Completed API routing module and tested database connection strings.', 'Approved']);
    }

} catch (PDOException $e) {
    die("<div style='font-family:sans-serif; padding:20px; color:#721c24; background:#f8d7da; border:1px solid #f5c6cb; border-radius:4px;'>
        <h3>Database Connection Error</h3>
        <p>Could not connect to MySQL server. Please ensure XAMPP MySQL (MariaDB) is running.</p>
        <p><b>Error Details:</b> " . htmlspecialchars($e->getMessage()) . "</p>
    </div>");
}
?>
