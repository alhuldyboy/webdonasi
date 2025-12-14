<?php
require_once __DIR__ . '/db.php';

// Ambil data program (coba DB, fallback ke data/programs.json)
$programs = [];
try {
  $programs_stmt = $pdo->query("SELECT *, (CASE WHEN target>0 THEN (collected/target)*100 ELSE 0 END) as progress_percent FROM programs ORDER BY collected DESC LIMIT 3");
  $programs = $programs_stmt->fetchAll();
} catch (PDOException $e) {
  $programsFile = __DIR__ . '/data/programs.json';
  if (file_exists($programsFile)) {
    $programs = json_decode(file_get_contents($programsFile), true) ?: [];
    usort($programs, fn($a,$b) => ($b['collected'] ?? 0) <=> ($a['collected'] ?? 0));
    $programs = array_slice($programs, 0, 3);
    foreach ($programs as &$p) {
      $target = max(1, (int)($p['target'] ?? 0));
      $p['progress_percent'] = isset($p['collected']) ? round((($p['collected'] ?? 0) / $target) * 100) : 0;
    }
    unset($p);
  }
}

// Ambil data berita
$posts_stmt = $pdo->query("SELECT * FROM posts ORDER BY date DESC LIMIT 3");
$posts = $posts_stmt->fetchAll();
try {
  $posts_stmt = $pdo->query("SELECT * FROM posts ORDER BY date DESC LIMIT 3");
  $posts = $posts_stmt->fetchAll();
} catch (PDOException $e) {
  $postsFile = __DIR__ . '/posts/posts.json';
  if (file_exists($postsFile)) {
    $posts = json_decode(file_get_contents($postsFile), true) ?: [];
    usort($posts, fn($a,$b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    $posts = array_slice($posts, 0, 3);
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pondok Pesantren Tuma'ninah Yasin - Berbagi Kebaikan</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main>
    <?php
      // Hero image: place a file at assets/uploads/hero.jpg to customize, otherwise a placeholder is used.
      $hero_file = __DIR__ . '/assets/uploads/hero.jpg';
      $hero_image = file_exists($hero_file) ? 'assets/uploads/hero.jpg' : 'https://via.placeholder.com/1920x600';
      $hero_style = "background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('" . $hero_image . "');";
    ?>
    <section class="hero" style="<?php echo $hero_style; ?>">
      <div class="container">
        <h1>Menebar Kebaikan, Menuai Keberkahan</h1>
        <p>Setiap donasi Anda menjadi cahaya bagi para santri untuk meraih masa depan yang lebih baik. Mari bersama wujudkan harapan mereka.</p>
        <a href="programs.php" class="btn btn-donasi">Donasi Sekarang</a>
      </div>
    </section>

    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Program Unggulan</h2>
        <div class="card-grid">
          <?php foreach ($programs as $p): 
            // Tentukan gambar program
            $program_image_url = !empty($p['image_filename']) 
                               ? 'assets/uploads/programs/' . htmlspecialchars($p['image_filename']) 
                               : 'https://via.placeholder.com/400x250';
          ?>
            <div class="card">
              <img src="<?php echo $program_image_url; ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="card-image">
              <div class="card-content">
                <h3 class="card-title">
                  <a href="programs.php#<?php echo htmlspecialchars($p['id']); ?>"><?php echo htmlspecialchars($p['title']); ?></a>
                </h3>
                <div class="card-progress">
                  <div class="progress-bar">
                    <div class="progress-bar-inner" style="width: <?php echo round($p['progress_percent']); ?>%;"></div>
                  </div>
                  <div class="progress-info">
                    <span>Terkumpul: <strong>Rp <?php echo number_format($p['collected']); ?></strong></span>
                    <span><?php echo round($p['progress_percent']); ?>%</span>
                  </div>
                </div>
                <p class="card-text"><?php echo htmlspecialchars($p['description']); ?></p>
                <div class="card-footer">
                  <a href="programs.php#<?php echo htmlspecialchars($p['id']); ?>" class="btn btn-donasi">Lihat Detail</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="content-section" style="background-color: #fff;">
        <div class="container">
            <h2 class="section-title">Berita Terkini</h2>
            <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Ikuti kegiatan dan perkembangan terbaru dari pondok pesantren.</p>
            <div class="card-grid">
              <?php if (empty($posts)): ?>
                <p>Belum ada berita terbaru.</p>
              <?php else: ?>
                <?php foreach ($posts as $post): 
                  // Tentukan gambar yang akan ditampilkan
                  $image_url = !empty($post['image_filename']) 
                                ? 'assets/uploads/posts/' . htmlspecialchars($post['image_filename']) 
                                : 'https://via.placeholder.com/400x250';
                ?>
                  <div class="card">
                      <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="card-image">
                      <div class="card-content">
                          <h3 class="card-title"><a href="post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h3>
                          <p class="card-text"><?php echo htmlspecialchars(substr(strip_tags($post['content']), 0, 100)) . '...'; ?></p>
                          <div class="card-footer">
                              <a href="post.php?id=<?php echo $post['id']; ?>" class="btn-link">Baca Selengkapnya &rarr;</a>
                          </div>
                      </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
        </div>
    </section>

  </main>

  <?php include __DIR__ . '/footer.php'; // Kita akan buat footer di langkah berikutnya ?>

</body>
</html>