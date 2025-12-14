<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY date DESC");
$testimonials = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <title>Admin - Kelola Testimoni</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Kelola Testimoni</h2>
       <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
        <p class="form-success" style="max-width: 800px; margin: 0 auto 20px auto;">Status testimoni berhasil diperbarui.</p>
      <?php endif; ?>

      <table class="styled-table">
        <thead>
          <tr>
            <th>Pengirim</th>
            <th style="width: 50%;">Isi Testimoni</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($testimonials)): ?>
            <tr><td colspan="4">Belum ada testimoni.</td></tr>
          <?php else: ?>
            <?php foreach ($testimonials as $t): ?>
              <tr>
                <td><?php echo htmlspecialchars($t['author']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($t['text'])); ?></td>
                <td><strong><?php echo htmlspecialchars($t['status']); ?></strong></td>
                <td>
                  <form action="save_handler.php" method="post" style="display:inline-block;">
                    <input type="hidden" name="action" value="update_testimonial">
                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                    <select name="status" onchange="this.form.submit()">
                      <option value="">Ubah Status</option>
                      <option value="approved">Setujui (Approve)</option>
                      <option value="pending">Tunda (Pending)</option>
                      <option value="delete">Hapus</option>
                    </select>
                  </form>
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