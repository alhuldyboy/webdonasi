<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

// Try to order by 'date', fallback to 'created_at' or no order if missing
try {
  $stmt = $pdo->query("SELECT * FROM donations ORDER BY date DESC");
  $donations = $stmt->fetchAll();
} catch (PDOException $e) {
  try {
    $stmt = $pdo->query("SELECT * FROM donations ORDER BY created_at DESC");
    $donations = $stmt->fetchAll();
  } catch (PDOException $e2) {
    // final fallback: select without ordering
    $stmt = $pdo->query("SELECT * FROM donations");
    $donations = $stmt->fetchAll();
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <title>Admin - Laporan Donasi</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Laporan Semua Donasi</h2>
      <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Berikut adalah daftar semua donasi yang telah tercatat di sistem.</p>

      <table class="styled-table">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Nama Donatur</th>
            <th>Jumlah (Rp)</th>
            <th>Program</th>
            <th>Pesan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($donations)): ?>
            <tr><td colspan="5">Belum ada data donasi.</td></tr>
          <?php else: ?>
            <?php foreach ($donations as $d): 
                $dateRaw = $d['date'] ?? ($d['created_at'] ?? null);
                $dateLabel = $dateRaw ? date('d M Y, H:i', strtotime($dateRaw)) : '—';
            ?>
              <tr>
                <td><?php echo $dateLabel; ?></td>
                <td><?php echo htmlspecialchars($d['name'] ?? ''); ?></td>
                <td><?php echo number_format($d['amount'] ?? 0); ?></td>
                <td><?php echo htmlspecialchars($d['program_id'] ?? 'Umum'); ?></td>
                <td><?php echo htmlspecialchars($d['message'] ?? '-'); ?></td>
          <td>
            <?php if (!empty($d['id'])): ?>
              <a href="save_handler.php?action=delete_donation&id=<?php echo urlencode($d['id']); ?>" onclick="return confirm('Hapus donasi ini? Tindakan ini tidak bisa dibatalkan.');">Hapus</a>
            <?php endif; ?>
          </td>
          </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>