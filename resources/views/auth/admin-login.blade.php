<?php
session_start();
require_once 'db.php';
require_once 'admin_log_helper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validation
    if (empty($username) || empty($password)) {
        header("Location: admin.php?error=" . urlencode("Username and password are required"));
        exit();
    }

    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id, username, password, first_name, last_name, role, is_active FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin) {
        // Check if admin is active
        if (!$admin['is_active']) {
            header("Location: admin.php?error=" . urlencode("Account is deactivated. Please contact super admin."));
            exit();
        }
        
        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Password is correct, create session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_first_name'] = $admin['first_name'];
            $_SESSION['admin_last_name'] = $admin['last_name'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_logged_in'] = true;

            // Update last login
            $update_stmt = $pdo->prepare("UPDATE admins SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
            $update_stmt->execute([$admin['id']]);

            // Log successful login
            logAdminAction($pdo, $admin['id'], $admin['username'], 'login', 'admin-login.php', 'Successful login');

            // Redirect to admin dashboard
            header("Location: dashboard-admin.php");
            exit();
        } else {
            // Wrong password
            header("Location: admin.php?error=" . urlencode("Invalid username or password"));
            exit();
        }
    } else {
        // Admin not found
        header("Location: admin.php?error=" . urlencode("Invalid username or password"));
        exit();
    }
} else {
    // If not POST request, redirect to admin page
    header("Location: admin.php");
    exit();
}
?> 