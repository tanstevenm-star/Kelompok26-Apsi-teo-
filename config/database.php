<?php
// Ubah konfigurasi ini sesuai database hosting/cPanel Anda.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'perpus_app');

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_errno) {
    http_response_code(500);
    die('<h2>Koneksi database gagal</h2><p>Silakan edit <code>config/database.php</code> lalu import <code>database/perpus_app.sql</code>.</p><small>' . htmlspecialchars($conn->connect_error) . '</small>');
}
$conn->set_charset('utf8mb4');
