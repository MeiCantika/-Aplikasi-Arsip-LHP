<?php
include '../../config/koneksi.php';

// Mulai session jika belum ada, untuk flash messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $nomor = $_POST['nomor_surat'];
    $tanggal = $_POST['tanggal'];
    $perihal = $_POST['perihal'];
    $tim = $_POST['tim'];
    $lokasi = $_POST['lokasi_laporan'];
    $id_kategori = $_POST['id_kategori'];
    $new_filename = '';

    $is_edit = isset($_GET['edit']) && $_GET['edit'] == '1' && isset($_GET['id']);
    $id_arsip = $is_edit ? mysqli_real_escape_string($koneksi, $_GET['id']) : null;

    // Validasi server-side untuk field yang wajib diisi
    if (empty($nomor) || empty($tanggal) || empty($perihal) || empty($tim) || empty($lokasi) || empty($id_kategori)) {
        $_SESSION['pesan_error'] = "Semua kolom formulir wajib diisi.";
        $redirect = $is_edit ? "../../admin.php?halaman=arsip_surat&hal=edit&id=$id_arsip" : "../../admin.php?halaman=arsip_surat&hal=tambah";
        header("Location: $redirect");
        exit;
    }

    // File upload logic
    $file_uploaded = isset($_FILES['file']) && $_FILES['file']['error'] == UPLOAD_ERR_OK;
    if ($file_uploaded) {
        $file_tmp_path = $_FILES['file']['tmp_name'];
        $original_filename = basename($_FILES['file']['name']);
        $file_ext = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
        $allowed_extensions = ['pdf', 'doc', 'docx'];
        if (!in_array($file_ext, $allowed_extensions)) {
            $_SESSION['pesan_error'] = "Hanya file dengan format PDF, DOC, atau DOCX yang diperbolehkan.";
            $redirect = $is_edit ? "../../admin.php?halaman=arsip_surat&hal=edit&id=$id_arsip" : "../../admin.php?halaman=arsip_surat&hal=tambah";
            header("Location: $redirect");
            exit;
        }
        $sanitized_filename = preg_replace("/[^a-zA-Z0-9-_\.]/", "", $original_filename);
        $new_filename = time() . '_' . $sanitized_filename;
        $dest_path = "../../uploads/arsip/" . $new_filename;
        if (!move_uploaded_file($file_tmp_path, $dest_path)) {
            $_SESSION['pesan_error'] = "Gagal memindahkan file yang diunggah.";
            $redirect = $is_edit ? "../../admin.php?halaman=arsip_surat&hal=edit&id=$id_arsip" : "../../admin.php?halaman=arsip_surat&hal=tambah";
            header("Location: $redirect");
            exit;
        }
    }

    if ($is_edit) {
        // Update logic
        // If file uploaded, update file field, else keep old file
        if ($file_uploaded) {
            // Hapus file lama jika ada
            $q = mysqli_query($koneksi, "SELECT file FROM arsip WHERE id_arsip='$id_arsip'");
            $old = mysqli_fetch_assoc($q);
            if ($old && !empty($old['file']) && file_exists("../../uploads/arsip/" . $old['file'])) {
                @unlink("../../uploads/arsip/" . $old['file']);
            }
            $sql = "UPDATE arsip SET nomor_surat=?, tanggal=?, perihal=?, tim=?, lokasi_laporan=?, id_kategori=?, file=? WHERE id_arsip=?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sssssssi", $nomor, $tanggal, $perihal, $tim, $lokasi, $id_kategori, $new_filename, $id_arsip);
        } else {
            $sql = "UPDATE arsip SET nomor_surat=?, tanggal=?, perihal=?, tim=?, lokasi_laporan=?, id_kategori=? WHERE id_arsip=?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "ssssssi", $nomor, $tanggal, $perihal, $tim, $lokasi, $id_kategori, $id_arsip);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_sukses'] = "Data arsip berhasil diupdate.";
            header("Location: ../../admin.php?halaman=arsip_surat");
            exit;
        } else {
            $_SESSION['pesan_error'] = "Gagal update arsip: " . mysqli_stmt_error($stmt);
            header("Location: ../../admin.php?halaman=arsip_surat&hal=edit&id=$id_arsip");
            exit;
        }
    } else {
        if ($file_uploaded) {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO arsip (nomor_surat, tanggal, perihal, tim, lokasi_laporan, id_kategori, file) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssis", $nomor, $tanggal, $perihal, $tim, $lokasi, $id_kategori, $new_filename);
        } else {
            $_SESSION['pesan_error'] = "File wajib diunggah.";
            header("Location: ../../admin.php?halaman=arsip_surat&hal=tambah");
            exit;
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_sukses'] = "Data arsip berhasil disimpan.";
            header("Location: ../../admin.php?halaman=arsip_surat");
            exit;
        } else {
            error_log("Gagal insert arsip: " . mysqli_stmt_error($stmt));
            $_SESSION['pesan_error'] = "Terjadi kesalahan saat menyimpan data ke database.";
            header("Location: ../../admin.php?halaman=arsip_surat&hal=tambah");
            exit;
        }
    }
} else {
    // Jika diakses langsung, redirect ke halaman utama
    header("Location: ../../admin.php");
    exit;
}
?>