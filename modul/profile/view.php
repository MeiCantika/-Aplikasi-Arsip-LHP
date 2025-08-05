<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<div class="min-vh-100 d-flex flex-column">
  <div class="container py-4 flex-grow-1">
    <div class="profile-card mx-auto" style="max-width: 400px; background: #fff; border-radius: 12px; border: 1px solid #ddd; padding: 20px 30px; text-align: center;">
        <h2 style="color: #0d6efd; margin-bottom: 5px;">Profil Saya</h2>

        <?php
        $username = $_SESSION['username'] ?? '';
        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='" . mysqli_real_escape_string($koneksi, $username) . "'");
        $data = mysqli_fetch_assoc($query);

        if (!$data) {
            echo "<p class='text-danger'>Data profil tidak ditemukan.</p>";
        } else {
            $foto_folder = "uploads/user_profile/";
            $foto_file = $data['foto'];
            $foto_path = $foto_folder . $foto_file;
            $foto_ada = !empty($foto_file) && file_exists($foto_path);
        ?>

            <?php if ($foto_ada): ?>
                <img src="<?= htmlspecialchars($foto_path); ?>" alt="Foto Profil" class="profile-pic" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 2px solid #0d6efd; margin-bottom: 15px;" />
            <?php else: ?>
                <div class="initial-circle" style="width: 100px; height: 100px; background: #0d6efd; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 3rem; font-weight: 700; margin: 0 auto 15px;">
                    <?= strtoupper(substr($data['username'], 0, 1)); ?>
                </div>
            <?php endif; ?>

            <h2 style="color: #0d6efd; margin-bottom: 5px;"><?= htmlspecialchars($data['username']); ?></h2>
            <div class="role" style="color: #666; font-style: italic; margin-bottom: 20px; text-transform: capitalize;"><?= htmlspecialchars($data['role']); ?></div>

            <ul style="list-style: none; padding: 0; font-size: 1rem; color: #333; margin-bottom: 25px;">
                <li style="margin-bottom: 6px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="bi bi-telephone-fill"></i> <strong>No HP:</strong> <?= htmlspecialchars($data['no_hp']); ?>
                </li>
                <li style="margin-bottom: 6px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="bi bi-envelope-fill"></i> <strong>Email:</strong> <?= htmlspecialchars($data['email']); ?>
                </li>
            </ul>

            <a href="?halaman=profile&hal=edit" class="btn btn-primary" style="width: 100%; font-weight: 600; padding: 10px; font-size: 1rem;">Edit Profil</a>

        <?php } ?>
    </div>
  </div>
</div>
