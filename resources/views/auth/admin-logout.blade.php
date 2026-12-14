<?php
session_start();
require_once 'db.php';
require_once 'admin_log_helper.php';

// Log logout if admin was logged in
if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_username'])) {
    logAdminAction($pdo, $_SESSION['admin_id'], $_SESSION['admin_username'], 'logout', 'admin-logout.php', 'Admin logged out');
}

// Unset all admin session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_first_name']);
unset($_SESSION['admin_last_name']);
unset($_SESSION['admin_role']);
unset($_SESSION['admin_logged_in']);

// Destroy the session
session_destroy();

// Redirect to admin login page
header("Location: admin.php?success=" . urlencode("You have been successfully logged out."));
exit();
?> 