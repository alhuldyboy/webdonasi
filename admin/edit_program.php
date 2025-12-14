<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$program_id = $_GET['id'] ?? null;
$program = null;
$is_editing = false;

if ($program_id) {
    $is_editing = true;
    $stmt = $pdo->prepare("SELECT * FROM programs WHERE id = ?");
    $stmt->execute([$program_id]);
    $program = $stmt->fetch();
    if (!$program) {
        header('Location: manage_programs.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Admin - <?php echo $is_editing ? 'Edit' : 'Tambah'; ?> Program</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title"><?php echo $is_editing ? 'Edit' : 'Tambah'; ?> Program Donasi</h2>

      <div class="form-container">
        <form action="save_handler.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="save_program">
          <input type="hidden" name="original_id" value="<?php echo htmlspecialchars($program['id'] ?? ''); ?>">

          <label for="id">ID Program (unik, tanpa spasi, cth: prog_wakaf_quran)</label>
          <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($program['id'] ?? ''); ?>" <?php if($is_editing) echo 'readonly'; ?> required>

          <label for="title">Judul Program</label>
          <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($program['title'] ?? ''); ?>" required>
          
          <label for="image">Gambar Program Utama (opsional)</label>
          <?php if ($is_editing && !empty($program['image_filename'])): ?>
            <p>Gambar utama saat ini:</p>
            <img src="../assets/uploads/programs/<?php echo htmlspecialchars($program['image_filename']); ?>" alt="Gambar program" style="max-width: 200px; margin-bottom: 10px;">
            <br>
            <label><input type="checkbox" name="delete_image" value="1"> Hapus gambar utama saat ini</label>
          <?php endif; ?>
          <input type="file" id="image" name="image" accept="image/*">
          <p style="font-size: 0.8em; color: #666;">Unggah gambar utama untuk program.</p>

          <hr>
          <label>Galeri Gambar Program (unggah beberapa untuk galeri)</label>
          <?php
            $gallery_dir = __DIR__ . '/../assets/uploads/programs/' . ($program['id'] ?? '');
            $existing_gallery = [];
            if ($is_editing && is_dir($gallery_dir)) {
                $files = scandir($gallery_dir);
                foreach ($files as $f) {
                    if (in_array($f, ['.', '..'])) continue;
                    $existing_gallery[] = $f;
                }
            }
          ?>
          <?php if (!empty($existing_gallery)): ?>
            <p>Gambar galeri saat ini:</p>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
              <?php foreach ($existing_gallery as $g): ?>
                <div style="text-align:center;">
                  <img src="../assets/uploads/programs/<?php echo htmlspecialchars($program['id']); ?>/<?php echo htmlspecialchars($g); ?>" style="max-width:120px; display:block; margin-bottom:4px;">
                  <label><input type="checkbox" name="delete_images[]" value="<?php echo htmlspecialchars($g); ?>"> Hapus</label>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <input type="file" name="images[]" multiple accept="image/*">
          <p style="font-size: 0.8em; color: #666;">Unggah satu atau beberapa gambar untuk galeri program. Gambar disimpan di folder per-program.</p>

          <label for="description" style="margin-top: 1rem;">Deskripsi</label>
          <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($program['description'] ?? ''); ?></textarea>

          <label for="target">Target Donasi (Rp)</label>
          <input type="number" id="target" name="target" value="<?php echo htmlspecialchars($program['target'] ?? '0'); ?>" required>

          <label for="collected">Sudah Terkumpul (Rp)</label>
          <input type="number" id="collected" name="collected" value="<?php echo htmlspecialchars($program['collected'] ?? '0'); ?>" required>
          
          <button class="btn btn-donasi" type="submit">Simpan Program</button>
        </form>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>