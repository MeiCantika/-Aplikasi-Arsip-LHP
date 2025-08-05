<?php
session_start();

// Debug session data
error_log("Admin.php - Session data: " . print_r($_SESSION, true));

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Include database connection
include_once "config/koneksi.php";

// Include header
include_once "template/header.php";

// Include content
include_once "content_admin.php";

// Include footer
include_once "template/footer.php";
?>



