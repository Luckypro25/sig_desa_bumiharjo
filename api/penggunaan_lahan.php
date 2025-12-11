<?php
/**
 * API Endpoint untuk Penggunaan Lahan
 * GET: Ambil semua penggunaan lahan atau filter by jenis
 * POST: Tambah penggunaan lahan baru
 * PUT: Update penggunaan lahan
 * DELETE: Hapus penggunaan lahan
 */

header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  case 'GET':
    $jenis = isset($_GET['jenis']) ? $_GET['jenis'] : null;
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    $sql = "SELECT * FROM penggunaan_lahan";
    $params = [];
    
    if ($id) {
      $sql .= " WHERE id = :id";
      $params['id'] = $id;
      $stmt = $pdo->prepare($sql);
      $stmt->execute($params);
    } else if ($jenis) {
      $sql .= " WHERE jenis = :jenis";
      $params['jenis'] = $jenis;
      $stmt = $pdo->prepare($sql);
      $stmt->execute($params);
    } else {
      $stmt = $pdo->query($sql);
    }
    
    $lahan = $stmt->fetchAll();
    
    // Parse GeoJSON jika ada
    $result = array_map(function($item) {
      $data = [
        'id' => (int)$item['id'],
        'nama' => $item['nama'],
        'jenis' => $item['jenis'],
        'luas_hektar' => $item['luas_hektar'] ? (float)$item['luas_hektar'] : null,
        'deskripsi' => $item['deskripsi'],
      ];
      
      if ($item['geojson']) {
        $data['geojson'] = json_decode($item['geojson'], true);
      }
      
      return $data;
    }, $lahan);
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    break;

  case 'POST':
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nama']) || !isset($data['jenis'])) {
      http_response_code(400);
      echo json_encode(['error' => 'Data tidak lengkap']);
      exit;
    }
    
    $sql = "INSERT INTO penggunaan_lahan (nama, jenis, luas_hektar, geojson, deskripsi) 
            VALUES (:nama, :jenis, :luas_hektar, :geojson, :deskripsi)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'nama' => $data['nama'],
      'jenis' => $data['jenis'],
      'luas_hektar' => $data['luas_hektar'] ?? null,
      'geojson' => isset($data['geojson']) ? json_encode($data['geojson']) : null,
      'deskripsi' => $data['deskripsi'] ?? '',
    ]);
    
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    break;

  case 'PUT':
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    if (!$id || !isset($data['nama'])) {
      http_response_code(400);
      echo json_encode(['error' => 'ID atau data tidak valid']);
      exit;
    }
    
    $sql = "UPDATE penggunaan_lahan 
            SET nama = :nama, jenis = :jenis, luas_hektar = :luas_hektar, 
                geojson = :geojson, deskripsi = :deskripsi 
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'id' => $id,
      'nama' => $data['nama'],
      'jenis' => $data['jenis'],
      'luas_hektar' => $data['luas_hektar'] ?? null,
      'geojson' => isset($data['geojson']) ? json_encode($data['geojson']) : null,
      'deskripsi' => $data['deskripsi'] ?? '',
    ]);
    
    echo json_encode(['success' => true]);
    break;

  case 'DELETE':
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    if (!$id) {
      http_response_code(400);
      echo json_encode(['error' => 'ID tidak valid']);
      exit;
    }
    
    $stmt = $pdo->prepare("DELETE FROM penggunaan_lahan WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    echo json_encode(['success' => true]);
    break;

  default:
    http_response_code(405);
    echo json_encode(['error' => 'Method tidak diizinkan']);
}

