<?php
/**
 * Konfigurasi Database
 * Koneksi ke MySQL/MariaDB untuk SIG Bumiharjo
 */

$host = 'localhost';
$dbname = 'sig_bumiharjo';
$username = 'root';
$password = ''; // Default XAMPP tidak pakai password

$pdo = null;
try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]
  );
} catch (PDOException $e) {
  // Jangan die() langsung, biarkan API yang handle
  $pdo = null;
  if (php_sapi_name() !== 'cli') {
    // Jika dipanggil dari web, return JSON error
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
      'error' => 'Koneksi database gagal',
      'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit;
  }
  throw $e;
}

