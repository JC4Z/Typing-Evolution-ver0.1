<?php
session_start();  // Start the session
session_unset();  // Clear all session variables
session_destroy();  // Destroy the session

// Prevent browser caching of the login page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

header("Location: ../Admin/admin_login.php");  // Redirect to login page after logout
exit();
?>