<?php
$root_path = $_SERVER['DOCUMENT_ROOT'] . '/earsip/';
include_once "config/koneksi.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: " . $root_path . "index.php");
    exit;
}

$pesan_sukses = '';
$pesan_error = '';

// Hapus data user jika diminta
if (isset($_GET['aksi'], $_GET['id']) && $_GET['aksi'] == 'hapus') {
    $id_user_hapus = mysqli_real_escape_string($koneksi, $_GET['id']);

    $query_foto = mysqli_query($koneksi, "SELECT foto FROM users WHERE id_user = '$id_user_hapus'");
    $data_foto = mysqli_fetch_assoc($query_foto);
    $foto_lama = $data_foto['foto'];

    $hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '$id_user_hapus'");
    if ($hapus) {
        if (!empty($foto_lama) && $foto_lama != 'default.png' && file_exists('assets/img/user_profile/' . $foto_lama)) {
            unlink('assets/img/user_profile/' . $foto_lama);
        }
        $pesan_sukses = "Data pengguna berhasil dihapus!";
    } else {
        $pesan_error = "Gagal menghapus data pengguna: " . mysqli_error($koneksi);
    }
}

$query_users = mysqli_query($koneksi, "SELECT * FROM users WHERE role = 'user' ORDER BY id_user DESC");
?>

<style>
    /* Card dan shadow */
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

    /* Header */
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

    /* Tombol tambah */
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

    /* Alert success dan error */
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

    /* Tombol aksi */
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
        /* Tombol aksi - disesuaikan untuk ikon */
        .btn-action-icon { /* Kelas baru untuk tombol ikon */
        width: 38px; /* Ukuran tetap untuk lingkaran */
        height: 38px; /* Ukuran tetap untuk lingkaran */
        border-radius: 50%; /* Bentuk lingkaran */
        padding: 0; /* Hapus padding */
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 1.1rem; /* Ukuran ikon */
        color: white; /* Warna ikon default */
        text-decoration: none; /* Hapus underline */
    }
    .btn-action-icon:hover {
        transform: scale(1.15); /* Sedikit membesar saat hover */
        box-shadow: 0 4px 8px rgba(0,0,0,0.2); /* Bayangan saat hover */
        color: white; /* Pastikan warna teks tetap putih saat hover */
    }

    .btn-warning-custom {
        background: linear-gradient(45deg, #ffc107, #ff9800); /* Gradasi kuning-oranye */
        border: none;
    }
    .btn-warning-custom:hover {
        background: linear-gradient(45deg, #ffa000, #ff6f00);
    }
    
    .btn-danger-custom {
        background: linear-gradient(45deg, #dc3545, #c82333); /* Gradasi merah */
        border: none;
    }
    .btn-danger-custom:hover {
        background: linear-gradient(45deg, #bd2130, #a71d2a);
    }


    /* Tabel */
    table.dataTable thead th {
        border-bottom: 3px solid #1976d2 !important;
        font-weight: 700;
        color: #1976d2;
        background-color: #e3f2fd;
        text-align: center;
        padding: 0.8rem 1rem;
    }
    table.dataTable tbody tr:hover {
        background-color: #dbe9ff;
    }
    table.dataTable tbody td {
        vertical-align: middle;
        padding: 0.6rem 1rem;
        color: #333;
    }
    table.dataTable tbody td.text-center {
        text-align: center;
    }

    /* Icon spacing */
    .me-1 {
        margin-right: 0.35rem !important;
    }
    .me-2 {
        margin-right: 0.7rem !important;
    }
</style>

<div class="card mt-4">
    <div class="card-header">
        <div><i class="fas fa-users me-2"></i>Manajemen User</div>
        <a href="?halaman=manajemen_user&hal=tambah" class="btn btn-success btn-sm shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Pengguna Baru
        </a>
    </div>

    <div class="card-body">
        <?php if ($pesan_sukses): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($pesan_sukses) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($pesan_error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($pesan_error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle" id="dataTable" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 12%;">ID User</th>
                        <th>Username</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($data = mysqli_fetch_assoc($query_users)) : ?>
                        <tr>
                            <td class="text-center fw-bold text-primary"><?= htmlspecialchars($data['id_user']); ?></td>
                            <td><?= htmlspecialchars($data['username']); ?></td>
                            <td><?= htmlspecialchars($data['no_hp']); ?></td>
                            <td><?= htmlspecialchars($data['email']); ?></td>
                                <td class="text-center">
                                <a href="?halaman=manajemen_user&hal=edit&id=<?= $data['id_user']; ?>"
                                   class="btn-action-icon btn-warning-custom"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?halaman=manajemen_user&aksi=hapus&id=<?= $data['id_user']; ?>"
                                   class="btn-action-icon btn-danger-custom"
                                   title="Hapus"
                                   onClick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
            },
            columnDefs: [
                { orderable: false, targets: 4 }
            ]
        });
    });
</script>
