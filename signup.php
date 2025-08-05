<?php
session_start();
include "config/koneksi.php";

$error = '';
$success = '';

if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $no_hp = trim($_POST['no_hp']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if (empty($username) || empty($no_hp) || empty($email) || empty($password) || empty($confirm_password) || empty($role)) {
        $error = "Semua kolom harus diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        $check = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' OR email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username atau Email sudah terdaftar!";
        } else {
            // Simpan password plain text
            $insert = "INSERT INTO users (username, no_hp, email, password, role, foto) 
                       VALUES ('$username', '$no_hp', '$email', '$password', '$role', '')";

            if (mysqli_query($koneksi, $insert)) {
                $success = "Pendaftaran berhasil! Silakan login.";
                header("Location: index.php");
                exit;
            } else {
                $error = "Terjadi kesalahan saat pendaftaran: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - E-Arsip (Plain Text Password)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #e8f5e9);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .signup-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
        }
        .btn-primary {
            background-color: #1976d2;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1565c0;
        }
        .position-relative {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 38px;
            font-weight: 600;
            cursor: pointer;
            color: #1976d2;
            user-select: none;
        }
    </style>
</head>
<body>
    <div class="signup-card">
        <h4 class="text-center text-primary mb-4">Daftar Akun Baru</h4>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username" required
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required
                    value="<?= isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email aktif" required
                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
                <span id="togglePassword" class="password-toggle">Tampilkan</span>
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi password" required>
                <span id="toggleConfirmPassword" class="password-toggle">Tampilkan</span>
            </div>

            <div class="mb-4">
                <label class="form-label">Pilih Role</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="user" <?= (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="kepala_divisi" <?= (isset($_POST['role']) && $_POST['role'] == 'kepala_divisi') ? 'selected' : '' ?>>Kepala Divisi</option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" name="signup" class="btn btn-primary">Daftar</button>
            </div>

            <p class="text-center mt-3">
                Sudah punya akun? <a href="index.php" class="text-primary text-decoration-none fw-semibold">Login di sini</a>
            </p>
        </form>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordField.getAttribute('type') === 'password';
            passwordField.setAttribute('type', isPassword ? 'text' : 'password');
            this.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });

        const toggleConfirm = document.getElementById('toggleConfirmPassword');
        const confirmField = document.getElementById('confirm_password');

        toggleConfirm.addEventListener('click', function () {
            const isPassword = confirmField.getAttribute('type') === 'password';
            confirmField.setAttribute('type', isPassword ? 'text' : 'password');
            this.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>
</html>
