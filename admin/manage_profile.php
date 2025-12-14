<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$contents_stmt = $pdo->query("SELECT * FROM content WHERE id LIKE 'profil_%'");
$contents = $contents_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$page_title = "Admin - Edit Halaman Profil"; // Judul untuk header
?>
<!doctype html>
<html lang="id">
<?php include __DIR__ . '/header_admin.php'; // Menggunakan header admin baru ?>
  <main class="content-section">
    <div class="container">
      <h2 class="section-title">Edit Halaman Profil</h2>
      
      <div class="form-container" style="max-width: 900px;">
        <?php if (isset($_GET['status']) && $_GET['status'] === 'saved'): ?>
            <p class="form-success">Konten profil berhasil diperbarui!</p>
        <?php endif; ?>

        <form action="save_handler.php" method="post">
          <input type="hidden" name="action" value="save_profile">

          <label for="sejarah">Sejarah Singkat</label>
          <textarea id="sejarah" name="profil_sejarah" class="use-editor" rows="10"><?php echo htmlspecialchars($contents['profil_sejarah'] ?? ''); ?></textarea>

          <label for="visi">Visi</label>
          <textarea id="visi" name="profil_visi" class="use-editor" rows="5"><?php echo htmlspecialchars($contents['profil_visi'] ?? ''); ?></textarea>
          
          <label for="misi">Misi</label>
          <textarea id="misi" name="profil_misi" class="use-editor" rows="10"><?php echo htmlspecialchars($contents['profil_misi'] ?? ''); ?></textarea>
          
          <label for="pengurus">Struktur Pengurus</label>
          <textarea id="pengurus" name="profil_pengurus" class="use-editor" rows="10"><?php echo htmlspecialchars($contents['profil_pengurus'] ?? ''); ?></textarea>

          <button class="btn btn-donasi" type="submit">Simpan Perubahan Profil</button>
        </form>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>