<?php
session_start();

// Log the logout action
if (isset($_SESSION['username'])) {
    error_log("User logged out: " . $_SESSION['username']);
}

// Destroy all session data
session_destroy();

// Redirect to login page
header("Location: index.php");
exit;
?>