<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

// Ambil statistik
$total_donasi = $pdo->query("SELECT SUM(amount) FROM donations")->fetchColumn();
$jumlah_donatur = $pdo->query("SELECT COUNT(DISTINCT name) FROM donations")->fetchColumn();
$jumlah_program = $pdo->query("SELECT COUNT(id) FROM programs")->fetchColumn();
?>
<!doctype html>
<html lang="id">
<head>
  <title>Admin Dasbor</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Admin Dasbor</h2>
      <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Selamat datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
      
      <div class="card-grid">
        <div class="card">
          <div class="card-content">
            <h3 class="card-title">Total Donasi Terkumpul</h3>
            <h1>Rp <?php echo number_format($total_donasi ?? 0); ?></h1>
          </div>
        </div>
        <div class="card">
          <div class="card-content">
            <h3 class="card-title">Jumlah Donatur</h3>
            <h1><?php echo $jumlah_donatur ?? 0; ?> Orang</h1>
          </div>
        </div>
        <div class="card">
          <div class="card-content">
            <h3 class="card-title">Program Aktif</h3>
            <h1><?php echo $jumlah_program ?? 0; ?> Program</h1>
          </div>
        </div>
      </div>

      <h3 class="section-title" style="margin-top: 50px; font-size: 1.8rem;">Menu Aksi</h3>
      <div class="card-grid">
        <div class="card"><div class="card-content"><a href="manage_programs.php" class="btn btn-donasi">Kelola Program</a></div></div>
        <div class="card"><div class="card-content"><a href="manage_posts.php" class="btn btn-donasi">Kelola Berita</a></div></div>
        <div class="card"><div class="card-content"><a href="manage_profile.php" class="btn btn-donasi">Edit Halaman Profil</a></div></div>
        <div class="card"><div class="card-content"><a href="manage_gallery.php" class="btn btn-donasi">Kelola Galeri</a></div></div> <div class="card"><div class="card-content"><a href="manage_laporan.php" class="btn btn-donasi">Lihat Laporan Donasi</a></div></div>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>