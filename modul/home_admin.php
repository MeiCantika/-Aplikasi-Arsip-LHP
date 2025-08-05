<?php 
$total_arsip    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM arsip"));
$total_user     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE role = 'user'"));
$total_kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori"));
?>

<!-- ========================= DASHBOARD PAGE ========================= -->
<div class="container mt-5">
    <!-- SAMBUTAN ADMIN -->
    <div class="card shadow p-4 text-center border-0 rounded-lg animate__animated animate__fadeInDown">
        <div class="card-body">
            <h2 class="text-primary font-weight-bold mb-3">Selamat Datang, Admin! <i class="fas fa-hand-sparkles"></i></h2>
            <p class="lead">Halo <b><?= $_SESSION['username']; ?></b>, Anda login sebagai <span class="badge bg-primary">admin</span>. Nikmati fitur pengelolaan arsip dan data sesuai kebutuhan Anda!</p>
            <hr class="my-4">
        </div>
    </div>

    <!-- STATISTIK UTAMA -->
    <h4 class="mt-5 mb-4 text-center text-secondary animate__animated animate__fadeInUp">Statistik Data</h4>
    <div class="row text-center justify-content-center">
        <!-- Arsip Surat -->
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="admin.php?halaman=arsip_surat" class="card-link">
                <div class="card border-left-primary shadow h-100 py-4 rounded-lg card-hover">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase">Total Arsip Surat</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_arsip; ?></div>
                            </div>
                            <div class="col-auto"><i class="fas fa-folder fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <!-- Total User -->
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="admin.php?halaman=manajemen_user&role=user" class="card-link">
                <div class="card border-left-success shadow h-100 py-4 rounded-lg card-hover">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase">Total User</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_user; ?></div>
                            </div>
                            <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <!-- Total Kategori -->
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="admin.php?halaman=kategori" class="card-link">
                <div class="card border-left-warning shadow h-100 py-4 rounded-lg card-hover">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase">Total Kategori</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_kategori; ?></div>
                            </div>
                            <div class="col-auto"><i class="fas fa-tags fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- DIAGRAM STATISTIK -->
    <h4 class="mt-5 mb-3 text-center text-secondary">Diagram Statistik</h4>
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <canvas id="statistikChart"></canvas>
        </div>
    </div>
</div>

<!-- ========================= STYLE ========================= -->
<style>
body {
    background-color: #f8f9fc;
}
.card {
    transition: all 0.3s ease;
    border: none !important;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,.15) !important;
}
.card-body h5 {
    font-size: 1rem;
    color: #6c757d;
}
.card-body h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #343a40;
}
.card-link {
    text-decoration: none;
    color: inherit;
}
.border-left-primary { border-left: .25rem solid #4e73df!important; }
.border-left-success { border-left: .25rem solid #1cc88a!important; }
.border-left-warning { border-left: .25rem solid #f6c23e!important; }

/* Responsive chart */
canvas {
    max-width:100%;
}
</style>

<!-- ========================= CHART.JS SCRIPT ========================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('statistikChart').getContext('2d');
const statistikChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Arsip Surat', 'User', 'Kategori'], 
        datasets: [{
            data: [<?= $total_arsip ?>, <?= $total_user ?>, <?= $total_kategori ?>],
            backgroundColor: [
                'rgba(78, 115, 223, 0.7)',
                'rgba(28, 200, 138, 0.7)',
                'rgba(246, 194, 62, 0.7)',
            ],
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        size: 14
                    }
                }
            }
        }
    }
});
</script>
