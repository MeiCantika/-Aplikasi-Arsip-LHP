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
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

// Hitung total data
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan");
$total_row = mysqli_fetch_assoc($total_query);
$total_data = $total_row['total'] ?? 0;
$total_page = ceil($total_data / $limit);

// ---- Aksi Hapus ----
if (isset($_GET['aksi'], $_GET['id']) && $_GET['aksi'] == 'hapus') {
    $id_laporan_hapus = mysqli_real_escape_string($koneksi, $_GET['id']);
    $upload_dir = $root_path . 'uploads/';

    $stmt_get_file = mysqli_prepare($koneksi, "SELECT file FROM laporan WHERE id_laporan = ?");
    if ($stmt_get_file) {
        mysqli_stmt_bind_param($stmt_get_file, "i", $id_laporan_hapus);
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

    $stmt_delete = mysqli_prepare($koneksi, "DELETE FROM laporan WHERE id_laporan = ?");
    if ($stmt_delete) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_laporan_hapus);
        if (mysqli_stmt_execute($stmt_delete)) {
            $pesan_sukses = "Data Laporan berhasil dihapus.";
        } else {
            $pesan_error = "Gagal menghapus data Laporan.";
        }
        mysqli_stmt_close($stmt_delete);
    }
}

$current_user_role = $_SESSION['role'] ?? 'guest';

//Proses update status validasi oleh kepala divisi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $current_user_role === 'kepala_divisi') {
    $id_laporan = $_POST['id_laporan'] ?? null;
    $new_status = null;

    foreach ($_POST as $key => $value) {
        if (strpos($key, 'status_validasi_') === 0) {
            $new_status = $value;
            break;
        }
    }

    if ($id_laporan && $new_status) {
        $stmt_update = mysqli_prepare($koneksi, "UPDATE laporan SET status_validasi = ? WHERE id_laporan = ?");
        if ($stmt_update) {
            mysqli_stmt_bind_param($stmt_update, "si", $new_status, $id_laporan);
            mysqli_stmt_execute($stmt_update);
            mysqli_stmt_close($stmt_update);
            $pesan_sukses = "Status validasi berhasil diperbarui.";
        } else {
            $pesan_error = "Gagal memperbarui status validasi.";
        }
    }
}

// Tambahkan di atas HTML, setelah proses validasi kepala divisi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $current_user_role === 'admin') {
    $id_laporan = $_POST['id_laporan'] ?? null;
    $new_status = null;

    foreach ($_POST as $key => $value) {
        if (strpos($key, 'status_validasi_') === 0) {
            $new_status = $value;
            break;
        }
    }

    if ($id_laporan && $new_status && in_array($new_status, ['menunggu_divalidasi', 'diterima', 'ditolak'])) {
        $stmt_update = mysqli_prepare($koneksi, "UPDATE laporan SET status_validasi = ? WHERE id_laporan = ?");
        if ($stmt_update) {
            mysqli_stmt_bind_param($stmt_update, "si", $new_status, $id_laporan);
            mysqli_stmt_execute($stmt_update);
            mysqli_stmt_close($stmt_update);
            $pesan_sukses = "Status validasi berhasil diperbarui.";
        } else {
            $pesan_error = "Gagal memperbarui status validasi.";
        }
    }
}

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
                <input type="text" id="searchInput" class="form-control rounded-pill shadow-sm" placeholder="Cari laporan surat...">
            </div>
        </div>

        <!-- Card Table -->
        <div class="card shadow rounded-3 border-0">
            <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color:#007BFF;">
                <h3 class="mb-0"><i class="fas fa-archive me-2"></i>Laporan Surat</h3>
                <?php if ($current_user_role === 'admin' || $current_user_role === 'user'): ?>
                <a href="?halaman=laporan&hal=tambah" class="btn btn-light rounded-pill fw-bold shadow-sm">
                    <i class="fas fa-plus"></i> Tambah Laporan
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive rounded-3">
                    <table class="table table-hover align-middle mb-0" id="laporanTable" style="width:100%; font-size:0.95rem;">
                        <thead class="text-white text-center" style="background-color:#007BFF; position:sticky;top:0;z-index:1;">
                            <tr>
                                <th style="min-width:40px;">No</th>
                                <th style="min-width:120px;">Nomor Laporan</th>
                                <th style="min-width:100px;">Tanggal</th>
                                <th style="min-width:100px;">Kategori</th>
                                <th style="min-width:120px;">Perihal</th>
                                <th style="min-width:100px;">Tim</th>
                                <th style="min-width:120px;">Deskripsi</th>
                                <th style="min-width:80px;">Anggaran</th>
                                <th style="min-width:80px;">File</th>
                                <th style="min-width:80px;">Status Validasi</th>
                                <th style="min-width:80px;">Aksi</th>
                                <!-- Hapus kolom Validasi Admin -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
