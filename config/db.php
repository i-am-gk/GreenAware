<?php
declare(strict_types=1);

/**
 * GreenAware — Centralized MySQLi Database Connection
 *
 * Reads configuration from environment variables or .env, with sensible
 * defaults for local XAMPP / Docker setups.
 */

require_once __DIR__ . '/app.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!function_exists('get_db_connection')) {
    function get_db_connection(): mysqli
    {
        static $conn = null;
        if ($conn instanceof mysqli) {
            return $conn;
        }

        $host = env_value('DB_HOST', '127.0.0.1');
        $port = (int) env_value('DB_PORT', '3306');
        $name = env_value('DB_NAME', 'greenaware_db');
        $user = env_value('DB_USER', 'root');
        $pass = env_value('DB_PASS', '');

        try {
            $conn = new mysqli($host, $user, $pass, $name, $port);
            $conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log('GreenAware DB connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Database connection unavailable. Please verify MySQL is running and check your .env configuration.');
        }

        return $conn;
    }
}

$conn = get_db_connection();
