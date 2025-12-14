<?php
// Central authentication management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if a user is currently logged in.
 * @return bool True if logged in, false otherwise.
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Checks if the logged-in user is an admin.
 * @return bool True if admin, false otherwise.
 */
function is_admin(): bool {
    return is_logged_in() && ($_SESSION['user_role'] ?? 'user') === 'admin';
}

/**
 * Requires a user to be logged in to access a page.
 * If not, redirects to the login page.
 */
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ../login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Requires a user to be an admin to access a page.
 * If not, shows an error or redirects.
 */
function require_admin(): void {
    if (!is_admin()) {
        http_response_code(403);
        echo "<h1>403 Forbidden</h1><p>Anda tidak memiliki hak akses ke halaman ini.</p>";
        exit;
    }
}