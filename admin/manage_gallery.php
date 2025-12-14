<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
$images = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <title>Admin - Kelola Galeri</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Kelola Galeri</h2>
      
      <div class="form-container" style="margin-bottom: 2rem;">
        <h3>Unggah Gambar Baru</h3>
        <form action="save_handler.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="upload_gallery_image">
          <label for="image">Pilih File Gambar (JPG, PNG, GIF)</label>
          <input type="file" id="image" name="image" accept="image/*" required>
          <label for="caption">Keterangan (Caption)</label>
          <input type="text" id="caption" name="caption" placeholder="Contoh: Kegiatan Belajar Santri">
          <button type="submit" class="btn btn-donasi" style="margin-top: 1rem;">Unggah</button>
        </form>
      </div>

      <h3>Gambar yang Sudah Diunggah</h3>
      <div class="gallery-grid">
        <?php foreach ($images as $img): ?>
          <div class="gallery-item">
            <img src="../assets/uploads/<?php echo htmlspecialchars($img['filename']); ?>" alt="<?php echo htmlspecialchars($img['caption']); ?>">
            <div class="caption">
              <?php echo htmlspecialchars($img['caption']); ?>
              <a href="save_handler.php?action=delete_gallery_image&id=<?php echo $img['id']; ?>" style="color:red; float:right;" onclick="return confirm('Yakin hapus gambar ini?')">Hapus</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>