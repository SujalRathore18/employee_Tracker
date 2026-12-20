<?php
require_once __DIR__ . '/includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = array();
session_destroy();

header('Location: login.php?success=' . urlencode('You have been logged out successfully.'));
exit;
?>
