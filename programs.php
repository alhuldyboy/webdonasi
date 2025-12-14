<?php
require_once __DIR__ . '/db.php';
$stmt = $pdo->query("SELECT *, (collected/target)*100 as progress_percent FROM programs ORDER BY title ASC");
$programs = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Program Donasi - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main>
    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Semua Program Donasi</h2>
        <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Pilih program kebaikan yang ingin Anda dukung. Setiap kontribusi Anda sangat berarti.</p>
        
        <div class="card-grid">
          <?php foreach ($programs as $p): 
            // Tentukan gambar program
            $gallery_dir = __DIR__ . '/assets/uploads/programs/' . ($p['id'] ?? '');
            $gallery_images = [];
            if (is_dir($gallery_dir)) {
                $files = scandir($gallery_dir);
                foreach ($files as $f) {
                    if (in_array($f, ['.', '..'])) continue;
                    $gallery_images[] = 'assets/uploads/programs/' . $p['id'] . '/' . $f;
                }
            }
            $program_image_url = '';
            if (!empty($p['image_filename'])) {
                $program_image_url = 'assets/uploads/programs/' . htmlspecialchars($p['image_filename']);
            } elseif (!empty($gallery_images)) {
                $program_image_url = $gallery_images[0];
            } else {
                $program_image_url = 'https://via.placeholder.com/400x250';
            }
          ?>
            <div class="card" id="<?php echo htmlspecialchars($p['id']); ?>">
              <img src="<?php echo $program_image_url; ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="card-image">
              <div class="card-content">
                <h3 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h3>
                <div class="card-progress">
                  <div class="progress-bar">
                    <div class="progress-bar-inner" style="width: <?php echo round($p['progress_percent']); ?>%;"></div>
                  </div>
                  <div class="progress-info">
                    <span>Terkumpul: <strong>Rp <?php echo number_format($p['collected']); ?></strong></span>
                    <span>Target: Rp <?php echo number_format($p['target']); ?></span>
                  </div>
                </div>
                <p class="card-text"><?php echo htmlspecialchars($p['description']); ?></p>
                <?php if (!empty($gallery_images)): ?>
                  <div class="program-thumbs" style="display:flex; gap:8px; margin:10px 0; flex-wrap:wrap;">
                    <?php foreach ($gallery_images as $g): ?>
                      <img src="<?php echo $g; ?>" alt="thumb" style="width:80px; height:60px; object-fit:cover; border-radius:6px;">
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>

           <div class="card-footer">
             <a href="payment.php?program_id=<?php echo urlencode($p['id']); ?>" class="btn btn-donasi">Donasi Program Ini</a>
           </div>
              </div>
            </div>
          <?php endforeach; ?>        
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>