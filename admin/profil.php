<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

// Simple wrapper for compatibility with /admin/profil.php URL
header('Location: manage_profile.php');
exit;
