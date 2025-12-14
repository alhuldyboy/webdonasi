<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id = $_POST['id'] ?? $_GET['id'] ?? null;

// =======================================================
// PROGRAM HANDLER
// =======================================================
if ($action === 'save_program') {
    $original_id = $_POST['original_id'];
    $program_id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $target = $_POST['target'];
    $collected = $_POST['collected'];
    $image_filename = null;
    $upload_dir = __DIR__ . '/../assets/uploads/programs/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Ambil nama gambar yang ada jika sedang mengedit
    if (!empty($original_id)) {
        $stmt = $pdo->prepare("SELECT image_filename FROM programs WHERE id = ?");
        $stmt->execute([$original_id]);
        $image_filename = $stmt->fetchColumn();
    }

    // Cek jika ada permintaan hapus gambar
    if (isset($_POST['delete_image']) && $_POST['delete_image'] == '1' && $image_filename) {
        if (file_exists($upload_dir . $image_filename)) {
            unlink($upload_dir . $image_filename);
        }
        $image_filename = null;
    }

    // Proses file gambar baru yang diunggah
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        // Hapus gambar lama jika ada
        if ($image_filename && file_exists($upload_dir . $image_filename)) {
            unlink($upload_dir . $image_filename);
        }
        $new_filename = uniqid() . '-' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
            $image_filename = $new_filename;
        }
    }

    // --- Gallery (multiple images) handling ---
    $gallery_dir = __DIR__ . '/../assets/uploads/programs/' . $program_id . '/';
    if (!is_dir($gallery_dir)) {
        mkdir($gallery_dir, 0755, true);
    }

    // Delete selected gallery images
    if (!empty($_POST['delete_images']) && is_array($_POST['delete_images'])) {
        foreach ($_POST['delete_images'] as $del) {
            $safe = basename($del);
            $path = $gallery_dir . $safe;
            if (file_exists($path)) unlink($path);
        }
    }

    // Process multiple uploaded images (input name images[])
    if (!empty($_FILES['images']) && is_array($_FILES['images']['name'])) {
        foreach ($_FILES['images']['name'] as $idx => $origName) {
            if ($_FILES['images']['error'][$idx] !== UPLOAD_ERR_OK) continue;
            $tmp = $_FILES['images']['tmp_name'][$idx];
            $newfn = uniqid() . '-' . basename($origName);
            move_uploaded_file($tmp, $gallery_dir . $newfn);
        }
    }

    if (empty($original_id)) { // Tambah Baru
        $stmt = $pdo->prepare("INSERT INTO programs (id, title, description, image_filename, target, collected) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$program_id, $title, $description, $image_filename, $target, $collected]);
    } else { // Edit
        $stmt = $pdo->prepare("UPDATE programs SET title=?, description=?, image_filename=?, target=?, collected=? WHERE id=?");
        $stmt->execute([$title, $description, $image_filename, $target, $collected, $original_id]);
    }
    header('Location: manage_program.php'); // Arahkan ke manage_program.php
    exit;
}

if ($action === 'delete_program' && $id) {
    // Ambil nama file untuk dihapus
    $stmt = $pdo->prepare("SELECT image_filename FROM programs WHERE id = ?");
    $stmt->execute([$id]);
    $image_filename = $stmt->fetchColumn();

    if ($image_filename) {
        $file_path = __DIR__ . '/../assets/uploads/programs/' . $image_filename;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    // remove gallery folder if exists
    $gallery_folder = __DIR__ . '/../assets/uploads/programs/' . $id . '/';
    if (is_dir($gallery_folder)) {
        $files = scandir($gallery_folder);
        foreach ($files as $f) {
            if (in_array($f, ['.', '..'])) continue;
            @unlink($gallery_folder . $f);
        }
        @rmdir($gallery_folder);
    }
    $stmt = $pdo->prepare("DELETE FROM programs WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: manage_program.php'); // Arahkan ke manage_program.php
    exit;
}

if ($action === 'delete_program' && $id) {
    $stmt = $pdo->prepare("DELETE FROM programs WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: manage_programs.php');
    exit;
}

// =======================================================
// POST (BERITA) HANDLER
// =======================================================
if ($action === 'save_post') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_filename = null;
    $upload_dir = __DIR__ . '/../assets/uploads/posts/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Ambil nama gambar yang ada jika sedang mengedit
    if (!empty($id)) {
        $stmt = $pdo->prepare("SELECT image_filename FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $image_filename = $stmt->fetchColumn();
    }

    // Cek jika ada permintaan hapus gambar
    if (isset($_POST['delete_image']) && $_POST['delete_image'] == '1' && $image_filename) {
        if (file_exists($upload_dir . $image_filename)) {
            unlink($upload_dir . $image_filename);
        }
        $image_filename = null;
    }

    // Proses file gambar baru yang diunggah
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        // Hapus gambar lama jika ada
        if ($image_filename && file_exists($upload_dir . $image_filename)) {
            unlink($upload_dir . $image_filename);
        }
        $new_filename = uniqid() . '-' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
            $image_filename = $new_filename;
        }
    }
    
    if (empty($id)) { // Tulis Baru
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, image_filename, author_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $image_filename, $_SESSION['user_id']]);
    } else { // Edit
        $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, image_filename=? WHERE id=?");
        $stmt->execute([$title, $content, $image_filename, $id]);
    }
    header('Location: manage_posts.php');
    exit;
}

