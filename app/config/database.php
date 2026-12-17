<?php
/**
 * Koneksi database (MySQLi Object-Oriented).
 * Pemakaian: $conn = require 'app/config/database.php';  // mengembalikan instance mysqli
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'umkm_marketplace');
    define('DB_USER', 'root');
    define('DB_PASS', '');
}

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
    try {
        $conn->query("SET time_zone = '+07:00'");
    } catch (mysqli_sql_exception $e) {
        // Abaikan bila server DB membatasi SET time_zone
    }
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL aktif dan database sudah di-import (database/umkm_marketplace.sql).');
}

return $conn;
