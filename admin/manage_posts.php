<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM posts ORDER BY date DESC");
$posts = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <title>Admin - Kelola Berita</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Kelola Berita & Artikel</h2>
      <a href="edit_post.php" class="btn btn-donasi" style="margin-bottom: 20px;">+ Tulis Berita Baru</a>

      <table class="styled-table">
        <thead>
          <tr>
            <th>Judul Berita</th>
            <th>Tanggal Publikasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $post): ?>
            <tr>
              <td><?php echo htmlspecialchars($post['title']); ?></td>
              <td><?php echo date('d M Y', strtotime($post['date'])); ?></td>
              <td>
                <a href="edit_post.php?id=<?php echo $post['id']; ?>">Edit</a> |
                <a href="save_handler.php?action=delete_post&id=<?php echo $post['id']; ?>" onclick="return confirm('Anda yakin ingin menghapus berita ini?')">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>