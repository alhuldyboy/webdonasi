<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

// Load existing content values from 'content' table
$contents = [];
$stmt = $pdo->query("SELECT id, content_value FROM content WHERE id LIKE 'home_%'");
foreach ($stmt->fetchAll() as $row) {
    $contents[$row['id']] = $row['content_value'];
}

$hero_title = $contents['home_hero_title'] ?? '';
$hero_subtitle = $contents['home_hero_subtitle'] ?? '';
$hero_image = $contents['home_hero_image'] ?? '';

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Home - Admin</title>
  <link rel="stylesheet" href="/webdonasi/assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header_admin.php'; ?>
  <main>
    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Edit Halaman Beranda</h2>

        <form method="post" action="save_handler.php?action=save_home" enctype="multipart/form-data">
          <div class="form-group">
            <label>Judul Hero</label>
            <input type="text" name="home_hero_title" value="<?php echo htmlspecialchars($hero_title); ?>">
          </div>
          <div class="form-group">
            <label>Subjudul Hero</label>
            <textarea name="home_hero_subtitle"><?php echo htmlspecialchars($hero_subtitle); ?></textarea>
          </div>
          <div class="form-group">
            <label>Gambar Hero (upload untuk mengganti)</label>
            <?php if ($hero_image): ?>
              <div style="margin-bottom:10px;"><img src="/webdonasi/assets/uploads/hero/<?php echo htmlspecialchars($hero_image); ?>" style="max-width:300px; height:auto;"></div>
              <label><input type="checkbox" name="delete_hero_image" value="1"> Hapus gambar hero</label>
            <?php endif; ?>
            <input type="file" name="hero_image">
          </div>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan</button>
          </div>
        </form>

      </div>
    </section>
  </main>
  <?php include __DIR__ . '/footer_admin.php'; ?>
</body>
</html>
