<?php
    @$halaman = $_GET['halaman'];
    @$hal = $_GET['hal'];

    // Debug information
    error_log("Content_admin.php - Halaman: " . $halaman . ", Hal: " . $hal);

    if($halaman == "profile")
    {
        if($hal == "edit") {
            include_once "modul/profile/edit.php";
        } else {
            include_once "modul/profile/view.php";
        }
    }
    elseif($halaman == "manajemen_user"){
        if($hal == "tambah" || $hal == "edit") {
            include_once "modul/manajemen_user/form_tambah_user.php";
        } else {
            include_once "modul/manajemen_user/manajemen_user.php"; 
        }
    }
    elseif($halaman == "arsip_surat"){
        if($hal == "tambah" || $hal == "edit") {
            include_once "modul/arsip_surat/tambah_arsip.php";
        } else {
            include_once "modul/arsip_surat/arsip_surat.php"; 
        }
    }
    elseif($halaman == "manajemen_kategori"){
            include_once "modul/manajemen_kategori/manajemen_kategori.php";
        }
        elseif($halaman == "laporan"){
            if($hal == "tambah" || $hal == "edit") {
                include_once "modul/laporan/tambah_laporan.php";
            } else
            include_once "modul/laporan/laporan.php";
        }
    else{
        include_once "modul/home_admin.php";
    }
?>