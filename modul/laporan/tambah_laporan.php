<?php
// Mulai session jika belum ada, untuk flash messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../../config/koneksi.php';

// Default values for add
$id_laporan  = '';
$nomor_surat = '';
$tanggal = '';
$perihal = '';
$tim = '';
$deskripsi = '';
$anggaran = '';
$id_kategori = '';
$file = '';
$is_edit = false;

// Ambil role user yang login
$current_user_role = $_SESSION['role'] ?? '';

// Tentukan role_tujuan otomatis
$role_tujuan = '';
if ($current_user_role === 'user') {
    $role_tujuan = 'admin';
} elseif ($current_user_role === 'admin') {
    $role_tujuan = 'kepala_divisi';
}

// Check for edit mode
if (isset($_GET['hal']) && $_GET['hal'] === 'edit' && isset($_GET['id'])) {
    $is_edit = true;
    $id_laporan = mysqli_real_escape_string($koneksi, $_GET['id']);
    $q = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id_laporan='$id_laporan'");
    $laporan = mysqli_fetch_assoc($q);
    if ($laporan) {
        $nomor_surat = htmlspecialchars($laporan['nomor_surat']);
        $tanggal = htmlspecialchars($laporan['tanggal']);
        $perihal = htmlspecialchars($laporan['perihal']);
        $tim = htmlspecialchars($laporan['tim']);
        $deskripsi = htmlspecialchars($laporan['deskripsi']);
        $anggaran = htmlspecialchars($laporan['anggaran']);
        $id_kategori = htmlspecialchars($laporan['id_kategori']);
        $file = htmlspecialchars($laporan['file']);
        $role_tujuan = htmlspecialchars($laporan['role_tujuan']);
    } else {
        $_SESSION['pesan_error'] = 'Data Laporan Tidak Ditemukan.';
        exit;
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $is_edit ? 'Edit Data Laporan' : 'Tambah Data Laporan' ?></h3>
                </div>
                <?php
                // Tampilkan pesan notifikasi jika ada dari session
                if (isset($_SESSION['pesan_error'])) {
                    echo '<div class="alert alert-danger m-3">' . htmlspecialchars($_SESSION['pesan_error']) . '</div>';
                    unset($_SESSION['pesan_error']);
                }
                ?>
                <div class="card-body">
                    <form action="modul/laporan/proses_tambah_laporan.php<?= $is_edit ? '?edit=1&id=' . urlencode($id_laporan) : '' ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <input type="hidden" name="id_laporan" value="<?= htmlspecialchars($id_laporan) ?>">
                        <!-- Tambahkan hidden input untuk role_tujuan -->
                        <input type="hidden" name="role_tujuan" value="<?= htmlspecialchars($role_tujuan) ?>">
                        <div class="form-group mb-3">
                            <label for="nomor_surat" class="form-label">Nomor Surat</label>
                            <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" required value="<?= $nomor_surat ?>">
                            <div class="invalid-feedback">Nomor surat harus diisi</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?= $tanggal ?>">
                            <div class="invalid-feedback">Tanggal harus diisi</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="perihal" class="form-label">Perihal</label>
                            <input type="text" class="form-control" id="perihal" name="perihal" required value="<?= $perihal ?>">
                            <div class="invalid-feedback">Perihal harus diisi</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="tim" class="form-label">Tim</label>
                            <input type="text" class="form-control" id="tim" name="tim" required value="<?= $tim ?>">
                            <div class="invalid-feedback">Tim harus diisi</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control" id="deskripsi" name="deskripsi" required value="<?= $deskripsi ?>">
                            <div class="invalid-feedback">Deskripsi harus diisi</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="anggaran" class="form-label">Anggaran</label>
                            <input type="number" class="form-control" id="anggaran" name="anggaran" step="0.01" min="0" required value="<?= $anggaran ?>">
                            <div class="invalid-feedback">Anggaran harus diisi</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="id_kategori" class="form-label">Kategori</label>
                            <select name="id_kategori" id="id_kategori" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                    $kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                    while ($row = mysqli_fetch_assoc($kategori)) {
                                        $selected = $id_kategori == $row['id_kategori'] ? 'selected' : '';
                                        echo "<option value='" . htmlspecialchars($row['id_kategori']) . "' $selected>" . htmlspecialchars($row['nama_kategori']) . "</option>";
                                    }
                                ?>
                            </select>
                            <div class="invalid-feedback">Kategori harus dipilih</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="file" class="form-label">File (PDF/DOC)</label>
                            <?php if ($is_edit && $file): ?>
                                <div class="mb-2">
                                    <a href="uploads/laporan/<?= htmlspecialchars($file) ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat File Lama</a>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="file" name="file" accept=".pdf,.doc,.docx" <?= $is_edit ? '' : 'required' ?>>
                            <div class="invalid-feedback">File <?= $is_edit ? 'opsional, isi jika ingin mengganti' : 'harus diupload' ?></div>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="simpan" class="btn btn-primary"><?= $is_edit ? 'Update' : 'Simpan' ?></button>
                            <a href="admin.php?halaman=laporan" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>