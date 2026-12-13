<?php
include "config.php"; 
session_start(); 

// Fetching form data
$username = trim($_POST["uname"]);
$email = trim($_POST["email"]);
$v_email = trim($_POST["v_email"]);
$password = $_POST["pass"];
$v_password = $_POST["v_pass"];
$date = date("Y-m-d H:i:s");

// Validate password match
if ($password !== $v_password) {
    $_SESSION['reg_login_error'] = 'Passwords do not match!';
    $_SESSION['reg_reg_old_email'] = $email;
    header("Location: ../User/login.php");
    exit();
}

// Validate email match
if ($email !== $v_email) {
    $_SESSION['reg_login_error'] = 'Emails do not match!';
    $_SESSION['reg_old_email'] = $email;
    header("Location: ../User/login.php");
    exit();
}

// Check if username or email already exists
$checkStmt = $db_con->prepare("SELECT username FROM type_evo_users WHERE username = ? OR email = ?");
$checkStmt->bind_param("ss", $username, $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    $_SESSION['reg_login_error'] = 'User already exists!';
    $_SESSION['reg_old_email'] = $email;
    $checkStmt->close();
    header("Location: ../User/login.php");
    exit();
}
$checkStmt->close();

// Optional: Hash the password for security
// $password = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $db_con->prepare("INSERT INTO type_evo_users (username, email, pass, reg_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $password, $date);

if ($stmt->execute()) {
    echo "<script> 
        alert('Account created successfully. Please log in.');
        window.location.href = '../User/login.php';
    </script>";
    exit();
} else {
    $_SESSION['reg_login_error'] = 'Something went wrong. Please try again.';
    $_SESSION['reg_old_email'] = $email;
    header("Location: ../User/login.php");
    exit();
}
?>
