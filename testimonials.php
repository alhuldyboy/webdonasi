<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Ambil testimoni yang sudah disetujui dari database
$stmt = $pdo->prepare("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY date DESC");
$stmt->execute();
$testi = $stmt->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $text = trim($_POST['text'] ?? '');
    if (!empty($text)) {
        // Simpan testimoni baru ke database
        $stmt = $pdo->prepare("INSERT INTO testimonials (user_id, author, text, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$_SESSION['user_id'], $_SESSION['user_name'], $text]);
        $message = 'Terima kasih! Kisah Anda telah dikirim dan akan ditampilkan setelah disetujui admin.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kisah & Testimoni - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Kisah & Testimoni</h2>

      <div class="page-content" style="max-width: 800px;">
        <?php if (is_logged_in()): ?>
          <div class="form-container" style="margin-bottom: 2rem;">
            <h3>Bagikan Kisah Anda</h3>
            <?php if ($message): ?>
              <p class="form-success"><?php echo $message; ?></p>
            <?php endif; ?>
            <form action="testimonials.php" method="post">
              <textarea name="text" rows="4" required placeholder="Tuliskan kisah atau testimoni Anda di sini..."></textarea>
              <button type="submit" class="btn btn-donasi" style="margin-top: 1rem;">Kirim Kisah</button>
            </form>
          </div>
        <?php else: ?>
          <p style="text-align:center; margin-bottom: 2rem;"><a href="login.php">Login</a> untuk membagikan kisah Anda.</p>
        <?php endif; ?>

        <?php if (empty($testi)): ?>
          <p>Belum ada testimoni yang ditampilkan.</p>
        <?php else: ?>
          <?php foreach ($testi as $t): ?>
            <div class="testimonial-card">
              <p>"<?php echo nl2br(htmlspecialchars($t['text'])); ?>"</p>
              <footer>- <?php echo htmlspecialchars($t['author'] ?? 'Anonim'); ?></footer>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>