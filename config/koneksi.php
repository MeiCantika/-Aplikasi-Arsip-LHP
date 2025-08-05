<?php

// Buat koneksi database

// Persiapan identitas server
$server     = "localhost"; 
$user       = "root";
$pass       = "";
$database   = "dbearsip";

// Koneksi database
$koneksi = mysqli_connect($server, $user, $pass, $database) or die("Koneksi database gagal: " . mysqli_connect_error());
?>