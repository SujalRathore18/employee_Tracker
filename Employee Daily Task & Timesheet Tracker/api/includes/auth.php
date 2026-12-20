<?php
/**
 * Authentication and Authorization Helper Functions
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isEmployee() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'employee';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php?error=' . urlencode('Please login to continue.'));
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ../employee/dashboard.php?error=' . urlencode('Access denied. Admin privileges required.'));
        exit;
    }
}

function requireEmployee() {
    requireLogin();
    if (!isEmployee()) {
        header('Location: ../admin/dashboard.php?error=' . urlencode('Access denied. Employee portal.'));
        exit;
    }
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function createNotification($pdo, $userId, $title, $message, $type = 'info') {
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $title, $message, $type]);
    } catch (Exception $e) {
        // Silently fail notification errors if table is being created
    }
}
?>
