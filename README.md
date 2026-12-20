# 📊 Employee Daily Task & Timesheet Tracker
### Top-Tier B.Tech CSE IWT Mini Project (Enterprise SaaS Architecture)

---

## 🚀 Overview
**Employee Daily Task & Timesheet Tracker** is a professional enterprise-grade SaaS web portal built for companies to streamline daily work task assignments, track working hours with precision, monitor productivity via interactive data visualizations, and manage timesheet approval workflows.

Designed with a modern **Navy Blue & Slate UI system** (inspired by modern developer platforms like Linear, Jira, and Vercel), this application ensures complete responsiveness, robust security (PHP PDO prepared statements, Bcrypt password hashing, session-based route security, and XSS sanitization), and seamless user experiences.

---

## 🛠️ Technology Stack
- **Frontend**: HTML5, CSS3 Modern Flexbox/Grid, Vanilla JavaScript (ES6+), Font Awesome 6
- **Charts / Visualizations**: Chart.js 4.x
- **Backend**: PHP 8.x / 7.4 (Vanilla PHP with clean MVC-like modular architecture)
- **Database**: MySQL / MariaDB (Relational schema with foreign keys and cascading integrity)
- **Environment**: Apache & MySQL via XAMPP

---

## 🔑 User Roles & Demo Credentials

| Role | Email Address | Password | Features / Permissions |
| :--- | :--- | :--- | :--- |
| **System Admin** | `admin@tracker.com` | `admin123` | Complete Dashboard Analytics, CRUD Employees, Task Assignment, Timesheet Approvals/Rejections, Monthly Reports & Printing. |
| **Employee (Alex)** | `employee@tracker.com` | `employee123` | Task Tracking, Live Task Status Updates, Daily Clock-in/Clock-out Timesheet Logging, History View. |
| **Employee (Sarah)**| `sarah@tracker.com` | `password123` | Personal Dashboard, Task Progression, Real-time Alerts. |

> *Note: On the login page, you can also click the quick **"Fill Admin"** or **"Fill Employee"** demo buttons to autofill test credentials in one click.*

---

## 📂 Project Directory Structure

```text
Employee Daily Task & Timesheet Tracker/
├── admin/
│   ├── dashboard.php         # Admin analytics, KPI counters & Chart.js distribution
│   ├── employees.php         # Full CRUD employee management modal system
│   ├── tasks.php             # Task assignment, priorities, status filters
│   ├── timesheets.php        # Approve or reject timesheets with remarks
│   └── reports.php           # Date & monthly employee performance reports
├── employee/
│   ├── dashboard.php         # Personal task overview, metrics & notifications
│   ├── tasks.php             # View and update active assigned tasks
│   ├── timesheet.php         # Daily clock-in / clock-out timesheet entry
│   └── history.php           # Complete logs of past submitted timesheets
├── assets/
│   ├── css/
│   │   └── style.main.css    # Unified enterprise design system
│   └── js/                   # UI scripts & interactive behaviors
├── config/
│   └── db.php                # PDO connection with automatic database creation
├── database/
│   └── schema.sql            # Complete database DDL & initial seed accounts
├── includes/
│   ├── auth.php              # Session checks, role-based security & helper functions
│   ├── admin_sidebar.php     # Admin navigation sidebar
│   ├── employee_sidebar.php  # Employee navigation sidebar
│   └── footer.php            # Shared scripts & icons
├── uploads/                  # Uploads directory
├── index.php                 # Route dispatcher
├── login.php                 # Beautiful authentication page with quick demo buttons
├── register.php              # Employee account registration
├── logout.php                # Session destroyer
└── README.md                 # Project documentation & manual
```

---

## ⚙️ Installation & Running via XAMPP

1. **Move Project to `htdocs`**:
   Copy the entire `Employee Daily Task & Timesheet Tracker` folder into your XAMPP installation directory:
   ```text
   C:\xampp\htdocs\employee-tracker\
   ```

2. **Start Services**:
   - Open **XAMPP Control Panel**.
   - Start both **Apache** and **MySQL**.

3. **Database Initialization**:
   - The application automatically initializes the `employee_tracker` database on first run.
   - Alternatively, open **phpMyAdmin** (`http://localhost/phpmyadmin/`), create a database named `employee_tracker`, and import `database/schema.sql`.

4. **Launch Application**:
   Open your browser and navigate to:
   ```text
   http://localhost/employee-tracker/
   ```

---

## 🔒 Security Best Practices Implemented
- **Password Protection**: Encrypted using PHP `password_hash()` with `PASSWORD_BCRYPT`.
- **SQL Injection Immunization**: 100% of SQL executions use parameterized PDO prepared statements.
- **Route Authorization**: Route barriers (`requireAdmin()`, `requireEmployee()`) preventing privilege escalation.
- **XSS Sanitization**: User inputs sanitized using `htmlspecialchars()`.

---

## 🎓 Academic Viva & Presentation Highlights
When presenting this project to external examiners:
1. **Explain the Architecture**: Highlight the separation of configuration (`config/`), authorization guards (`includes/auth.php`), and role-based directory routing (`admin/` vs `employee/`).
2. **Demonstrate Timesheet Lifecycle**: Show how an employee records hours in `timesheet.php`, how it transitions to `Pending`, how the Admin reviews and adds remarks in `admin/timesheets.php`, and how the employee receives real-time notification updates.
3. **Showcase Chart.js & Reports**: Explain the dynamic calculations done in `reports.php` including printable monthly work breakdowns.
