<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_admin();

// Compatibility wrapper
header('Location: manage_programs.php');
exit;
