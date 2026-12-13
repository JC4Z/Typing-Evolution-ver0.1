<?php
include "config.php"; 

// Fetching form data
$email = $_POST["email"];
$password = $_POST["pass"];
$v_password = $_POST["v_pass"];

session_start(); 

// Check if passwords match
if ($password !== $v_password) {
    $_SESSION['login_error'] = 'Passwords do not match!';
    $_SESSION['old_email'] = $email;
    header("Location: ../User/login.php");
    exit();
}


// Check if a user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
    echo "<script> 
            alert('You are already logged in on another session. Please log out first!');
            window.location.href = '../User/login.php';  // Redirect to login page
          </script>";
    exit(); 
}


// Prepare SQL query to check user credentials
$stmt = $db_con->prepare("SELECT username FROM type_evo_users WHERE email = ? AND pass = ?");
$stmt->bind_param("ss", $email, $password);


$stmt->execute();
$stmt->store_result();


if ($stmt->num_rows > 0) {
    // Bind the result to fetch the username
    $stmt->bind_result($username);
    $stmt->fetch();

    // Store user data in session
    $_SESSION['username'] = $username; 
    $_SESSION['email'] = $email; 
    $_SESSION['logged_in'] = true; 
    $_SESSION['theme'] = 'sample_theme.css'; // This sets the initial theme

    header("Location: ../User/main_page.php");
    exit();
} else {

    $_SESSION['login_error'] = 'Incorrect Credentials!';
    $_SESSION['old_email'] = $email;
    header("Location: ../User/login.php");
    exit();
}
?>
