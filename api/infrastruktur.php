<?php
/**
 * API Endpoint untuk Infrastruktur
 * GET: Ambil semua infrastruktur atau filter by jenis
 * POST: Tambah infrastruktur baru
 * PUT: Update infrastruktur
 * DELETE: Hapus infrastruktur
 */

header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  case 'GET':
    $jenis = isset($_GET['jenis']) ? $_GET['jenis'] : null;
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    $sql = "SELECT * FROM infrastruktur";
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
    
    $infrastruktur = $stmt->fetchAll();
    
    // Parse GeoJSON jika ada
    $result = array_map(function($item) {
      $data = [
        'id' => (int)$item['id'],
        'nama' => $item['nama'],
        'jenis' => $item['jenis'],
        'kondisi' => $item['kondisi'],
        'alamat' => $item['alamat'],
        'deskripsi' => $item['deskripsi'],
        'tahun_pembangunan' => $item['tahun_pembangunan'],
      ];
      
      if ($item['geojson']) {
        $data['geojson'] = json_decode($item['geojson'], true);
      }
      
      return $data;
    }, $infrastruktur);
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    break;

  case 'POST':
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nama']) || !isset($data['jenis'])) {
      http_response_code(400);
      echo json_encode(['error' => 'Data tidak lengkap']);
      exit;
    }
    
    $sql = "INSERT INTO infrastruktur (nama, jenis, kondisi, alamat, geojson, deskripsi, tahun_pembangunan) 
            VALUES (:nama, :jenis, :kondisi, :alamat, :geojson, :deskripsi, :tahun_pembangunan)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'nama' => $data['nama'],
      'jenis' => $data['jenis'],
      'kondisi' => $data['kondisi'] ?? 'baik',
      'alamat' => $data['alamat'] ?? '',
      'geojson' => isset($data['geojson']) ? json_encode($data['geojson']) : null,
      'deskripsi' => $data['deskripsi'] ?? '',
      'tahun_pembangunan' => $data['tahun_pembangunan'] ?? null,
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
    
    $sql = "UPDATE infrastruktur 
            SET nama = :nama, jenis = :jenis, kondisi = :kondisi, alamat = :alamat, 
                geojson = :geojson, deskripsi = :deskripsi, tahun_pembangunan = :tahun_pembangunan 
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'id' => $id,
      'nama' => $data['nama'],
      'jenis' => $data['jenis'],
      'kondisi' => $data['kondisi'] ?? 'baik',
      'alamat' => $data['alamat'] ?? '',
      'geojson' => isset($data['geojson']) ? json_encode($data['geojson']) : null,
      'deskripsi' => $data['deskripsi'] ?? '',
      'tahun_pembangunan' => $data['tahun_pembangunan'] ?? null,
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
    
    $stmt = $pdo->prepare("DELETE FROM infrastruktur WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    echo json_encode(['success' => true]);
    break;

  default:
    http_response_code(405);
    echo json_encode(['error' => 'Method tidak diizinkan']);
}