$username = $_SESSION['username'] ?? '';
$user_role = $_SESSION['role'] ?? 'guest';

if ($user_role === 'user') {
    // User melihat semua laporan yang dibuat oleh role user
    $query = mysqli_query($koneksi, "SELECT a.*, k.nama_kategori FROM laporan a JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.dibuat_oleh_role = 'user' ORDER BY a.id_laporan DESC LIMIT $limit OFFSET $offset");
} elseif ($user_role === 'admin') {
    // Admin melihat semua laporan yang dibuat oleh admin
    $query = mysqli_query($koneksi, "SELECT a.*, k.nama_kategori FROM laporan a JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.dibuat_oleh_role = 'admin' ORDER BY a.id_laporan DESC LIMIT $limit OFFSET $offset");
} elseif ($user_role === 'kepala_divisi') {
    // Kepala divisi melihat laporan yang role_tujuan = 'kepala_divisi'
    $query = mysqli_query($koneksi, "SELECT a.*, k.nama_kategori FROM laporan a JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.role_tujuan = 'kepala_divisi' ORDER BY a.id_laporan DESC LIMIT $limit OFFSET $offset");
} else {
    $query = mysqli_query($koneksi, "SELECT a.*, k.nama_kategori FROM laporan a JOIN kategori k ON a.id_kategori = k.id_kategori WHERE 1=0");
}

