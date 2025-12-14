<?php
require_once __DIR__ . '/db.php';

$totalDonations = 0;
$donationCount = 0;
$programs = [];
$recentDonations = [];
$monthly = [];
$dbError = null;

try {
    // total and count
    $stmt = $pdo->query("SELECT COUNT(*) as cnt, COALESCE(SUM(amount),0) as total FROM donations");
    $r = $stmt->fetch();
    $donationCount = (int)($r['cnt'] ?? 0);
    $totalDonations = (int)($r['total'] ?? 0);

    // programs progress
    $pstmt = $pdo->query("SELECT id, title, target, collected FROM programs ORDER BY title ASC");
    $programs = $pstmt->fetchAll();

    // recent donations (try date then created_at)
    try {
        $dstmt = $pdo->query("SELECT name, amount, program_id, date FROM donations ORDER BY date DESC LIMIT 20");
        $recentDonations = $dstmt->fetchAll();
    } catch (PDOException $e) {
        $dstmt = $pdo->query("SELECT name, amount, program_id, created_at as date FROM donations ORDER BY created_at DESC LIMIT 20");
        $recentDonations = $dstmt->fetchAll();
    }

    // monthly aggregation (year/month)
    try {
        $mstmt = $pdo->query("SELECT YEAR(date) as y, MONTH(date) as m, SUM(amount) as total FROM donations GROUP BY y,m ORDER BY y DESC, m DESC LIMIT 12");
        $monthly = $mstmt->fetchAll();
    } catch (PDOException $e) {
        // fallback to created_at
        try {
            $mstmt = $pdo->query("SELECT YEAR(created_at) as y, MONTH(created_at) as m, SUM(amount) as total FROM donations GROUP BY y,m ORDER BY y DESC, m DESC LIMIT 12");
            $monthly = $mstmt->fetchAll();
        } catch (PDOException $e2) {
            $monthly = [];
        }
    }

} catch (PDOException $e) {
    $dbError = $e->getMessage();
    // leave arrays empty and show friendly message later
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Laporan & Transparansi - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <style>
    .small-muted { color: #666; font-size: 0.9rem; }
  </style>
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main>
    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Laporan & Transparansi</h2>
        <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Kami berkomitmen untuk menjaga amanah Anda dengan menyajikan laporan donasi secara transparan.</p>

        <?php if ($dbError): ?>
          <div class="page-content">
            <h3>Error koneksi database</h3>
            <p class="small-muted">Tidak dapat memuat data laporan dari database. Pesan: <?php echo htmlspecialchars($dbError); ?></p>
            <p>Menampilkan contoh data statis sementara.</p>
          </div>
        <?php endif; ?>

        <div class="page-content">
          <h3>Ringkasan Donasi</h3>
          <p>Total Donasi: <strong>Rp <?php echo number_format($totalDonations, 0, ',', '.'); ?></strong> dari <strong><?php echo $donationCount; ?></strong> transaksi</p>

          <h4 style="margin-top:1rem;">Per Program</h4>
          <table class="styled-table">
            <thead>
              <tr><th>Program</th><th>Target (Rp)</th><th>Terkumpul (Rp)</th><th>Progress</th></tr>
            </thead>
            <tbody>
              <?php if (empty($programs)): ?>
                <tr><td colspan="4">Belum ada data program.</td></tr>
              <?php else: ?>
                <?php foreach ($programs as $pp): 
                  $target = max(1, (int)($pp['target'] ?? 0));
                  $col = (int)($pp['collected'] ?? 0);
                  $pct = round(($col / $target) * 100);
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($pp['title'] ?? $pp['id']); ?></td>
                    <td>Rp <?php echo number_format($target,0,',','.'); ?></td>
                    <td>Rp <?php echo number_format($col,0,',','.'); ?></td>
                    <td><?php echo $pct; ?>%</td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

          <h4 style="margin-top:1.5rem;">Ringkasan Bulanan (12 bulan terakhir)</h4>
          <table class="styled-table">
            <thead><tr><th>Periode</th><th>Total Donasi (Rp)</th></tr></thead>
            <tbody>
              <?php if (empty($monthly)): ?>
                <tr><td colspan="2">Belum ada data bulanan.</td></tr>
              <?php else: ?>
                <?php foreach ($monthly as $m): 
                  $ym = sprintf('%04d-%02d', $m['y'], $m['m']);
                  $label = date('F Y', strtotime($ym . '-01'));
                ?>
                  <tr><td><?php echo $label; ?></td><td>Rp <?php echo number_format($m['total'] ?? 0,0,',','.'); ?></td></tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

          <h4 style="margin-top:1.5rem;">Donasi Terbaru</h4>
          <table class="styled-table">
            <thead><tr><th>Tanggal</th><th>Nama</th><th>Jumlah</th><th>Program</th></tr></thead>
            <tbody>
              <?php if (empty($recentDonations)): ?>
                <tr><td colspan="4">Belum ada donasi terbaru.</td></tr>
              <?php else: ?>
                <?php foreach ($recentDonations as $d): 
                  $dateRaw = $d['date'] ?? null;
                  $dateLabel = $dateRaw ? date('d M Y H:i', strtotime($dateRaw)) : '—';
                ?>
                  <tr>
                    <td><?php echo $dateLabel; ?></td>
                    <td><?php echo htmlspecialchars($d['name'] ?? ''); ?></td>
                    <td>Rp <?php echo number_format($d['amount'] ?? 0,0,',','.'); ?></td>
                    <td><?php echo htmlspecialchars($d['program_id'] ?? 'Umum'); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

        </div>

      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>