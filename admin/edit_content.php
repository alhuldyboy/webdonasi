<?php
require_once __DIR__ . '/../auth.php';
require_admin();

$page = $_GET['page'] ?? '';
$allowed_pages = ['profil', 'contact'];
if (!in_array($page, $allowed_pages)) {
    header('Location: index.php');
    exit;
}

$contentFile = __DIR__ . "/../data/{$page}_content.html";
$content = '';
if (file_exists($contentFile)) {
    $content = file_get_contents($contentFile);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Halaman <?php echo ucfirst($page); ?></title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="container">
    <h2>Edit Halaman <?php echo ucfirst($page); ?></h2>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'saved'): ?>
      <p class="form-success">Perubahan telah disimpan!</p>
    <?php endif; ?>
    <form action="save_handler.php" method="post">
      <input type="hidden" name="action" value="save_content">
      <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">
      <textarea name="content" rows="20" style="width:100%;"><?php echo htmlspecialchars($content); ?></textarea>
      <br><br>
      <button type="submit" class="btn-primary">Simpan Perubahan</button>
    </form>
  </main>
</body>
</html>