while ($data = mysqli_fetch_array($query)):
    ?>
    <tr>
        <td class="text-center"><?= $no++; ?></td>
        <td><?= htmlspecialchars($data['nomor_laporan']); ?></td>
        <td><?= htmlspecialchars($data['tanggal']); ?></td>
        <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
        <td><?= htmlspecialchars($data['perihal']); ?></td>
        <td><?= htmlspecialchars($data['tim']); ?></td>
        <td><?= htmlspecialchars($data['deskripsi']); ?></td>
        <td>
            <?php
            $anggaran = is_numeric($data['anggaran']) ? number_format($data['anggaran'], 0, ',', '.') : $data['anggaran'];
            echo 'Rp ' . $anggaran;
            ?>
        </td>
        <td class="text-center">
            <?php if (!empty($data['file'])): ?>
                <a href='uploads/laporan/<?= htmlspecialchars($data['file']) ?>' download 
                class='btn btn-success btn-sm rounded-pill shadow-sm' title='Download File'>
                <i class='fas fa-download'></i> Unduh
                </a>
            <?php else: ?>
                <span class="text-muted">Tidak Ada</span>
            <?php endif; ?>
        </td>
        <td class="text-center">
            <span class="badge bg-secondary rounded-pill">
                <?= ucfirst(str_replace('_', ' ', $data['status_validasi'])) ?>
            </span>
        </td>
        <td class="text-center">
            <?php if ($current_user_role === 'kepala_divisi' && $data['status_validasi'] == 'menunggu_divalidasi'): ?>
                <form method="POST" action="" style="display:inline;">
                    <input type="hidden" name="id_laporan" value="<?= $data['id_laporan']; ?>">
                    <button type="submit" name="status_validasi_<?= $data['id_laporan'] ?>" value="diterima"
                        class="btn btn-success btn-sm rounded-pill shadow-sm" title="Terima Laporan"
                        onclick="return confirm('Terima laporan ini?')">
                        <i class="fas fa-check"></i>
                    </button>
                    <button type="submit" name="status_validasi_<?= $data['id_laporan'] ?>" value="ditolak"
                        class="btn btn-danger btn-sm rounded-pill shadow-sm" title="Tolak Laporan"
                        onclick="return confirm('Tolak laporan ini?')">
                        <i class="fas fa-times"></i>
                    </button>
                </form>
            <?php else: ?>
                <!-- Tombol aksi edit/hapus untuk admin/user, atau strip jika bukan kepala divisi -->
                <?php if (in_array($current_user_role, ['admin', 'user'])): ?>
                    <a href='?halaman=laporan&hal=edit&id=<?= htmlspecialchars($data['id_laporan']) ?>'
                       class='btn-action-icon btn-warning-custom' title='Edit'>
                        <i class='fas fa-edit'></i>
                    </a>
                    <a href='?halaman=laporan&aksi=hapus&id=<?= htmlspecialchars($data['id_laporan']) ?>' 
                       class='btn-action-icon btn-danger-custom' title='Hapus'
                       onClick="return confirm('Anda yakin menghapus laporan ini?')">
                        <i class='fas fa-trash-alt'></i>
                    </a>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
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
                      <a class="page-link" href="?halaman=laporan&page=<?= $page - 1 ?>" tabindex="-1">&laquo; Prev</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_page; $i++): ?>
                      <li class="page-item<?= $i == $page ? ' active' : '' ?>">
                        <a class="page-link" href="?halaman=laporan&page=<?= $i ?>"><?= $i ?></a>
                      </li>
                    <?php endfor; ?>
                    <li class="page-item<?= $page >= $total_page ? ' disabled' : '' ?>">
                      <a class="page-link" href="?halaman=laporan&page=<?= $page + 1 ?>">Next &raquo;</a>
                    </li>
                  </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tambahan untuk Admin: Tampilkan tabel verifikasi -->
        <?php if ($current_user_role === 'admin'): ?>

        <!-- Tabel: Data dari user (semua status validasi) -->
        <div class="card shadow rounded-3 border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <b>Laporan dari User</b>
            </div>
            <div class="card-body">
                <div class="table-responsive rounded-3">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.95rem;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Laporan</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Perihal</th>
                                <th>Tim</th>
                                <th>Deskripsi</th>
                                <th>Anggaran</th>
                                <th>File</th>
                                <th>Status Validasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        // Tampilkan semua status validasi
                        $q_user = mysqli_query($koneksi, "SELECT a.*, k.nama_kategori FROM laporan a JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.dibuat_oleh_role = 'user' ORDER BY a.id_laporan DESC");
                        while ($row = mysqli_fetch_assoc($q_user)):
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nomor_laporan']); ?></td>
                                <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                                <td><?= htmlspecialchars($row['perihal']); ?></td>
                                <td><?= htmlspecialchars($row['tim']); ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td>
                                    <?php
                                    $anggaran = is_numeric($row['anggaran']) ? number_format($row['anggaran'], 0, ',', '.') : $row['anggaran'];
                                    echo 'Rp ' . $anggaran;
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($row['file'])): ?>
                                        <a href='uploads/laporan/<?= htmlspecialchars($row['file']) ?>' download 
                                        class='btn btn-success btn-sm rounded-pill shadow-sm' title='Download File'>
                                        <i class='fas fa-download'></i> Unduh
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak Ada</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $badge = 'secondary';
                                    if ($row['status_validasi'] == 'diterima') $badge = 'success';
                                    if ($row['status_validasi'] == 'ditolak') $badge = 'danger';
                                    if ($row['status_validasi'] == 'menunggu_divalidasi') $badge = 'warning';
                                    ?>
                                    <span class="badge bg-<?= $badge ?>">
                                        <?= ucfirst(str_replace('_', ' ', $row['status_validasi'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status_validasi'] == 'menunggu_divalidasi'): ?>
                                    <form method="POST" action="" style="display:inline;">
                                        <input type="hidden" name="id_laporan" value="<?= $row['id_laporan']; ?>">
                                        <button type="submit" name="status_validasi_<?= $row['id_laporan'] ?>" value="diterima"
                                            class="btn btn-success btn-sm rounded-pill shadow-sm" title="Terima Laporan"
                                            onclick="return confirm('Terima laporan ini?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="submit" name="status_validasi_<?= $row['id_laporan'] ?>" value="ditolak"
                                            class="btn btn-danger btn-sm rounded-pill shadow-sm" title="Tolak Laporan"
                                            onclick="return confirm('Tolak laporan ini?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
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
    box-shadow: 0 0.25rem 0.5rem rgba(0, 13, 110, 253, 0.4);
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
    box-shadow: 0 0.4rem 0.8rem rgba(0, 21, 101, 192, 0.6);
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
    var rows = document.querySelectorAll('#laporanTable tbody tr');
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(input) > -1 ? '' : 'none';
    });
});
</script>
