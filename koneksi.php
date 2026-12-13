<?php
// Koneksi ke database MySQL buku_tamu.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "buku_tamu";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Koneksi database gagal. Periksa konfigurasi MySQL dan database buku_tamu.");
}
?>
