<?php
// --------------------------------------------------------
// 1️⃣ START SESSION DAN INCLUDE KONEKSI
// --------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/koneksi.php';

// --------------------------------------------------------
// 2️⃣ PROSES TAMBAH KATEGORI
// --------------------------------------------------------
if (isset($_POST['tambah'])) {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')");
    echo "<script>window.location='admin.php?halaman=manajemen_kategori';</script>";
    exit;
}

// --------------------------------------------------------
// 3️⃣ PROSES HAPUS KATEGORI
// --------------------------------------------------------
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori = '$id'");
    echo "<script>window.location='admin.php?halaman=manajemen_kategori';</script>";
    exit;
}

// --------------------------------------------------------
// 4️⃣ SELESAI LOGIKA BACKEND, MULAI TAMPILAN
// --------------------------------------------------------
?>

<div class="min-vh-100 d-flex flex-column">
  <div class="container mt-4 flex-grow-1">
    <!-- FORM TAMBAH KATEGORI -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0">Manajemen Kategori Surat</h4>
        </div>
        <div class="card-body">
            <form method="post" class="form-inline mb-3">
                <div class="form-group mr-2">
                    <label for="nama_kategori" class="sr-only">Nama Kategori</label>
                    <input 
                        type="text" 
                        name="nama_kategori" 
                        id="nama_kategori" 
                        placeholder="Nama Kategori" 
                        required 
                        class="form-control" 
                        style="width:300px;"
                    />
                </div>
                <button type="submit" name="tambah" class="btn btn-success">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah
                </button>
            </form>
        </div>
    </div>

    <!-- DAFTAR KATEGORI -->
    <div class="card shadow mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="m-0">Daftar Kategori</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" style="width:100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while ($row = mysqli_fetch_assoc($data)):
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                            <td>
                                <a 
                                    href="admin.php?halaman=manajemen_kategori&hapus=<?= urlencode($row['id_kategori']); ?>"
                                    class="btn btn-danger btn-sm"
                                    title="Hapus Kategori"
                                    onClick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"
                                >
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</div>
