<?php
declare(strict_types=1);

/**
 * GreenAware — Application Configuration & Dynamic Path Helpers
 *
 * Automatically computes BASE_URL so the application runs identically under
 * XAMPP (e.g. /GreenAware), PHP built-in server (/), or Docker Apache (/).
 */

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

/**
 * Load key=value pairs from project root .env if present (without overwriting real env vars).
 */
if (!function_exists('ga_load_env')) {
    function ga_load_env(string $envFile): void
    {
        if (!is_file($envFile) || !is_readable($envFile)) {
            return;
        }
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $trimmed[0] === '#') {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $pos));
            $val = trim(substr($trimmed, $pos + 1));
            if ($key === '') {
                continue;
            }
            if (
                (strlen($val) >= 2) &&
                (($val[0] === '"' && $val[strlen($val) - 1] === '"') ||
                 ($val[0] === "'" && $val[strlen($val) - 1] === "'"))
            ) {
                $val = substr($val, 1, -1);
            }
            if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $val;
                putenv("{$key}={$val}");
            }
        }
    }
}

ga_load_env(APP_ROOT . DIRECTORY_SEPARATOR . '.env');

if (!function_exists('env_value')) {
    function env_value(string $key, string $default = ''): string
    {
        $val = getenv($key);
        if ($val !== false) {
            return (string) $val;
        }
        if (isset($_ENV[$key])) {
            return (string) $_ENV[$key];
        }
        return $default;
    }
}

/**
 * Compute base URL path relative to web document root.
 */
if (!defined('BASE_URL')) {
    $configuredBase = trim(env_value('APP_BASE_URL', ''));
    if ($configuredBase !== '') {
        $baseUrl = rtrim($configuredBase, '/');
    } else {
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
        $appReal = realpath(APP_ROOT);
        $baseUrl = '';

        if ($docRoot !== false && $appReal !== false) {
            $normDoc = str_replace('\\', '/', rtrim($docRoot, '/\\'));
            $normApp = str_replace('\\', '/', rtrim($appReal, '/\\'));
            if (stripos($normApp, $normDoc) === 0) {
                $rel = substr($normApp, strlen($normDoc));
                $baseUrl = rtrim($rel, '/');
            }
        }
    }
    define('BASE_URL', $baseUrl);
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $clean = ltrim($path, '/');
        if ($clean === '') {
            return BASE_URL === '' ? '/' : BASE_URL . '/';
        }
        return (BASE_URL === '' ? '' : BASE_URL) . '/' . $clean;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}
