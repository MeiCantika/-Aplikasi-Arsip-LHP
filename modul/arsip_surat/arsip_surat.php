<?php
$root_path = $_SERVER['DOCUMENT_ROOT'] . '/earsip/';
include_once "config/koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: " . $root_path . "index.php");
    exit;
}

$pesan_sukses = '';
$pesan_error = '';

// PAGINATION SETUP
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM arsip");
$total_row = mysqli_fetch_assoc($total_query);
$total_data = $total_row['total'] ?? 0;
$total_page = ceil($total_data / $limit);

// ---- Aksi Hapus ----
if (isset($_GET['aksi'], $_GET['id']) && $_GET['aksi'] == 'hapus') {
    $id_arsip_hapus = mysqli_real_escape_string($koneksi, $_GET['id']);
    $upload_dir = $root_path . 'uploads/';

    $stmt_get_file = mysqli_prepare($koneksi, "SELECT file FROM arsip WHERE id_arsip = ?");
    if ($stmt_get_file) {
        mysqli_stmt_bind_param($stmt_get_file, "i", $id_arsip_hapus);
        mysqli_stmt_execute($stmt_get_file);
        $result_file = mysqli_stmt_get_result($stmt_get_file);
        $file_data = mysqli_fetch_assoc($result_file);
        mysqli_stmt_close($stmt_get_file);

        if ($file_data && !empty($file_data['file'])) {
            $file_path = $upload_dir . $file_data['file'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }

    $stmt_delete = mysqli_prepare($koneksi, "DELETE FROM arsip WHERE id_arsip = ?");
    if ($stmt_delete) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_arsip_hapus);
        if (mysqli_stmt_execute($stmt_delete)) {
            $pesan_sukses = "Data arsip berhasil dihapus.";
        } else {
            $pesan_error = "Gagal menghapus data arsip.";
        }
        mysqli_stmt_close($stmt_delete);
    }
}

$current_user_role = $_SESSION['role'] ?? 'guest';
?>

<!-- Konten Tampilan -->
<div class="min-vh-100 d-flex flex-column">
    <div class="container-fluid py-4 flex-grow-1">
        <!-- Notifikasi -->
        <?php if (!empty($pesan_sukses)): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-pill shadow-sm" role="alert">
            <i class="fas fa-check-circle"></i> <?= $pesan_sukses ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (!empty($pesan_error)): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-pill shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle"></i> <?= $pesan_error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Form Pencarian -->
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control rounded-pill shadow-sm" placeholder="Cari arsip surat...">
            </div>
        </div>

        <!-- Card Table -->
        <div class="card shadow rounded-3 border-0">
            <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color:#007BFF;">
                <h3 class="mb-0"><i class="fas fa-archive me-2"></i>Data Arsip Surat</h3>
                <?php if ($current_user_role === 'admin'): ?>
                <a href="?halaman=arsip_surat&hal=tambah" class="btn btn-light rounded-pill fw-bold shadow-sm">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive rounded-3">
                    <table class="table table-hover align-middle mb-0" id="arsipTable" style="width:100%; font-size:0.95rem;">
                        <thead class="text-white text-center" style="background-color:#007BFF; position:sticky;top:0;z-index:1;">
                            <tr>
                                <th style="min-width:40px;">No</th>
                                <th style="min-width:120px;">Nomor Surat</th>
                                <th style="min-width:100px;">Tanggal</th>
                                <th style="min-width:100px;">Kategori</th>
                                <th style="min-width:120px;">Perihal</th>
                                <th style="min-width:100px;">Tim</th>
                                <th style="min-width:120px;">Lokasi Laporan</th>
                                <th style="min-width:80px;">File</th>
                                <th style="min-width:80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
                            $query = mysqli_query($koneksi, "SELECT a.*, k.nama_kategori FROM arsip a JOIN kategori k ON a.id_kategori = k.id_kategori ORDER BY a.id_arsip DESC LIMIT $limit OFFSET $offset");
                            while ($data = mysqli_fetch_array($query)):
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($data['nomor_surat']); ?></td>
                                <td><?= htmlspecialchars($data['tanggal']); ?></td>
                                <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
                                <td><?= htmlspecialchars($data['perihal']); ?></td>
                                <td><?= htmlspecialchars($data['tim']); ?></td>
                                <td><?= htmlspecialchars($data['lokasi_laporan']); ?></td>
                                <td class="text-center">
                                    <?php if (!empty($data['file'])): ?>
                                        <a href='uploads/arsip/<?= htmlspecialchars($data['file']) ?>' download 
                                        class='btn btn-success btn-sm rounded-pill shadow-sm' title='Download File'>
                                        <i class='fas fa-download'></i> Unduh
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak Ada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($current_user_role === 'admin'): ?>
                                        <a href='?halaman=arsip_surat&hal=edit&id=<?= htmlspecialchars($data['id_arsip']) ?>'
                                           class='btn-action-icon btn-warning-custom' title='Edit'>
                                            <i class='fas fa-edit'></i>
                                        </a>
                                        <a href='?halaman=arsip_surat&aksi=hapus&id=<?= htmlspecialchars($data['id_arsip']) ?>' 
                                           class='btn-action-icon btn-danger-custom' title='Hapus'
                                           onClick="return confirm('Anda yakin menghapus arsip ini?')">
                                            <i class='fas fa-trash-alt'></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <!-- PAGINATION -->
                <?php if ($total_page > 1): ?>
                <nav aria-label="Page navigation example">
                  <ul class="pagination justify-content-center mt-4">
                    <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                      <a class="page-link" href="?halaman=arsip_surat&page=<?= $page-1 ?>" tabindex="-1">&laquo; Prev</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_page; $i++): ?>
                      <li class="page-item<?= $i == $page ? ' active' : '' ?>">
                        <a class="page-link" href="?halaman=arsip_surat&page=<?= $i ?>"><?= $i ?></a>
                      </li>
                    <?php endfor; ?>
                    <li class="page-item<?= $page >= $total_page ? ' disabled' : '' ?>">
                      <a class="page-link" href="?halaman=arsip_surat&page=<?= $page+1 ?>">Next &raquo;</a>
                    </li>
                  </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Styles -->
