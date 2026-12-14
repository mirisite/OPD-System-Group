<?php
/**
 * Admin Log Helper Functions
 * Provides functions to log admin activities for audit purposes
 */

/**
 * Log admin activity
 * @param PDO $pdo Database connection
 * @param int $admin_id Admin ID
 * @param string $admin_username Admin username
 * @param string $action Action performed
 * @param string $page Page where action was performed
 * @param string|null $details Additional details about the action
 * @return bool Success status
 */
function logAdminActivity($pdo, $admin_id, $admin_username, $action, $page, $details = null) {
    try {
        $admin_stmt = $pdo->prepare("SELECT last_name FROM admins WHERE id = ?");
        $admin_stmt->execute([$admin_id]);
        $admin_info = $admin_stmt->fetch();
        $admin_last_name = $admin_info ? $admin_info['last_name'] : $admin_username;
        
        $stmt = $pdo->prepare("
            INSERT INTO admin_logs (admin_id, admin_username, action, page, details, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        return $stmt->execute([
            $admin_id,
            $admin_last_name,
            $action,
            $page,
            $details,
            $ip_address,
            $user_agent
        ]);
    } catch (PDOException $e) {
        error_log("Failed to log admin activity: " . $e->getMessage());
        return false;
    }
    
}

/**
 * Log date filter activity
 * @param PDO $pdo Database connection
 * @param int $admin_id Admin ID
 * @param string $admin_username Admin username
 * @param string $page Page name
 * @param string $start_date Start date filter
 * @param string $end_date End date filter
 */
function logDateFilter($pdo, $admin_id, $admin_username, $page, $start_date, $end_date) {
    $details = "Date filter applied: {$start_date} to {$end_date}";
    logAdminActivity($pdo, $admin_id, $admin_username, 'date_filter', $page, $details);
}

/**
 * Log doctor search activity
 * @param PDO $pdo Database connection
 * @param int $admin_id Admin ID
 * @param string $admin_username Admin username
 * @param string $page Page name
 * @param int $doctor_id Doctor ID searched
 * @param string $doctor_name Doctor name searched
 */
function logDoctorSearch($pdo, $admin_id, $admin_username, $page, $doctor_id, $doctor_name) {
    $details = "Doctor search: ID {$doctor_id} - {$doctor_name}";
    logAdminActivity($pdo, $admin_id, $admin_username, 'doctor_search', $page, $details);
}

/**
 * Log general admin action
 * @param PDO $pdo Database connection
 * @param int $admin_id Admin ID
 * @param string $admin_username Admin username
 * @param string $action Action performed
 * @param string $page Page name
 * @param string|null $details Additional details
 */
function logAdminAction($pdo, $admin_id, $admin_username, $action, $page, $details = null) {
    logAdminActivity($pdo, $admin_id, $admin_username, $action, $page, $details);
}
?>
