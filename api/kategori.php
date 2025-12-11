<?php
/**
 * API Endpoint untuk Kategori
 * GET: Ambil semua kategori
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
  require_once '../config/database.php';
  
  if (!isset($pdo) || $pdo === null) {
    throw new Exception('Koneksi database tidak tersedia');
  }

  $method = $_SERVER['REQUEST_METHOD'];

  if ($method === 'GET') {
    $stmt = $pdo->query("SELECT id, nama FROM kategori ORDER BY nama");
    $kategori = $stmt->fetchAll();
    
    echo json_encode($kategori, JSON_UNESCAPED_UNICODE);
  } else {
    http_response_code(405);
    echo json_encode(['error' => 'Method tidak diizinkan']);
  }
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'error' => 'Error memuat kategori',
    'message' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
}

