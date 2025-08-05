<?php
// Mulai session jika belum ada, untuk flash messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../../config/koneksi.php';

// Default values for add
$id_arsip = '';
$nomor_surat = '';
$tanggal = '';
$perihal = '';
$tim = '';
$lokasi_laporan = '';
$id_kategori = '';
$file = '';
$is_edit = false;

// Check for edit mode
if (isset($_GET['hal']) && $_GET['hal'] === 'edit' && isset($_GET['id'])) {
    $is_edit = true;
    $id_arsip = mysqli_real_escape_string($koneksi, $_GET['id']);
    $q = mysqli_query($koneksi, "SELECT * FROM arsip WHERE id_arsip='$id_arsip'");
    $arsip = mysqli_fetch_assoc($q);
    if ($arsip) {
        $nomor_surat = htmlspecialchars($arsip['nomor_surat']);
        $tanggal = htmlspecialchars($arsip['tanggal']);
        $perihal = htmlspecialchars($arsip['perihal']);
        $tim = htmlspecialchars($arsip['tim']);
        $lokasi_laporan = htmlspecialchars($arsip['lokasi_laporan']);
        $id_kategori = htmlspecialchars($arsip['id_kategori']);
        $file = htmlspecialchars($arsip['file']);
    } else {
        $_SESSION['pesan_error'] = 'Data arsip tidak ditemukan.';
        header('Location: ../../admin.php?halaman=arsip_surat');
        exit;
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $is_edit ? 'Edit Data Arsip' : 'Tambah Data Arsip' ?></h3>
                </div>
                <?php
                // Tampilkan pesan notifikasi jika ada dari session
                if (isset($_SESSION['pesan_error'])) {
                    echo '<div class="alert alert-danger m-3">' . htmlspecialchars($_SESSION['pesan_error']) . '</div>';
                    unset($_SESSION['pesan_error']);
                }
                ?>
                <div class="card-body">
                    <form action="modul/arsip_surat/proses_tambah_arsip.php<?= $is_edit ? '?edit=1&id=' . urlencode($id_arsip) : '' ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <input type="hidden" name="id_arsip" value="<?= htmlspecialchars($id_arsip) ?>">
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
                            <label for="lokasi_laporan" class="form-label">Lokasi Laporan</label>
                            <input type="text" class="form-control" id="lokasi_laporan" name="lokasi_laporan" required value="<?= $lokasi_laporan ?>">
                            <div class="invalid-feedback">Lokasi laporan harus diisi</div>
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
                                    <a href="uploads/arsip/<?= htmlspecialchars($file) ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat File Lama</a>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="file" name="file" accept=".pdf,.doc,.docx" <?= $is_edit ? '' : 'required' ?>>
                            <div class="invalid-feedback">File <?= $is_edit ? 'opsional, isi jika ingin mengganti' : 'harus diupload' ?></div>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="simpan" class="btn btn-primary"><?= $is_edit ? 'Update' : 'Simpan' ?></button>
                            <a href="admin.php?halaman=arsip_surat" class="btn btn-secondary">Kembali</a>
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