<?php
// Statistik
$total_arsip = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM arsip"));
?>

<div class="min-vh-100 d-flex flex-column">
  <div class="container mt-5 flex-grow-1">
    <div class="card shadow p-4 text-center border-0 rounded-lg animate__animated animate__fadeInDown">
        <div class="card-body">
            <h2 class="text-primary font-weight-bold mb-3">Selamat Datang, Kepala Divisi! <i class="fas fa-hand-sparkles"></i></h2>
            <p class="lead">Halo <b><?php echo $_SESSION['username']; ?></b>, Anda login sebagai <span class="badge bg-primary">Kepala Divisi</span>. Gunakan dashboard ini untuk mengelola data dan mengakses fitur yang tersedia sesuai peran Anda.</p>
            <hr class="my-4">
        </div>
    </div>

    <h4 class="mt-5 mb-4 text-center text-secondary animate__animated animate__fadeInUp">Statistik Data</h4>
    <div class="row text-center justify-content-center">
        <div class="col-lg-4 col-md-6 mb-4 animate__animated animate__fadeInUp animate__delay-1s">
            <a href="admin.php?halaman=arsip_surat" class="card-link">
                <div class="card border-left-primary shadow h-100 py-4 rounded-lg card-hover">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Arsip Surat
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_arsip; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-folder fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
  </div>
</div>

<style>
    /* Custom CSS untuk mempercantik */
    body {
        background-color: #f8f9fc; /* Warna latar belakang ringan */
    }
    .card {
        transition: all 0.3s ease;
        border: none !important; /* Hapus border default Bootstrap */
    }
    .card-hover:hover {
        transform: translateY(-5px); /* Efek angkat saat hover */
        box-shadow: 0 10px 20px rgba(0,0,0,.15) !important; /* Bayangan lebih gelap saat hover */
    }
    .card-body h5 {
        font-size: 1rem;
        color: #6c757d; /* Warna teks abu-abu untuk judul statistik */
    }
    .card-body h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #343a40; /* Warna teks gelap untuk angka statistik */
    }
    .card-link {
        text-decoration: none;
        color: inherit;
    }
    .border-left-primary {
        border-left: .25rem solid #4e73df!important; /* Biru */
    }
    .border-left-success {
        border-left: .25rem solid #1cc88a!important; /* Hijau */
    }
    .border-left-info {
        border-left: .25rem solid #36b9cc!important; /* Cyan */
    }
    /* Animasi (membutuhkan Animate.css) */
    /* Untuk menggunakan ini, sertakan Animate.css di header HTML Anda:
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    */
</style>
