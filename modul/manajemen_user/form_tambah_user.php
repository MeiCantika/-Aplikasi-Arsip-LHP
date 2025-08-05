<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$vid_user = '';
$vusername = '';
$vno_hp = '';
$vemail = '';
$vrole = '';
$status_form = 'tambah'; 

$pesan_validasi = [];
$pesan_sukses = '';
$pesan_error = '';

if (isset($_GET['hal']) && $_GET['hal'] == 'edit' && isset($_GET['id'])) {
    $id_user_edit = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query_edit = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);

    if ($data_edit) {
        $vid_user = $data_edit['id_user'];
        $vusername = $data_edit['username'];
        $vno_hp = $data_edit['no_hp'];
        $vemail = $data_edit['email'];
        $vrole = $data_edit['role'];
        $status_form = 'edit';
    } else {
        $pesan_error = "Data pengguna tidak ditemukan.";
    }
}

if (isset($_POST['bsimpan'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_POST['tid_user']);
    $username = mysqli_real_escape_string($koneksi, $_POST['tusername']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['tno_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['temail']);
    $password_input = $_POST['tpassword'];
    $role = mysqli_real_escape_string($koneksi, $_POST['trole']);
    $status_form_post = $_POST['status_form'];

    if (empty($username)) {
        $pesan_validasi[] = "Username harus diisi.";
    }
    if (empty($no_hp)) {
        $pesan_validasi[] = "Nomor HP harus diisi.";
    }
    if (empty($email)) {
        $pesan_validasi[] = "Email harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_validasi[] = "Format email tidak valid.";
    }
    if (empty($role)) {
        $pesan_validasi[] = "Role harus dipilih.";
    }

    if ($status_form_post == 'tambah' && empty($password_input)) {
        $pesan_validasi[] = "Password harus diisi untuk pengguna baru.";
    } elseif (!empty($password_input) && strlen($password_input) < 6) {
        $pesan_validasi[] = "Password minimal 6 karakter.";
    }

    if (empty($pesan_validasi)) {
        if ($status_form_post == 'tambah') {
            $cek_username = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
            if (mysqli_num_rows($cek_username) > 0) {
                $pesan_error = "Username sudah terdaftar. Silakan gunakan username lain.";
            } else {
                $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
                $simpan = mysqli_query($koneksi, "INSERT INTO users (username, no_hp, email, password, role) VALUES ('$username', '$no_hp', '$email', '$hashed_password', '$role')");
                if ($simpan) {
                    $pesan_sukses = "Data pengguna berhasil ditambahkan!";
                    $vid_user = '';
                    $vusername = '';
                    $vno_hp = '';
                    $vemail = '';
                    $vrole = '';
                } else {
                    $pesan_error = "Gagal menambahkan data pengguna: " . mysqli_error($koneksi);
                }
            }
        } elseif ($status_form_post == 'edit') {
            $update_query = "UPDATE users SET username='$username', no_hp='$no_hp', email='$email', role='$role'";
            if (!empty($password_input)) {
                $update_query .= ", password='$password_input'";
            }
            $update_query .= " WHERE id_user='$id_user'";

            $update = mysqli_query($koneksi, $update_query);
            if ($update) {
                $pesan_sukses = "Data pengguna berhasil diupdate!";
                $query_edit = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
                $data_edit = mysqli_fetch_assoc($query_edit);
                if ($data_edit) {
                    $vid_user = $data_edit['id_user'];
                    $vusername = $data_edit['username'];
                    $vno_hp = $data_edit['no_hp'];
                    $vemail = $data_edit['email'];
                    $vrole = $data_edit['role'];
                }
            } else {
                $pesan_error = "Gagal mengupdate data pengguna: " . mysqli_error($koneksi);
            }
        }
    } else {
        $pesan_error = implode("<br>", $pesan_validasi);
    }
}
?>

<style>
    :root {
        --navy-blue: #1e3a8a;
        --bright-blue: #3b82f6;
        --soft-blue: #93c5fd;
        --gray-light: #f3f4f6;
        --gray-dark: #374151;
    }

    body {
        background-color: var(--gray-light);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--gray-dark);
    }

    .card {
        border-radius: 14px;
        box-shadow: 0 12px 24px rgba(59, 130, 246, 0.15);
        background: white;
        transition: box-shadow 0.3s ease;
        max-width: 900px;
        margin: 2rem auto;
        padding: 2rem 2.5rem;
    }
    .card:hover {
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.25);
    }

    .card-header {
        border-radius: 12px 12px 0 0;
        background: linear-gradient(135deg, var(--navy-blue), var(--bright-blue));
        color: white;
        font-weight: 700;
        font-size: 1.6rem;
        padding: 1.5rem 2rem;
        letter-spacing: 0.06em;
        text-align: center;
        user-select: none;
        box-shadow: 0 4px 8px rgba(30, 58, 138, 0.3);
        margin: -2rem -2.5rem 1.5rem -2.5rem;
    }

    label.form-label {
        font-weight: 600;
        color: var(--navy-blue);
        font-size: 0.95rem;
        margin-bottom: 0.4rem;
        display: inline-block;
    }

    .form-control {
        border: 2px solid var(--soft-blue);
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-control:focus {
        border-color: var(--bright-blue);
        box-shadow: 0 0 10px var(--bright-blue);
        outline: none;
    }

    .input-group .btn-outline-secondary {
        border: 2px solid var(--soft-blue);
        color: var(--navy-blue);
        background: white;
        border-radius: 0 8px 8px 0;
        transition: all 0.3s ease;
    }
    .input-group .btn-outline-secondary:hover {
        background-color: var(--bright-blue);
        border-color: var(--bright-blue);
        color: white;
    }

    small.form-text {
        color: var(--navy-blue);
        font-weight: 500;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--navy-blue), var(--bright-blue));
        border: none;
        border-radius: 10px;
        font-weight: 700;
        padding: 0.55rem 1.8rem;
        font-size: 1.1rem;
        color: white;
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.5);
        transition: background 0.3s ease, box-shadow 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2c4aaf, #1e40af);
        box-shadow: 0 8px 16px rgba(30, 58, 138, 0.7);
        color: white;
    }

    .btn-secondary {
        background-color: #e0e7ff;
        color: var(--navy-blue);
        font-weight: 600;
        border-radius: 10px;
        padding: 0.55rem 1.8rem;
        font-size: 1.1rem;
        border: none;
        box-shadow: inset 0 0 0 2px var(--bright-blue);
        transition: background-color 0.3s ease, color 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-secondary:hover {
        background-color: var(--bright-blue);
        color: white;
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.5);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .col-md-6 {
        flex: 1 1 45%;
        min-width: 280px;
    }

    .text-danger {
        color: #dc2626;
    }

    /* Alert messages */
    .alert {
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.8rem;
        font-weight: 600;
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.15);
        user-select: none;
    }
    .alert-success {
        background-color: #d1fae5;
        color: #065f46;
        border-left: 6px solid #22c55e;
    }
    .alert-danger {
        background-color: #fee2e2;
        color: #991b1b;
        border-left: 6px solid #dc2626;
    }
    .alert .close {
        background: transparent;
        border: none;
        font-size: 1.2rem;
        font-weight: 700;
        color: inherit;
        cursor: pointer;
        float: right;
        line-height: 1;
        margin-top: -0.2rem;
    }

    /* Icon spacing in buttons */
    .btn i {
        font-size: 1.2rem;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
        .col-md-6 {
            flex-basis: 100%;
        }
        .card {
            padding: 1.5rem 1.5rem;
            margin: 1rem;
        }
        .card-header {
            font-size: 1.3rem;
            padding: 1rem 1.5rem;
            margin: -1.5rem -1.5rem 1rem -1.5rem;
        }
    }
