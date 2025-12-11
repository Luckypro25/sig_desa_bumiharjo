<?php
/**
 * API Endpoint untuk Batas Desa
 * GET: Ambil GeoJSON batas desa
 */

header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  // Baca dari file GeoJSON (untuk sementara)
  // Nanti bisa dipindah ke database jika diperlukan
  $geojsonPath = __DIR__ . '/../assets/js/desabumiharjo.geojson';
  
  if (file_exists($geojsonPath)) {
    $geojson = file_get_contents($geojsonPath);
    echo $geojson;
  } else {
    http_response_code(404);
    echo json_encode(['error' => 'File GeoJSON tidak ditemukan']);
  }
} else {
  http_response_code(405);
  echo json_encode(['error' => 'Method tidak diizinkan']);
}

