<?php
session_start();

// Debug session data
error_log("user.php - Session data: " . print_r($_SESSION, true));

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Include database connection
include_once "config/koneksi.php";

// Ambil data user dari database
$username = $_SESSION['username'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='" . mysqli_real_escape_string($koneksi, $username) . "'");
$user = mysqli_fetch_assoc($query);

// Include header
include_once "template/header.php";

// Konten utama langsung
include_once "content_user.php";

// Include footer
include_once "template/footer.php";
?>
