<?php
$message_status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message_body = trim($_POST['message'] ?? '');
    
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message_body)) {
        $to = 'admin@example.com'; // GANTI DENGAN EMAIL ADMIN ANDA
        $headers = "From: " . $name . " <" . $email . ">\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-type: text/plain; charset=UTF-8\r\n";
        
        // PENTING: Fungsi mail() memerlukan konfigurasi server (SMTP) di php.ini.
        // Di localhost XAMPP, ini mungkin tidak akan berfungsi tanpa konfigurasi.
        // Kode ini disediakan sebagai struktur yang benar.
        if (mail($to, $subject, $message_body, $headers)) {
            $message_status = 'success';
        } else {
            // Di localhost, kemungkinan besar akan selalu gagal.
            $message_status = 'error';
        }
    } else {
        $message_status = 'error';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kontak - Pondok Pesantren Tuma'ninah Yasin</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Hubungi Kami</h2>
      <p style="text-align:center; margin-top:-30px; margin-bottom: 40px;">Kami senang mendengar dari Anda. Silakan gunakan formulir di bawah ini.</p>

      <div class="form-container">
          <?php if ($message_status === 'success'): ?>
            <p class="form-success">Terima kasih! Pesan Anda telah terkirim.</p>
          <?php elseif ($message_status === 'error'): ?>
            <p class="form-errors">Maaf, terjadi kesalahan saat mengirim pesan. Pastikan semua kolom terisi.</p>
          <?php endif; ?>
          
          <form action="contact.php" method="post">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="subject">Subjek</label>
            <input type="text" id="subject" name="subject" required>
            <label for="message">Pesan Anda</label>
            <textarea id="message" name="message" rows="6" required></textarea>
            <button class="btn btn-donasi" type="submit">Kirim Pesan</button>
          </form>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>