<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    // Jika post tidak ditemukan, kembali ke halaman utama
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($post['title']); ?> - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main class="content-section">
    <div class="container">
      <div class="<div class="page-content">
        <?php if (!empty($post['image_filename'])): ?>
            <img src="assets/uploads/posts/<?php echo htmlspecialchars($post['image_filename']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" style="width:100%; height:auto; border-radius:8px; margin-bottom:20px;">
        <?php endif; ?>
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <p><em>Dipublikasikan pada: <?php echo date('d F Y', strtotime($post['date'])); ?></em></p>
        <hr style="margin: 20px 0;">
        
        <div class="post-content">
          <?php echo $post['content']; // Tampilkan konten HTML langsung ?>
        </div>
      </div>">
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <p><em>Dipublikasikan pada: <?php echo date('d F Y', strtotime($post['date'])); ?></em></p>
        <hr style="margin: 20px 0;">
        
        <div class="post-content">
          <?php echo $post['content']; // Tampilkan konten HTML langsung ?>
        </div>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>