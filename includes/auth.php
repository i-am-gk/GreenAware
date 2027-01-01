<?php
declare(strict_types=1);

/**
 * GreenAware — Authentication, RBAC, CSRF, Escaping & Flash Helpers
 */

require_once __DIR__ . '/../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL === '' ? '/' : BASE_URL . '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $isHttps,
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

/**
 * Escape output for safe HTML rendering (XSS prevention).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirect cleanly using the dynamic BASE_URL helper.
 */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Session Flash Messages (Post/Redirect/Get pattern).
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * CSRF Token Helpers.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $expected  = $_SESSION['csrf_token'] ?? '';
    if (!is_string($submitted) || !is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        exit('Invalid or expired security token (CSRF). Please go back, refresh, and try again.');
    }
}

/**
 * Current User Session Accessors.
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['role'] ?? 'user') === 'admin');
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function current_user_name(): string
{
    return (string) ($_SESSION['full_name'] ?? 'Guest');
}

function current_user_email(): string
{
    return (string) ($_SESSION['email'] ?? '');
}

function current_user_role(): string
{
    return (string) ($_SESSION['role'] ?? 'user');
}

/**
 * Route Guards.
 */
function require_login(bool $asJson = false): void
{
    if (!is_logged_in()) {
        if ($asJson) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Authentication required.']);
            exit;
        }
        set_flash('error', 'Please log in to continue.');
        redirect('index.php?auth=login');
    }
}

function require_admin(bool $asJson = false): void
{
    require_login($asJson);
    if (!is_admin()) {
        if ($asJson) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Administrator privileges required.']);
            exit;
        }
        set_flash('error', 'Access denied. Administrator privileges are required.');
        redirect('user/dashboard.php');
    }
}
