<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $last_name = trim($_POST['last_name']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $birthdate = $_POST['birthdate'];
    $email = trim($_POST['email']);
    $gender = $_POST['gender'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    $errors = [];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // Check password length
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM patients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $errors[] = "Email already exists";
    }
    $stmt->close();

    // Validate required fields
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($birthdate)) $errors[] = "Birthdate is required";
    if (empty($gender)) $errors[] = "Gender is required";

    // If there are errors, redirect back with error message
    if (!empty($errors)) {
        $error_message = implode(", ", $errors);
        header("Location: index.php?error=" . urlencode($error_message));
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $stmt = $conn->prepare("INSERT INTO patients (last_name, first_name, middle_name, birthdate, email, gender, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $last_name, $first_name, $middle_name, $birthdate, $email, $gender, $hashed_password);

    if ($stmt->execute()) {
        // Registration successful
        header("Location: index.php?success=" . urlencode("Registration successful! Please login."));
        exit();
    } else {
        // Database error
        header("Location: index.php?error=" . urlencode("Registration failed. Please try again."));
        exit();
    }

    $stmt->close();
} else {
    // If not POST request, redirect to index
    header("Location: index.php");
    exit();
}

$conn->close();
?> 