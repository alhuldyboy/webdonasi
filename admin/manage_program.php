<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM programs ORDER BY title ASC");
$programs = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Kelola Program</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Kelola Program Donasi</h2>
      <a href="edit_program.php" class="btn btn-donasi" style="margin-bottom: 20px;">+ Tambah Program Baru</a>

      <table class="styled-table">
        <thead>
          <tr>
            <th>Judul Program</th>
            <th>Target (Rp)</th>
            <th>Terkumpul (Rp)</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($programs as $p): ?>
            <tr>
              <td><?php echo htmlspecialchars($p['title']); ?></td>
              <td><?php echo number_format($p['target']); ?></td>
              <td><?php echo number_format($p['collected']); ?></td>
              <td>
                <a href="edit_program.php?id=<?php echo htmlspecialchars($p['id']); ?>">Edit</a> |
                <a href="save_handler.php?action=delete_program&id=<?php echo htmlspecialchars($p['id']); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus program ini?')">Hapus</a>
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