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
    $deskripsi = $_POST['deskripsi'];
    $anggaran = $_POST['anggaran'];
    $id_kategori = $_POST['id_kategori'];
    $new_filename = '';

    $role_tujuan = $_POST['role_tujuan'] ?? '';

    $is_edit = isset($_GET['edit']) && $_GET['edit'] == '1' && isset($_GET['id']);
    $id_laporan = $is_edit ? mysqli_real_escape_string($koneksi, $_GET['id']) : null;

    // Validasi untuk field yang wajib diisi (hanya untuk tambah, bukan edit)
    if (!$is_edit && (empty($nomor) || empty($tanggal) || empty($perihal) || empty($tim) || empty($deskripsi) || empty($anggaran) || empty($id_kategori))) {
        $_SESSION['pesan_error'] = "Semua kolom formulir wajib diisi.";
        $redirect = "../../admin.php?halaman=laporan&hal=tambah";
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
            $redirect = $is_edit ? "../../admin.php?halaman=laporan&hal=edit&id=$id_laporan" : "../../admin.php?halaman=laporan&hal=tambah";
            header("Location: $redirect");
            exit;
        }
        $sanitized_filename = preg_replace("/[^a-zA-Z0-9-_\.]/", "", $original_filename);
        $new_filename = time() . '_' . $sanitized_filename;
        $dest_path = "../../uploads/laporan/" . $new_filename;
        if (!move_uploaded_file($file_tmp_path, $dest_path)) {
            $_SESSION['pesan_error'] = "Gagal memindahkan file yang diunggah.";
            $redirect = $is_edit ? "../../admin.php?halaman=laporan&hal=edit&id=$id_laporan" : "../../admin.php?halaman=laporan&hal=tambah";
            header("Location: $redirect");
            exit;
        }
    }

    if ($is_edit) {
        // Update
        // If file uploaded, update file field, else keep old file
        if ($file_uploaded) {
            // Hapus file lama jika ada
            $q = mysqli_query($koneksi, "SELECT file FROM laporan WHERE id_laporan='$id_laporan'");
            $old = mysqli_fetch_assoc($q);
            if ($old && !empty($old['file']) && file_exists("../../uploads/laporan/" . $old['file'])) {
                @unlink("../../uploads/laporan/" . $old['file']);
            }
            $sql = "UPDATE laporan SET nomor_surat=?, tanggal=?, perihal=?, tim=?, deskripsi=?, anggaran=?, id_kategori=?, file=? WHERE id_laporan=?";
            $stmt = mysqli_prepare($koneksi, $sql);
            // Perbaikan: 9 parameter, maka 7 string + 1 integer + 1 string + 1 integer (total 9)
            // nomor_surat(s), tanggal(s), perihal(s), tim(s), deskripsi(s), anggaran(s), id_kategori(i), file(s), id_laporan(i)
            mysqli_stmt_bind_param($stmt, "ssssssisi", $nomor, $tanggal, $perihal, $tim, $deskripsi, $anggaran, $id_kategori, $new_filename, $id_laporan);
        } else {
            $sql = "UPDATE laporan SET nomor_surat=?, tanggal=?, perihal=?, tim=?, deskripsi=?, anggaran=?, id_kategori=? WHERE id_laporan=?";
            $stmt = mysqli_prepare($koneksi, $sql);
            // Perbaikan: 8 parameter, maka 7 string + 1 integer (total 8)
            // nomor_surat(s), tanggal(s), perihal(s), tim(s), deskripsi(s), anggaran(s), id_kategori(i), id_laporan(i)
            mysqli_stmt_bind_param($stmt, "ssssssii", $nomor, $tanggal, $perihal, $tim, $deskripsi, $anggaran, $id_kategori, $id_laporan);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_sukses'] = "Data Laporan berhasil diupdate.";
            header("Location: ../../admin.php?halaman=laporan");
            exit;
        } else {
            $_SESSION['pesan_error'] = "Gagal update Laporan: " . mysqli_stmt_error($stmt);
            header("Location: ../../admin.php?halaman=laporan&hal=edit&id=$id_laporan");
            exit;
        }
    } else {
        if ($file_uploaded) {
            $role_tujuan = $_POST['role_tujuan'] ?? '';
            $stmt = mysqli_prepare($koneksi, "INSERT INTO laporan (nomor_surat, tanggal, perihal, tim, deskripsi, anggaran, id_kategori, file, status_verifikasi_admin, dibuat_oleh, dibuat_oleh_role, role_tujuan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssdsssss", $nomor, $tanggal, $perihal, $tim, $deskripsi, $anggaran, $id_kategori, $new_filename, $_SESSION['username'], $_SESSION['role'], $role_tujuan);
        } else {
            $_SESSION['pesan_error'] = "File wajib diunggah.";
            header("Location: ../../admin.php?halaman=laporan&hal=tambah");
            exit;
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan_sukses'] = "Data Laporan berhasil disimpan.";
            header("Location: ../../admin.php?halaman=laporan");
            exit;
        } else {
            error_log("Gagal memasukkan laporan: " . mysqli_stmt_error($stmt));
            $_SESSION['pesan_error'] = "Terjadi kesalahan saat menyimpan data ke database.";
            header("Location: ../../admin.php?halaman=laporan&hal=tambah");
            exit;
        }
    }
} else {
    // Jika diakses langsung, redirect ke halaman utama
    header("Location: ../../index.php");
    exit;
}
?>