<style>
html, body {
    height: 100%;
}
body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    background: #f8fafc;
}
.card {
    border-radius: 1rem;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
    background-color: #f0f4ff;
    transition: box-shadow 0.3s ease;
    padding: 1.5rem 2rem;
}
.card:hover {
    box-shadow: 0 1rem 2rem rgba(0,0,0,0.15);
}
.card-header {
    background: linear-gradient(45deg, #0d47a1, #1976d2);
    color: #fff;
    font-weight: 700;
    font-size: 1.5rem;
    padding: 1rem 2rem;
    border-radius: 1rem 1rem 0 0;
    letter-spacing: 0.06em;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.btn-success {
    background: linear-gradient(45deg, #0d6efd, #42a5f5);
    border: none;
    box-shadow: 0 0.25rem 0.5rem rgba(13, 110, 253, 0.4);
    font-weight: 600;
    padding: 0.4rem 1rem;
    border-radius: 0.7rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    transition: all 0.3s ease;
    color: white;
    font-size: 0.95rem;
}
.btn-success:hover {
    background: linear-gradient(45deg, #1e88e5, #1565c0);
    box-shadow: 0 0.4rem 0.8rem rgba(21, 101, 192, 0.6);
    color: white;
}
.alert-success, .alert-danger {
    border-radius: 0.8rem;
    font-weight: 600;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
}
.alert-success {
    background-color: #d7f4ff;
    border-left: 0.5rem solid #2196f3;
    color: #0d47a1;
}
.alert-danger {
    background-color: #ffd7d7;
    border-left: 0.5rem solid #f44336;
    color: #b71c1c;
}
.btn-sm {
    border-radius: 0.7rem;
    padding: 0.35rem 0.7rem;
    font-size: 1rem;
    transition: transform 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-sm:hover {
    transform: scale(1.1);
    box-shadow: 0 0.4rem 0.8rem rgba(0,0,0,0.12);
}
.btn-warning {
    background: #ffb300;
    border: none;
    color: #212121;
}
.btn-warning:hover {
    background: #ff8f00;
    color: #fff;
}
.btn-danger {
    background: #e53935;
    border: none;
    color: #fff;
}
.btn-danger:hover {
    background: #b71c1c;
    color: #fff;
}
.btn-action-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    font-size: 1.1rem;
    color: white;
    text-decoration: none;
}
.btn-action-icon:hover {
    transform: scale(1.15);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    color: white;
}
.btn-warning-custom {
    background: linear-gradient(45deg, #ffc107, #ff9800);
    border: none;
}
.btn-warning-custom:hover {
    background: linear-gradient(45deg, #ffa000, #ff6f00);
}
.btn-danger-custom {
    background: linear-gradient(45deg, #dc3545, #c82333);
    border: none;
}
.btn-danger-custom:hover {
    background: linear-gradient(45deg, #bd2130, #a71d2a);
}
.table {
    border-radius: 0.7rem;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 0.2rem 0.5rem rgba(0,0,0,0.05);
}
.table thead th {
    border-bottom: 3px solid #1976d2 !important;
    font-weight: 700;
    color: #1976d2;
    background-color: #e3f2fd;
    text-align: center;
    padding: 0.8rem 1rem;
}
.table-hover tbody tr:hover {
    background-color: #dbe9ff;
}
.table td, .table th {
    padding: 0.75rem 0.75rem;
    vertical-align: middle;
    color: #333;
}
.table td.text-center, .table th.text-center {
    text-align: center;
}
</style>

<!-- Script Pencarian -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    var input = this.value.toLowerCase();
    var rows = document.querySelectorAll('#arsipTable tbody tr');
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(input) > -1 ? '' : 'none';
    });
});
</script>
