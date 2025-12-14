<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
require_login(); // Pastikan hanya user yang login bisa akses

// Ambil data donasi user ini — coba ORDER BY date, fallback ke created_at atau id jika kolom tidak ada
try {
  $stmt = $pdo->prepare("SELECT * FROM donations WHERE user_id = ? ORDER BY date DESC");
  $stmt->execute([$_SESSION['user_id']]);
  $my_donations = $stmt->fetchAll();
} catch (PDOException $e) {
  // Jika kolom date tidak ada, coba created_at
  try {
    $stmt = $pdo->prepare("SELECT * FROM donations WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $my_donations = $stmt->fetchAll();
  } catch (PDOException $e2) {
    // terakhir, fallback tanpa ORDER BY
    $stmt = $pdo->prepare("SELECT * FROM donations WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $my_donations = $stmt->fetchAll();
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dasbor Donatur - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main>
    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Dasbor Akun</h2>

        <div class="page-content">
            <h3>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
            <p>Ini adalah halaman dasbor Anda. Di sini Anda dapat melihat riwayat donasi yang telah Anda lakukan melalui akun ini.</p>
            
            <h3 style="margin-top: 2rem;">Riwayat Donasi Anda</h3>
            <?php if (empty($my_donations)): ?>
                <p>Anda belum memiliki riwayat donasi.</p>
            <?php else: ?>
                <table class="styled-table">
                <thead>
                    <tr>
                    <th>Tanggal</th>
                    <th>Jumlah (IDR)</th>
                    <th>Program</th>
                    </tr>
                </thead>
                <tbody>
          <?php foreach($my_donations as $d):
            // Determine best available timestamp
            $ts = null;
            if (!empty($d['date'])) {
              $ts = $d['date'];
            } elseif (!empty($d['created_at'])) {
              $ts = $d['created_at'];
            }
          ?>
          <tr>
            <td><?php echo $ts ? date('d M Y, H:i', strtotime($ts)) : '—'; ?></td>
            <td>Rp <?php echo number_format($d['amount'] ?? 0, 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($d['program_id'] ?? 'Umum'); ?></td>
          </tr>
          <?php endforeach; ?>
                </tbody>
                </table>
            <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>