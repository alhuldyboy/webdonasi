<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Simple donation handler: validate and insert into database
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$amount = (int)($_POST['amount'] ?? 0);
$message = trim($_POST['message'] ?? '');
$program_id = trim($_POST['program_id'] ?? '');

$errors = [];
if ($name === '') $errors[] = 'Nama harus diisi.';
if ($amount < 1000) $errors[] = 'Nominal minimal 1000 IDR.';

if (!empty($errors)) {
    // Simple error display page
    ?>
    <!doctype html>
    <html lang="id">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title>Kesalahan - Donasi</title>
      <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
      <div class="container">
        <h1>Terjadi kesalahan</h1>
        <ul>
          <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
        </ul>
        <p><a href="index.php">Kembali</a></p>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Simpan donasi ke tabel 'donations'
$user_id = $_SESSION['user_id'] ?? null; // Dapatkan user_id jika user sedang login
$stmt = $pdo->prepare("INSERT INTO donations (user_id, name, amount, program_id, message) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$user_id, $name, $amount, $program_id, $message]);

// Update jumlah 'collected' di tabel 'programs'
if (!empty($program_id)) {
    $stmt = $pdo->prepare("UPDATE programs SET collected = collected + ? WHERE id = ?");
    $stmt->execute([$amount, $program_id]);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Terima Kasih - Donasi</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="container">
    <h1>Terima kasih, <?php echo htmlspecialchars($name); ?>!</h1>
    <p>Donasi sebesar Rp <?php echo number_format($amount,0,',','.'); ?> telah dicatat.</p>
    <p><a href="index.php">Kembali ke beranda</a></p>
  </div>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>