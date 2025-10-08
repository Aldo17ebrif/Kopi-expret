<?php
// config.php - database connection
// Compatible with PHP 8.0.30 (mysqli)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'kopi_expert';

$koneksi = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($koneksi->connect_errno) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
$koneksi->set_charset('utf8mb4');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>