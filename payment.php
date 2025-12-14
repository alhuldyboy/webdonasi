<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// (WhatsApp notify removed) Configuration for WhatsApp was removed per request

$program_id = trim($_GET['program_id'] ?? '');
$program = null;
if ($program_id !== '') {
    $stmt = $pdo->prepare("SELECT * FROM programs WHERE id = ?");
    $stmt->execute([$program_id]);
    $program = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Wrap POST processing in try/catch to log failures and show a friendly message instead of a blank/429 page
  try {
    $name = trim($_POST['name'] ?? '');
    $amount = (int)($_POST['amount'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    $program_id = trim($_POST['program_id'] ?? '');

    $errors = [];
    if ($name === '') $errors[] = 'Nama harus diisi.';
    if ($amount < 1000) $errors[] = 'Nominal minimal 1000 IDR.';

    if (empty($errors)) {
      $user_id = $_SESSION['user_id'] ?? null;
    try {
    // Try to insert donation and update program collected atomically when possible
    if ($pdo->getAttribute(PDO::ATTR_AUTOCOMMIT) === 0 || $pdo->inTransaction()) {
      // already in transaction — just insert
      $stmt = $pdo->prepare("INSERT INTO donations (user_id, name, amount, program_id, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
      $stmt->execute([$user_id, $name, $amount, $program_id, $message]);
      $donation_id = $pdo->lastInsertId();
    } else {
      // start transaction to ensure donation + program update are atomic
      $pdo->beginTransaction();
      $stmt = $pdo->prepare("INSERT INTO donations (user_id, name, amount, program_id, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
      $stmt->execute([$user_id, $name, $amount, $program_id, $message]);
      $donation_id = $pdo->lastInsertId();
      // Update program collected if program provided
      if (!empty($program_id)) {
        try {
          $up = $pdo->prepare("UPDATE programs SET collected = collected + ? WHERE id = ?");
          $up->execute([$amount, $program_id]);
        } catch (PDOException $eup) {
          // If update fails, roll back to avoid inconsistent state
          $pdo->rollBack();
          throw $eup;
        }
      }
      $pdo->commit();
    }
    } catch (PDOException $e) {
        // If donations table doesn't have 'status' or 'created_at', fall back to a simpler insert
        if ($e->getCode() === '42S22' || stripos($e->getMessage(), 'Unknown column') !== false) {
      $stmt = $pdo->prepare("INSERT INTO donations (user_id, name, amount, program_id, message) VALUES (?, ?, ?, ?, ?)");
      $stmt->execute([$user_id, $name, $amount, $program_id, $message]);
      $donation_id = $pdo->lastInsertId();
      // Try updating program collected, ignore if programs table/column missing
      if (!empty($program_id)) {
        try {
          $up = $pdo->prepare("UPDATE programs SET collected = collected + ? WHERE id = ?");
          $up->execute([$amount, $program_id]);
        } catch (PDOException $eup) {
          // ignore update errors when schema differs
        }
      }
        } else {
          // rethrow other DB errors
          throw $e;
        }
      }

      // Show the bank transfer instructions and WhatsApp notify link
      $bank_accounts = [
        ['bank' => 'BCA', 'account' => '1234567890', 'name' => 'Yayasan Tuma\'ninah Yasin'],
        ['bank' => 'BNI', 'account' => '0987654321', 'name' => 'Yayasan Tuma\'ninah Yasin'],
      ];

      ?>
        <!doctype html>
        <html lang="id">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width,initial-scale=1">
          <title>Instruksi Pembayaran - Donasi</title>
          <link rel="stylesheet" href="assets/css/styles.css">
        </head>
        <body>
          <?php include __DIR__ . '/header.php'; ?>
          <main>
            <section class="content-section">
              <div class="container">
                <h2>Terima kasih, <?php echo htmlspecialchars($name); ?>!</h2>
                <p>Donasi Anda dicatat dengan ID <strong><?php echo htmlspecialchars($donation_id); ?></strong> dan berstatus <strong>pending</strong>. Silakan transfer sesuai instruksi bank berikut:</p>

                <div class="bank-list">
                  <?php foreach ($bank_accounts as $b): ?>
                    <div class="bank-item">
                      <strong><?php echo htmlspecialchars($b['bank']); ?></strong><br>
                      Rekening: <?php echo htmlspecialchars($b['account']); ?><br>
                      Atas Nama: <?php echo htmlspecialchars($b['name']); ?>
                    </div>
                  <?php endforeach; ?>
                </div>

                <p>Setelah mentransfer, silakan simpan bukti transfer dan hubungi admin jika Anda membutuhkan verifikasi.</p>

                <p><a href="index.php">Kembali ke beranda</a></p>
              </div>
            </section>
          </main>
          <?php include __DIR__ . '/footer.php'; ?>
        </body>
        </html>
            <?php
            exit;
        }
    } catch (Throwable $err) {
        // Ensure logs directory exists and write a timestamped error
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . '/payment_errors.log';
  $message = date('[Y-m-d H:i:s] ') . (string)$err->getMessage() . "\n" . $err->getTraceAsString() . "\n";
  @file_put_contents($logFile, $message, FILE_APPEND | LOCK_EX);
  // Also write to PHP error log to surface errors in Apache/PHP logs
  error_log("[payment.php] " . $message);

        // Return a friendly error page with a reference to the log file
        http_response_code(500);
        ?>
        <!doctype html>
        <html lang="id">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width,initial-scale=1">
          <title>Terjadi Kesalahan</title>
          <link rel="stylesheet" href="assets/css/styles.css">
        </head>
        <body>
          <?php include __DIR__ . '/header.php'; ?>
          <main>
            <section class="content-section">
              <div class="container">
                <h2>Halaman ini tidak berfungsi</h2>
                <p>Maaf, terjadi kesalahan saat memproses donasi Anda. Silakan coba lagi sebentar atau hubungi pemilik situs.</p>
                <p>Log error ditulis ke: <code><?php echo htmlspecialchars($logFile); ?></code></p>
                <p><a href="index.php">Kembali ke beranda</a></p>
              </div>
            </section>
          </main>
          <?php include __DIR__ . '/footer.php'; ?>
        </body>
        </html>
        <?php
        exit;
    }
}

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Donasi - Pembayaran</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main>
    <section class="content-section">
      <div class="container">
        <h2>Donasi untuk: <?php echo $program ? htmlspecialchars($program['title']) : 'Umum'; ?></h2>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul>
              <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="payment.php">
          <input type="hidden" name="program_id" value="<?php echo htmlspecialchars($program_id); ?>">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" required>
          </div>
          <div class="form-group">
            <label>Jumlah (IDR)</label>
            <input type="number" name="amount" min="1000" required>
          </div>
          <div class="form-group">
            <label>Pesan (opsional)</label>
            <textarea name="message"></textarea>
          </div>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Lanjutkan ke Pembayaran</button>
          </div>
        </form>

      </div>
    </section>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
