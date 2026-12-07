<?php
/**
 * Database connection.
 * Reads settings from environment variables so the same code runs locally
 * (XAMPP/MAMP) and in the cloud (Aiven, AWS RDS, Render, Elastic Beanstalk).
 *
 * Env vars: DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME, DB_SSL (1 to enable)
 */
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = (int) (getenv('DB_PORT') ?: 3306);
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = getenv('DB_NAME') ?: 'crud_demo';
$db_ssl  = getenv('DB_SSL') === '1';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $link = mysqli_init();
    if ($db_ssl) {
        // Aiven and most managed MySQL services require TLS.
        mysqli_ssl_set($link, null, null, null, null, null);
        $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
    } else {
        $flags = 0;
    }
    mysqli_real_connect($link, $db_host, $db_user, $db_pass, $db_name, $db_port, null, $flags);
    mysqli_set_charset($link, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    error_log('DB connection failed: ' . $e->getMessage());
    die('Database connection failed. Check your DB_* settings.');
}

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
