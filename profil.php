<?php 
require_once __DIR__ . '/auth.php'; 
require_once __DIR__ . '/db.php'; 

$contents_stmt = $pdo->query("SELECT * FROM content WHERE id LIKE 'profil_%'");
$contents = $contents_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Profil Pesantren</h2>
      
      <div class="page-content">
          <?php if (is_admin()): ?>
            <a href="admin/manage_profile.php" class="btn btn-donasi" style="float:right; margin-bottom:1rem;">Edit Halaman Ini</a>
          <?php endif; ?>
      
          <h3>Sejarah Singkat</h3>
          <div><?php echo $contents['profil_sejarah'] ?? '<p>Konten belum diisi.</p>'; ?></div>

          <h3>Visi</h3>
          <div><?php echo $contents['profil_visi'] ?? '<p>Konten belum diisi.</p>'; ?></div>

          <h3>Misi</h3>
          <div><?php echo $contents['profil_misi'] ?? '<p>Konten belum diisi.</p>'; ?></div>

          <h3>Struktur Pengurus</h3>
          <div><?php echo $contents['profil_pengurus'] ?? '<p>Konten belum diisi.</p>'; ?></div>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>