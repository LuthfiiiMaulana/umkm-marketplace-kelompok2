<?php
/**
 * Konfigurasi global aplikasi.
 * Timezone WIB (Asia/Jakarta) & deteksi BASE_URL otomatis (mendukung HTTPS Cloudflare).
 */
date_default_timezone_set('Asia/Jakarta');

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__, 2));
}
if (!defined('BASE_URL')) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on'
        || stripos((string) ($_SERVER['HTTP_CF_VISITOR'] ?? ''), 'https') !== false
        || !empty($_SERVER['HTTP_CF_RAY'])
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
    $scheme = $isHttps ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    define('BASE_URL', $scheme . '://' . $host . $dir);
}
if (!defined('APP_NAME')) {
    define('APP_NAME', 'SIRakyat Marketplace');
}
if (!defined('DEFAULT_CONTROLLER')) {
    define('DEFAULT_CONTROLLER', 'HomeController');
}
