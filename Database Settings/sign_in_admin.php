<?php
include "config.php"; 

// Fetching form data
$email = $_POST["email"];
$password = $_POST["pass"];
$v_password = $_POST["v_pass"];

session_start(); 

// Check if passwords match
if ($password !== $v_password) {
    $_SESSION['admin_login_error'] = 'Passwords do not match!';
    $_SESSION['admin_old_email'] = $email;
    header("Location: ../Admin/admin_login.php");
    exit();
}


// Check if a user is already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == true) {
    echo "<script> 
            alert('You are already logged in on another session. Please log out first!');
            window.location.href = '../Admin/admin_login.php';  // Redirect to login page
          </script>";
    exit(); 
}


// Prepare SQL query to check user credentials
$stmt = $db_con->prepare("SELECT username FROM type_evo_admins WHERE email = ? AND pass = ?");
$stmt->bind_param("ss", $email, $password);


$stmt->execute();
$stmt->store_result();


if ($stmt->num_rows > 0) {
    // Bind the result to fetch the username
    $stmt->bind_result($username);
    $stmt->fetch();

    // Store user data in session
    $_SESSION['username'] = $username; 
    $_SESSION['admin_email'] = $email; 
    $_SESSION['admin_logged_in'] = true; 

    header("Location: ../Admin/admin_dashboard.php");
    exit();
} else {

    $_SESSION['admin_login_error'] = 'Incorrect Credentials!';
    $_SESSION['admin_old_email'] = $email;
    header("Location: ../Admin/admin_login.php");
    exit();
}
?>
