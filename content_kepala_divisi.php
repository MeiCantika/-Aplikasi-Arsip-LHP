<?php
    @$halaman = $_GET['halaman'];
    @$hal = $_GET['hal'];

    // Debug information
    error_log("Content_kepala_divisi.php - Halaman: " . $halaman . ", Hal: " . $hal);

    if($halaman == "profile")
    {
        if($hal == "edit") {
            include_once "modul/profile/edit.php";
        } else {
            include_once "modul/profile/view.php";
        }
    }
    elseif($halaman == "arsip_surat"){
        include_once "modul/arsip_surat/arsip_surat.php";
    }
    elseif($halaman == "laporan"){
        include_once "modul/laporan/laporan.php";
    }
    else{
        include_once "modul/home_kepala_divisi.php";
    }
?>