<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
} else {
    // Require POST for logout to prevent logout CSRF
    redirect(is_admin() ? 'admin/dashboard.php' : (is_logged_in() ? 'user/dashboard.php' : 'index.php'));
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}

session_destroy();

session_start();
set_flash('success', 'You have been securely logged out.');
redirect('index.php?auth=login');
