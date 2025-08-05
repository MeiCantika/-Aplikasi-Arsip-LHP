<?php
session_start();
include "config/koneksi.php";

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query ambil user berdasarkan username
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if ($password === $data['password']) {
            // Set session
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            // Redirect sesuai role
            if ($data['role'] == 'admin') {
                header("Location: admin.php");
            } 
            elseif ($data['role'] == 'kepala_divisi') {
                header("Location: kepala_divisi.php");
            }
            else {
                header("Location: user.php");
            }
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Login - E-Arsip</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #e8f5e9);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 320px;
            width: 100%;
        }
        .btn-primary {
            background-color: #1976d2;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1565c0;
        }
        /* Posisi teks toggle */
        .password-toggle {
            cursor: pointer;
            user-select: none;
            position: absolute;
            top: 38px;
            right: 12px;
            font-weight: 600;
            color: #1976d2;
        }
        .position-relative {
            position: relative;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="text-center text-primary mb-4">Login ke E-Arsip</h4>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required />
            </div>
            <div class="mb-4 position-relative">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required />
                <span id="togglePassword" class="password-toggle"></span>
            </div>
            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </div>
        </form>

        <p class="text-center mt-3">
            Belum punya akun? 
            <a href="signup.php" class="text-primary text-decoration-none fw-semibold">Sign Up</a>
        </p>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const isPassword = password.getAttribute('type') === 'password';
            password.setAttribute('type', isPassword ? 'text' : 'password');
            this.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>
</html>
