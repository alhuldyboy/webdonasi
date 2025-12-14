<?php
require_once __DIR__ . '/db.php';
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
$images = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Galeri - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Galeri Kegiatan</h2>
      <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Dokumentasi kegiatan belajar, mengaji, dan acara di lingkungan pondok pesantren.</p>
      
      <div class="gallery-grid">
        <?php if (empty($images)): ?>
          <p>Belum ada foto di galeri.</p>
        <?php else: ?>
          <?php foreach ($images as $img): ?>
            <div class="gallery-item">
              <img src="assets/uploads/<?php echo htmlspecialchars($img['filename']); ?>" alt="<?php echo htmlspecialchars($img['caption']); ?>">
              <div class="caption"><?php echo htmlspecialchars($img['caption']); ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>