if ($action === 'delete_post' && $id) {
    // Ambil nama file untuk dihapus
    $stmt = $pdo->prepare("SELECT image_filename FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $image_filename = $stmt->fetchColumn();

    if ($image_filename) {
        $file_path = __DIR__ . '/../assets/uploads/posts/' . $image_filename;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: manage_posts.php');
    exit;
}

// =======================================================
// PROFILE (CONTENT) HANDLER
// =======================================================
if ($action === 'save_profile') {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO content (id, content_value) VALUES (:id, :value) ON DUPLICATE KEY UPDATE content_value = :value_update");
        
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'profil_') === 0) {
                // Use a separate placeholder name for the UPDATE clause to avoid drivers
                // that don't allow the same named parameter to appear multiple times.
                $stmt->execute(['id' => $key, 'value' => $value, 'value_update' => $value]);
            }
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    header('Location: manage_profile.php?status=saved');
    exit;
}

// =======================================================
// TESTIMONIAL HANDLER (INI BAGIAN YANG DIPERBAIKI)
// =======================================================
if ($action === 'update_testimonial') {
    $status = $_POST['status']; 
    
    if ($status === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = :id");
        $stmt->execute(['id' => $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE testimonials SET status = :status WHERE id = :id");
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
    
    header('Location: manage_testimonials.php?status=updated');
    exit;
}

// =======================================================
// GALLERY HANDLER
// =======================================================
if ($action === 'upload_gallery_image') {
    $upload_dir = __DIR__ . '/../assets/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $image = $_FILES['image'];
    $caption = $_POST['caption'] ?? '';
    
    if ($image['error'] === 0) {
        $filename = uniqid() . '-' . basename($image['name']);
        $target_file = $upload_dir . $filename;
        
        if (move_uploaded_file($image['tmp_name'], $target_file)) {
            $stmt = $pdo->prepare("INSERT INTO gallery (filename, caption) VALUES (?, ?)");
            $stmt->execute([$filename, $caption]);
        }
    }
    header('Location: manage_gallery.php');
    exit;
}

// =======================================================
// HOME PAGE HANDLER (Hero text + image)
// =======================================================
if ($action === 'save_home') {
    // Save hero title and subtitle into content table
    $home_title = $_POST['home_hero_title'] ?? '';
    $home_subtitle = $_POST['home_hero_subtitle'] ?? '';

    // Image handling
    $upload_dir = __DIR__ . '/../assets/uploads/hero/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    // Get existing hero image filename
    $existing = null;
    $stmt = $pdo->prepare("SELECT content_value FROM content WHERE id = 'home_hero_image'");
    $stmt->execute();
    $existing = $stmt->fetchColumn();

    // Delete image if requested
    if (isset($_POST['delete_hero_image']) && $_POST['delete_hero_image'] == '1' && $existing) {
        if (file_exists($upload_dir . $existing)) unlink($upload_dir . $existing);
        $existing = null;
    }

    // Upload new image if provided
    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === 0) {
        if ($existing && file_exists($upload_dir . $existing)) unlink($upload_dir . $existing);
        $new_filename = uniqid() . '-' . basename($_FILES['hero_image']['name']);
        if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_dir . $new_filename)) {
            $existing = $new_filename;
        }
    }

    // Save content values using ON DUPLICATE KEY UPDATE
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO content (id, content_value) VALUES (:id, :value) ON DUPLICATE KEY UPDATE content_value = :value_update");
        $stmt->execute(['id' => 'home_hero_title', 'value' => $home_title, 'value_update' => $home_title]);
        $stmt->execute(['id' => 'home_hero_subtitle', 'value' => $home_subtitle, 'value_update' => $home_subtitle]);
        $stmt->execute(['id' => 'home_hero_image', 'value' => $existing, 'value_update' => $existing]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

    header('Location: manage_home.php?status=saved');
    exit;
}

if ($action === 'delete_gallery_image' && $id) {
    $stmt = $pdo->prepare("SELECT filename FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $filename = $stmt->fetchColumn();
    
    if ($filename) {
        $file_path = __DIR__ . '/../assets/uploads/' . $filename;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
    }
    header('Location: manage_gallery.php');
    exit;
}

// =======================================================
// DELETE DONATION (admin)
// =======================================================
if ($action === 'delete_donation' && $id) {
    // Get donation info first
    $stmt = $pdo->prepare("SELECT amount, program_id FROM donations WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $amount = (int)($row['amount'] ?? 0);
        $program_id = $row['program_id'] ?? null;

        // Delete donation
        $del = $pdo->prepare("DELETE FROM donations WHERE id = ?");
        $del->execute([$id]);

        // Decrement program collected if applicable and column exists
        if (!empty($program_id) && $amount > 0) {
            try {
                $up = $pdo->prepare("UPDATE programs SET collected = GREATEST(0, collected - ?) WHERE id = ?");
                $up->execute([$amount, $program_id]);
            } catch (PDOException $e) {
                // ignore if programs table/column doesn't exist
            }
        }
    }

    header('Location: manage_laporan.php');
    exit;
}


// Redirect jika tidak ada aksi yang cocok
header('Location: index.php?status=unknown_action');
exit;