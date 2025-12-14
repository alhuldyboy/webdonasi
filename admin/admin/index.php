<?php
require_once __DIR__ . '/../../auth.php';
require_once __DIR__ . '/../../db.php';
require_admin();

header('Location: ../dashboard.php');
exit;
