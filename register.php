<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// If already logged in, redirect to dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$name = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validation
    if (empty($name)) $errors[] = 'Nama harus diisi.';
    if (empty($username)) $errors[] = 'Username harus diisi.';
    if (preg_match('/[^a-zA-Z0-9_]/', $username)) $errors[] = 'Username hanya boleh berisi huruf, angka, dan underscore (_).';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $password_confirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        // Cek username di database
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username sudah terdaftar.';
        }
    }
    
    if (empty($errors)) {
        // Masukkan user baru ke database
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, username, password_hash, role) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$name, $username, $password_hash]);
        
        header('Location: login.php?status=registered');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registrasi Akun - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main>
    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Registrasi Akun Baru</h2>

        <div class="form-container">
            <?php if (!empty($errors)): ?>
                <div class="form-errors">
                <?php foreach ($errors as $e) echo '<p>' . htmlspecialchars($e) . '</p>'; ?>
                </div>
            <?php endif; ?>
            
            <form action="register.php" method="post">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($name); ?>">

                <label for="username">Username</label>
                <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($username); ?>">
                
                <label for="password">Password (minimal 6 karakter)</label>
                <input type="password" id="password" name="password" required>
                
                <label for="password_confirm">Konfirmasi Password</label>
                <input type="password" id="password_confirm" name="password_confirm" required>

                <button type="submit" class="btn btn-donasi">Daftar</button>
            </form>
            <p style="text-align:center; margin-top:1rem;">Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
        </div>

      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>