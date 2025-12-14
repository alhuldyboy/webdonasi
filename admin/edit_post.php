<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$post_id = $_GET['id'] ?? null;
$post = null;
$is_editing = false;

if ($post_id) {
    $is_editing = true;
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();
    if (!$post) {
        header('Location: manage_posts.php');
        exit;
    }
}
$page_title = $is_editing ? 'Admin - Edit Berita' : 'Admin - Tulis Berita';
?>
<!doctype html>
<html lang="id">
<?php include __DIR__ . '/header_admin.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title"><?php echo $is_editing ? 'Edit' : 'Tulis'; ?> Berita</h2>

      <div class="form-container" style="max-width: 900px;">
        <form action="save_handler.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="save_post">
          <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id'] ?? ''); ?>">

          <label for="title">Judul Berita</label>
          <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>" required>
          
          <label for="image">Gambar Utama Berita (opsional)</label>
          <?php if ($is_editing && !empty($post['image_filename'])): ?>
            <p>Gambar saat ini:</p>
            <img src="../assets/uploads/posts/<?php echo htmlspecialchars($post['image_filename']); ?>" alt="Gambar saat ini" style="max-width: 200px; margin-bottom: 10px;">
            <br>
            <label><input type="checkbox" name="delete_image" value="1"> Hapus gambar saat ini</label>
          <?php endif; ?>
          <input type="file" id="image" name="image" accept="image/*">
          <p style="font-size: 0.8em; color: #666;">Unggah gambar baru untuk mengganti gambar saat ini.</p>
          
          <label for="content" style="margin-top: 1rem;">Isi Berita</label>
          <textarea id="content" name="content" class="use-editor" rows="20"><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
          
          <button class="btn btn-donasi" type="submit">Simpan & Publikasikan</button>
        </form>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>