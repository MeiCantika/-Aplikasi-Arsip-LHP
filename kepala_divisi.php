<?php
session_start();

// Debug session data
error_log("kepala_divisi.php - Session data: " . print_r($_SESSION, true));

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include_once "config/koneksi.php";
include_once "template/header.php";
include_once "content_kepala_divisi.php"; 
include_once "template/footer.php";
?>



