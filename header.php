<?php
require_once __DIR__ . '/auth.php';
// Mendefinisikan base URL untuk konsistensi link
$baseURL = '/webdonasi'; 
?>
<header class="site-header">
  <div class="container header-container">
    <div class="logo">
      <a href="<?php echo $baseURL; ?>/index.php">Tuma'ninah Yasin</a>
    </div>
    <nav class="main-nav">
      <a href="<?php echo $baseURL; ?>/index.php">Beranda</a>
      <a href="<?php echo $baseURL; ?>/profil.php">Profil</a>
      <a href="<?php echo $baseURL; ?>/programs.php">Program</a>
      <a href="<?php echo $baseURL; ?>/gallery.php">Galeri</a>
      <a href="<?php echo $baseURL; ?>/laporan.php">Laporan</a>
      
      <?php if (is_logged_in()): ?>
        <?php if(is_admin()): ?>
          <a href="<?php echo $baseURL; ?>/admin/" class="nav-user">Admin Panel</a>
        <?php endif; ?>
        <a href="<?php echo $baseURL; ?>/dashboard.php">Dasbor</a>
        <a href="<?php echo $baseURL; ?>/logout.php">Logout</a>
      <?php else: ?>
        <a href="<?php echo $baseURL; ?>/login.php">Login</a>
        <a href="<?php echo $baseURL; ?>/register.php" class="btn btn-donasi">Daftar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>