<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// If already logged in, redirect away
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$username = '';
$success_message = '';

if (isset($_GET['status']) && $_GET['status'] === 'registered') {
    $success_message = 'Registrasi berhasil! Silakan login.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username)) {
        $errors[] = 'Username harus diisi.';
    } else {
        // Cari user di database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $found_user = $stmt->fetch();
        
        if ($found_user && password_verify($password, $found_user['password_hash'])) {
            // Login success
            session_regenerate_id();
            $_SESSION['user_id'] = $found_user['id'];
            $_SESSION['user_name'] = $found_user['name'];
            $_SESSION['user_role'] = $found_user['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = 'Username atau password salah.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main>
    <section class="content-section">
      <div class="container">
        <h2 class="section-title">Login Donatur</h2>

        <div class="form-container">
            <?php if (!empty($success_message)): ?>
                <p class="form-success"><?php echo $success_message; ?></p>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="form-errors">
                <?php foreach ($errors as $e) echo '<p>' . htmlspecialchars($e) . '</p>'; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="post">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($username); ?>">
                
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                
                <button type="submit" class="btn btn-donasi">Login</button>
            </form>
            <p style="text-align:center; margin-top:1rem;">Belum punya akun? <a href="register.php">Daftar di sini</a>.</p>
        </div>

      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>