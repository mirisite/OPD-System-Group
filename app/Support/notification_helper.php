<?php
require_once 'db.php';

/**
 * Create a notification for a patient
 * 
 * @param int $patient_id The patient's ID
 * @param int|null $appointment_id The appointment ID (optional)
 * @param string $title The notification title
 * @param string $message The notification message
 * @param string $type The notification type
 * @return bool True if notification was created successfully, false otherwise
 */
function createNotification($patient_id, $appointment_id = null, $title, $message, $type = 'general') {
    global $conn;
    
    // Check for duplicate notification within the last 5 minutes to prevent duplicates
    if ($appointment_id) {
        $duplicate_check_query = "
            SELECT id FROM notifications 
            WHERE patient_id = ? 
            AND appointment_id = ?
            AND title = ? 
            AND type = ?
            AND created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
            LIMIT 1
        ";
        $stmt_check = $conn->prepare($duplicate_check_query);
        $stmt_check->bind_param("iiss", $patient_id, $appointment_id, $title, $type);
    } else {
        $duplicate_check_query = "
            SELECT id FROM notifications 
            WHERE patient_id = ? 
            AND appointment_id IS NULL
            AND title = ? 
            AND type = ?
            AND created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
            LIMIT 1
        ";
        $stmt_check = $conn->prepare($duplicate_check_query);
        $stmt_check->bind_param("iss", $patient_id, $title, $type);
    }
    
    $stmt_check->execute();
    $duplicate = $stmt_check->get_result()->fetch_assoc();
    
    // If duplicate found, return false to prevent creating duplicate
    if ($duplicate) {
        return false;
    }
    
    $query = "INSERT INTO notifications (patient_id, appointment_id, title, message, type) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iisss", $patient_id, $appointment_id, $title, $message, $type);
    
    return $stmt->execute();
}

/**
 * Create notification for appointment status change
 * 
 * @param int $appointment_id The appointment ID
 * @param string $old_status The previous status
 * @param string $new_status The new status
 * @return bool True if notification was created successfully, false otherwise
 */
function createAppointmentStatusNotification($appointment_id, $old_status, $new_status) {
    global $conn;
    
    // Get appointment details
    $query = "
        SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name,
               d.first_name as doctor_first_name, d.last_name as doctor_last_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.id = ?
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $appointment = $stmt->get_result()->fetch_assoc();
    
    if (!$appointment) {
        return false;
    }
    
    $patient_id = $appointment['patient_id'];
    $doctor_name = "Dr. " . $appointment['doctor_first_name'] . " " . $appointment['doctor_last_name'];
    $appointment_date = date('M j, Y', strtotime($appointment['appointment_date']));
    $appointment_time = date('g:i A', strtotime($appointment['appointment_time']));
    
    // Create appropriate message based on status change
    $title = "";
    $message = "";
    $type = "appointment_status";
    
    switch ($new_status) {
        case 'confirmed':
            $title = "Appointment Confirmed";
            $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} has been confirmed. Please arrive 10 minutes before your scheduled time.";
            break;
            
        case 'completed':
            $title = "Appointment Completed";
            $message = "Your appointment with {$doctor_name} on {$appointment_date} has been marked as completed. Thank you for choosing our healthcare services.";
            break;
            
        case 'cancelled':
            $title = "Appointment Cancelled";
            $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} has been cancelled. Please contact us to reschedule if needed.";
            $type = "appointment_cancelled";
            break;
            
        case 'rescheduled':
            $title = "Appointment Rescheduled";
            $message = "Your appointment with {$doctor_name} has been rescheduled to {$appointment_date} at {$appointment_time}. Please update your calendar accordingly.";
            $type = "appointment_rescheduled";
            break;
            
        case 'no_show':
            $title = "Appointment - No Show";
            $message = "You missed your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time}. Please contact us to reschedule.";
            break;
            
        default:
            $title = "Appointment Status Updated";
            $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} status has been updated to: " . ucfirst($new_status);
            break;
    }
    
    return createNotification($patient_id, $appointment_id, $title, $message, $type);
}

/**
 * Create notification for new appointment
 * 
 * @param int $appointment_id The appointment ID
 * @return bool True if notification was created successfully, false otherwise
 */
function createNewAppointmentNotification($appointment_id) {
    global $conn;
    
    // Get appointment details
    $query = "
        SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name,
               d.first_name as doctor_first_name, d.last_name as doctor_last_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.id = ?
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $appointment = $stmt->get_result()->fetch_assoc();
    
    if (!$appointment) {
        return false;
    }
    
    $patient_id = $appointment['patient_id'];
    $doctor_name = "Dr. " . $appointment['doctor_first_name'] . " " . $appointment['doctor_last_name'];
    $appointment_date = date('M j, Y', strtotime($appointment['appointment_date']));
    $appointment_time = date('g:i A', strtotime($appointment['appointment_time']));
    $appointment_type = ucfirst(str_replace('_', ' ', $appointment['appointment_type']));
    
    $title = "New Appointment Scheduled";
    $message = "Your {$appointment_type} appointment with {$doctor_name} has been scheduled for {$appointment_date} at {$appointment_time}. We'll notify you once it's confirmed.";
    
    return createNotification($patient_id, $appointment_id, $title, $message, 'appointment_created');
}

/**
 * Create appointment reminder notification
 * 
 * @param int $appointment_id The appointment ID
 * @return bool True if notification was created successfully, false otherwise
 */
function createAppointmentReminderNotification($appointment_id) {
    global $conn;
    
    // Get appointment details
    $query = "
        SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name,
               d.first_name as doctor_first_name, d.last_name as doctor_last_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.id = ?
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $appointment = $stmt->get_result()->fetch_assoc();
    
    if (!$appointment) {
        return false;
    }
    
    $patient_id = $appointment['patient_id'];
    $doctor_name = "Dr. " . $appointment['doctor_first_name'] . " " . $appointment['doctor_last_name'];
    $appointment_date = date('M j, Y', strtotime($appointment['appointment_date']));
    $appointment_time = date('g:i A', strtotime($appointment['appointment_time']));
    
    $title = "Appointment Reminder";
    $message = "Reminder: You have an appointment with {$doctor_name} tomorrow ({$appointment_date}) at {$appointment_time}. Please arrive 10 minutes early.";
    
    return createNotification($patient_id, $appointment_id, $title, $message, 'reminder');
}

/**
 * Get unread notification count for a patient
 * 
 * @param int $patient_id The patient's ID
 * @return int The number of unread notifications
 */
function getUnreadNotificationCount($patient_id) {
    global $conn;
    
    $query = "SELECT COUNT(*) as count FROM notifications WHERE patient_id = ? AND is_read = 0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['count'];
}

/**
 * Mark notification as read
 * 
 * @param int $notification_id The notification ID
 * @param int $patient_id The patient's ID (for security)
 * @return bool True if notification was marked as read, false otherwise
 */
function markNotificationAsRead($notification_id, $patient_id) {
    global $conn;
    
    $query = "UPDATE notifications SET is_read = 1 WHERE id = ? AND patient_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $notification_id, $patient_id);
    
    return $stmt->execute() && $stmt->affected_rows > 0;
}

/**
 * Mark all notifications as read for a patient
 * 
 * @param int $patient_id The patient's ID
 * @return bool True if notifications were marked as read, false otherwise
 */
function markAllNotificationsAsRead($patient_id) {
    global $conn;
    
    $query = "UPDATE notifications SET is_read = 1 WHERE patient_id = ? AND is_read = 0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $patient_id);
    
    return $stmt->execute();
}
?>
