<?php
/**
 * Konfigurasi global aplikasi.
 * BASE_URL dideteksi otomatis dari lokasi folder proyek (mis. /umkm-marketplace-kelompok2).
 */
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__, 2));
}
if (!defined('BASE_URL')) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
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
