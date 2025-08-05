<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'config/koneksi.php';

// Cek login
if (!isset($_SESSION['username']) || !isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$id_user_session = $_SESSION['id_user'];
$pesan_sukses = '';
$pesan_error = '';

$query_current_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id_user_session'");
$data = mysqli_fetch_assoc($query_current_user);

if (!$data) {
    $pesan_error = "Data profil tidak ditemukan.";
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'admin.php' : 'user.php'));
    exit;
} else {
    $vusername = htmlspecialchars($data['username']);
    $vemail = htmlspecialchars($data['email']);
    $vno_hp = htmlspecialchars($data['no_hp']);
    $vfoto = htmlspecialchars($data['foto']);
    $vrole = htmlspecialchars($data['role']);
    $old_foto = $data['foto'];

    if (isset($_POST['bsimpan_profile'])) {
        $new_username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $new_email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $new_no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
        $new_password_input = $_POST['password'];

        $pesan_validasi = [];

        if (empty($new_username)) $pesan_validasi[] = "Username harus diisi.";
        if (empty($new_email)) {
            $pesan_validasi[] = "Email harus diisi.";
        } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $pesan_validasi[] = "Format email tidak valid.";
        }
        if (empty($new_no_hp)) $pesan_validasi[] = "Nomor HP harus diisi.";
        if (!empty($new_password_input) && strlen($new_password_input) < 6) {
            $pesan_validasi[] = "Password baru minimal 6 karakter.";
        }

        // Upload Foto
        $foto_name = $old_foto;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $target_dir = "uploads/user_profile/";
            $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $new_filename = 'profile_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;

            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                if (!empty($old_foto) && $old_foto != 'default.png' && file_exists($target_dir . $old_foto)) {
                    unlink($target_dir . $old_foto);
                }
                $foto_name = $new_filename;
            } else {
                $pesan_error = "Gagal mengunggah foto.";
            }
        }

        if (empty($pesan_validasi)) {
            $update_query = "UPDATE users SET username='$new_username', email='$new_email', no_hp='$new_no_hp', foto='$foto_name'";
                if (!empty($new_password_input)) {
                    $update_query .= ", password='" . $new_password_input . "'";
                }

            $update_query .= " WHERE id_user='$id_user_session'";

            if (mysqli_query($koneksi, $update_query)) {
                $pesan_sukses = "Profil berhasil diperbarui!";
                $_SESSION['username'] = $new_username;

                $query_current_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id_user_session'");
                $data = mysqli_fetch_assoc($query_current_user);
                $vusername = htmlspecialchars($data['username']);
                $vemail = htmlspecialchars($data['email']);
                $vno_hp = htmlspecialchars($data['no_hp']);
                $vfoto = htmlspecialchars($data['foto']);
                $vrole = htmlspecialchars($data['role']);
                $old_foto = $data['foto'];
            } else {
                $pesan_error = "Gagal mengupdate profil: " . mysqli_error($koneksi);
            }
        } else {
            $pesan_error = implode("<br>", $pesan_validasi);
        }
    }
}
?>

<div class="min-vh-100 d-flex flex-column">
  <div class="container py-4 flex-grow-1">
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0">Edit Profil</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($pesan_sukses)): ?>
                <div class="alert alert-success"><?= $pesan_sukses ?></div>
            <?php endif; ?>

            <?php if (!empty($pesan_error)): ?>
                <div class="alert alert-danger"><?= $pesan_error ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required value="<?= $vusername ?>">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required value="<?= $vemail ?>">
                        </div>
                        <div class="mb-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control" required value="<?= $vno_hp ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control" id="password" placeholder="Kosongkan jika tidak diganti">
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">Tampilkan</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Foto Profil</label>
                            <input type="file" name="foto" class="form-control">
                            <?php if (!empty($vfoto)): ?>
                                <img src="uploads/user_profile/<?= $vfoto ?>" alt="Foto" class="img-thumbnail mt-2" style="width:100px;height:100px;">
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <input type="text" name="role" class="form-control" readonly value="<?= $vrole ?>">
                        </div>
                    </div>
                </div>
                <button type="submit" name="bsimpan_profile" class="btn btn-primary">Simpan Perubahan</button>
                <a href="?halaman=profile" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
  </div>
</div>

<script>
    document.getElementById("togglePassword").addEventListener("click", function() {
        const pass = document.getElementById("password");
        if (pass.type === "password") {
            pass.type = "text";
            this.innerText = "Sembunyikan";
        } else {
            pass.type = "password";
            this.innerText = "Tampilkan";
        }
    });
</script>
