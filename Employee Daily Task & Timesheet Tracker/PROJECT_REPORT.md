# COLLEGE IWT MINI PROJECT REPORT
## Title: Employee Daily Task & Timesheet Tracker
**Course:** Bachelor of Technology (B.Tech) - Computer Science & Engineering  
**Subject:** Internet and Web Technology (IWT) Mini Project  
**Author:** Sujal Rathore  

---

## 1. ABSTRACT
In modern workplace environments, monitoring employee productivity, distributing assignments equitably, and reconciling work hours for payroll are vital for operational efficiency. The **Employee Daily Task & Timesheet Tracker** is a comprehensive, full-stack web application developed using HTML5, CSS3, JavaScript, PHP, and MySQL. It introduces a role-based workflow separating System Administrators from Employees. Administrators can manage employee records, assign tasks with deadlines and priorities, monitor real-time completion status, and approve or reject submitted work timesheets with feedback. Employees can view their personalized boards, update progress on the fly, and submit daily work hour logs. Interactive analytics and monthly printable reports provide transparent visibility into workforce productivity.

---

## 2. INTRODUCTION
Digital transformation has made traditional manual timesheet recording and disconnected spreadsheet task tracking obsolete. Discrepancies in working hours, lack of real-time progress visibility, and delay in approval chains lead to significant productivity losses. This project presents a unified, secure web portal built on an enterprise SaaS design philosophy to streamline task lifecycle management and work-hour verification.

---

## 3. PROBLEM STATEMENT
Existing manual and semi-automated tracking systems suffer from:
1. Lack of centralized task delegation and real-time status monitoring.
2. Inaccurate manual logging of start/end times with no accountability.
3. Slow approval cycles and missing feedback mechanisms between managers and staff.
4. Absence of instant visual analytics to gauge departmental performance.

---

## 4. OBJECTIVES
- To design and implement a role-based web application with Admin and Employee portals.
- To create a secure authentication system utilizing Bcrypt password encryption and session management.
- To provide complete CRUD functionality for employee management and task delegation.
- To implement a timesheet approval workflow with custom administrator remarks.
- To integrate Chart.js visual analytics and printable monthly performance reports.

---

## 5. SYSTEM REQUIREMENTS

### Hardware Requirements
- **Processor:** Dual-Core 2.0 GHz or higher (Intel/AMD)
- **RAM:** Minimum 4 GB (8 GB recommended)
- **Hard Disk Space:** 500 MB free space

### Software Requirements
- **Operating System:** Windows 10/11, Linux, or macOS
- **Web Server:** Apache (via XAMPP / WAMP)
- **Database Server:** MySQL / MariaDB (via XAMPP)
- **Server-Side Language:** PHP 7.4 or PHP 8.x
- **Web Browser:** Google Chrome, Mozilla Firefox, Microsoft Edge, or Safari

---

## 6. SYSTEM ARCHITECTURE

```text
+--------------------------------------------------------------------------+
|                              CLIENT BROWSER                              |
|   (HTML5 / CSS3 / JavaScript / Font Awesome / Chart.js Data Visuals)     |
+--------------------------------------------------------------------------+
                                     |
                                HTTP / HTTPS
                                     |
                                     v
+--------------------------------------------------------------------------+
|                              APACHE SERVER                               |
|--------------------------------------------------------------------------|
|     Session Authentication & Role Guard (includes/auth.php)              |
|        ├── Admin Modules (admin/dashboard.php, tasks.php, etc.)         |
|        └── Employee Modules (employee/dashboard.php, etc.)              |
+--------------------------------------------------------------------------+
                                     |
                               PDO Prepared
                                Statements
                                     |
                                     v
+--------------------------------------------------------------------------+
|                              MYSQL DATABASE                              |
|--------------------------------------------------------------------------|
|  Tables: users, employees, tasks, timesheets, attendance, notifications  |
+--------------------------------------------------------------------------+
```

---

## 7. DATABASE DESIGN & ER DIAGRAM

### Entities & Relationships
1. **users**: Primary entity for authentication (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`).
2. **employees**: Extended profile (`id`, `user_id` [FK -> users.id], `department`, `designation`, `phone`, `joining_date`, `salary`).
3. **tasks**: Assignment entity (`id`, `title`, `description`, `assigned_to` [FK -> users.id], `assigned_by` [FK -> users.id], `priority`, `status`, `due_date`, `created_at`).
4. **timesheets**: Work log entity (`id`, `employee_id` [FK -> users.id], `date`, `clock_in`, `clock_out`, `total_hours`, `work_summary`, `status`, `admin_remarks`, `created_at`).
5. **notifications**: Alert entity (`id`, `user_id` [FK -> users.id], `title`, `message`, `type`, `is_read`, `created_at`).

---

## 8. MODULE DESCRIPTIONS

### 8.1 Authentication & Security Module
- **Password Encryption:** Enforces Bcrypt encryption via PHP `password_hash()` and `password_verify()`.
- **Session Control:** Evaluates session variables on each protected page (`requireAdmin()`, `requireEmployee()`).
- **SQL Injection Prevention:** Uses PDO prepared statements across 100% of queries.

### 8.2 Admin Management Module
- **Dashboard:** Features KPI counters (Total Employees, Tasks, Completed, Pending, Approved Hours) and an interactive Chart.js doughnut chart.
- **Employee CRUD:** Add, update details/salary, or delete employees via dynamic modals.
- **Task Assignment:** Assign new tasks with title, description, priority levels (Low, Medium, High, Urgent), and due dates.
- **Timesheet Approvals:** Review daily submissions, calculate hour totals, and provide approval or rejection with custom remarks.
- **Reporting System:** Filter monthly hours by department and individual employee, with print-ready CSS formatting.

### 8.3 Employee Self-Service Module
- **Personal Dashboard:** View active assignments, pending deadlines, and real-time alerts.
- **Task Progression:** Update task statuses (`Pending` -> `In Progress` -> `Completed`) directly from the table.
- **Timesheet Submission:** Submit daily clock-in and clock-out timestamps with detailed work summaries.
- **Timesheet History:** Transparent historical archive tracking approval states and administrator feedback.

---

## 9. TESTING & VALIDATION

| Test Case ID | Test Scenario | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Admin login with valid credentials | Redirects to `admin/dashboard.php` | Success | **PASS** |
| **TC-02** | Employee login with valid credentials | Redirects to `employee/dashboard.php` | Success | **PASS** |
| **TC-03** | Unauthorized user attempting admin route | Redirected to `login.php` with error | Blocked & Redirected | **PASS** |
| **TC-04** | Employee creating new timesheet entry | Hours calculated; entry stored as Pending | Created successfully | **PASS** |
| **TC-05** | Admin approving timesheet | Status becomes Approved; notification dispatched | Approved successfully | **PASS** |
| **TC-06** | Task status update by employee | Status saved instantly in database | Updated successfully | **PASS** |

---

## 10. CONCLUSION & FUTURE SCOPE
The **Employee Daily Task & Timesheet Tracker** successfully achieves all college project requirements. It bridges the gap between workforce management and accurate timekeeping with an intuitive, clean interface and secure server-side logic.

### Future Scope
1. **Automated Biometric Integration:** Direct integration with biometric fingerprint and RFID attendance hardware.
2. **Leave Management:** Adding employee leave requests, vacation quotas, and holiday calendars.
3. **Automated Payroll Generation:** Generating salary payslips dynamically based on approved monthly timesheet hours.
