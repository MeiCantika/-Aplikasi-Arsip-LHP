<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$foto_user = 'assets/img/default.png';
if (isset($_SESSION['username'])) {
    include_once 'config/koneksi.php';
    $username = mysqli_real_escape_string($koneksi, $_SESSION['username']);
    $query = mysqli_query($koneksi, "SELECT foto FROM users WHERE username = '$username'");
    $data = mysqli_fetch_assoc($query);
    if ($data && !empty($data['foto']) && file_exists('uploads/user_profile/' . $data['foto'])) {
        $foto_user = 'uploads/user_profile/' . $data['foto'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="E-Arsip - Sistem Manajemen Arsip Digital" />
    <meta name="author" content="E-Arsip Team" />
    <title>E-Arsip - Sistem Manajemen Arsip Digital</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Menggunakan Font Awesome dari CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="assets/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="assets/css/responsive.bootstrap4.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fc;
        }

        .navbar {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            font-weight: 500;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #e9ecef !important;
            padding: 0.625rem 1.1rem !important;
            border-radius: 6px;
            transition: background-color 0.3s ease, color 0.3s ease;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link:hover,
        .nav-link:focus {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            text-decoration: none;
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #fff !important;
            font-weight: 600;
        }

        .user-dropdown .dropdown-toggle {
            color: #e9ecef !important;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 0.5rem 1rem;
        }

        .user-dropdown img {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .dropdown-menu {
            border-radius: 8px;
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .dropdown-item {
            font-weight: 500;
            color: #e74a3b;
        }

        .dropdown-item:hover {
            background-color: #f8d7da;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="fas fa-archive me-2"></i> E-Arsip
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0"> 
                <li class="nav-item">
                    <a class="nav-link <?= (!isset($_GET['halaman']) || $_GET['halaman'] == 'home') ? 'active' : ''; ?>"
                       href="<?php
                        if (isset($_SESSION['role'])) {
                            if ($_SESSION['role'] === 'admin') {
                                echo 'admin.php';
                            } elseif ($_SESSION['role'] === 'kepala_divisi') {
                                echo 'kepala_divisi.php';
                            } else {
                                echo 'user.php';
                            }
                        } else {
                            echo 'index.php'; // fallback kalau session belum di-set
                        }
                    ?>">
                    <i class="fas fa-home"></i> Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman'] == 'profile') ? 'active' : ''; ?>"
                       href="?halaman=profile">
                        <i class="fas fa-user"></i> Profil
                    </a>
                </li>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman'] == 'manajemen_user') ? 'active' : ''; ?>"
                           href="?halaman=manajemen_user">
                            <i class="fas fa-users-cog"></i> Manajemen User
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (isset($_GET['halaman']) && ($_GET['halaman'] == 'arsip_surat' || $_GET['halaman'] == 'manajemen_kategori')) ? 'active' : ''; ?>"
                           href="#" id="arsipDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-file-alt"></i> Arsip
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="arsipDropdown">
                            <li><a class="dropdown-item <?= (isset($_GET['halaman']) && $_GET['halaman'] == 'arsip_surat') ? 'active' : ''; ?>" href="?halaman=arsip_surat">
                                <i class="fas fa-folder-open"></i> Daftar Arsip
                            </a></li>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <li><a class="dropdown-item <?= (isset($_GET['halaman']) && $_GET['halaman'] == 'manajemen_kategori') ? 'active' : ''; ?>" href="?halaman=manajemen_kategori">
                                    <i class="fas fa-tags"></i> Manajemen Kategori
                                </a></li>
                            <?php endif; ?>
                        </ul>
                    </li>

                <?php else: // If not admin, show Arsip Surat as a regular link ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman'] == 'arsip_surat') ? 'active' : ''; ?>"
                           href="?halaman=arsip_surat">
                            <i class="fas fa-file-alt"></i> Arsip Surat
                        </a>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman'] == 'laporan') ? 'active' : ''; ?>"
                       href="?halaman=laporan">
                        <i class="fas fa-user"></i> Laporan
                    </a>
                </li>
            </ul>
        </div>
    </div>
            <div class="user-dropdown dropdown">
                <a class="dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                   aria-haspopup="true" aria-expanded="false">
                    <img src="<?= htmlspecialchars($foto_user); ?>" alt="Foto Profil" />
                    <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid py-4">