</style>

<div class="card shadow-lg">
    <div class="card-header">
        <?= ($status_form == 'edit') ? "Form Edit Data Pengguna" : "Form Tambah Data Pengguna"; ?>
    </div>

    <?php if ($pesan_error) : ?>
        <div class="alert alert-danger" role="alert">
            <?= $pesan_error; ?>
            <button type="button" class="close" aria-label="Close" onclick="this.parentElement.style.display='none'">&times;</button>
        </div>
    <?php endif; ?>

    <?php if ($pesan_sukses) : ?>
        <div class="alert alert-success" role="alert">
            <?= $pesan_sukses; ?>
            <button type="button" class="close" aria-label="Close" onclick="this.parentElement.style.display='none'">&times;</button>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="tid_user" value="<?= htmlspecialchars($vid_user); ?>">
        <input type="hidden" name="status_form" value="<?= htmlspecialchars($status_form); ?>">

        <div class="row">
            <div class="form-group col-md-6">
                <label for="tusername" class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" id="tusername" name="tusername" value="<?= htmlspecialchars($vusername); ?>" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="form-group col-md-6">
                <label for="tno_hp" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                <input type="tel" id="tno_hp" name="tno_hp" value="<?= htmlspecialchars($vno_hp); ?>" class="form-control" placeholder="Masukkan nomor HP" pattern="\+?\d{9,15}" title="Masukkan nomor telepon yang valid" required>
                <small class="form-text">Contoh: +628123456789</small>
            </div>
        </div>

        <div class="row">
            <div class="form-group col-md-6">
                <label for="temail" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" id="temail" name="temail" value="<?= htmlspecialchars($vemail); ?>" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="form-group col-md-6">
                <label for="trole" class="form-label">Role Pengguna <span class="text-danger">*</span></label>
                <select id="trole" name="trole" class="form-control" required>
                    <option value="" disabled <?= $vrole == '' ? 'selected' : '' ?>>-- Pilih Role --</option>
                    <option value="user" <?= $vrole == 'user' ? 'selected' : '' ?>>User</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="tpassword" class="form-label">
                Password <?= $status_form == 'edit' ? '<small>(Isi jika ingin mengganti)</small>' : '<span class="text-danger">*</span>'; ?>
            </label>
            <input type="password" id="tpassword" name="tpassword" class="form-control" placeholder="<?= $status_form == 'edit' ? 'Kosongkan jika tidak ingin mengubah password' : 'Masukkan password'; ?>" autocomplete="new-password" <?= $status_form == 'tambah' ? 'required' : ''; ?> minlength="6" maxlength="255">
            <small class="form-text">Minimal 6 karakter.</small>
        </div>

        <div class="form-group mt-4 d-flex gap-3 justify-content-center">
            <button type="submit" name="bsimpan" class="btn btn-primary">
                <i class="fa fa-save"></i> Simpan
            </button>
            <button type="submit" class="btn btn-secondary" onclick="location.href='admin.php?halaman=manajemen_user';">
                <i class="fa fa-refresh"></i> Batal
            </button>
        </div>
    </form>
</div>

<!-- Load font awesome for icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
