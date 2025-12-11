<?php
/**
 * API Endpoint untuk Fasilitas
 * GET: Ambil semua fasilitas atau filter by kategori
 * POST: Tambah fasilitas baru
 * PUT: Update fasilitas
 * DELETE: Hapus fasilitas
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit;
}

try {
  require_once '../config/database.php';
  
  if (!isset($pdo) || $pdo === null) {
    throw new Exception('Koneksi database tidak tersedia');
  }

  $method = $_SERVER['REQUEST_METHOD'];
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'error' => 'Error koneksi database',
    'message' => $e->getMessage()
  ], JSON_UNESCAPED_UNICODE);
  exit;
}

switch ($method) {
  case 'GET':
    // Ambil semua fasilitas atau filter by kategori
    $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : null;
    
    $sql = "SELECT f.*, k.nama as kategori_nama 
            FROM fasilitas f 
            LEFT JOIN kategori k ON f.kategori_id = k.id";
    
    if ($kategori) {
      $sql .= " WHERE k.nama = :kategori";
      $stmt = $pdo->prepare($sql);
      $stmt->execute(['kategori' => $kategori]);
    } else {
      $stmt = $pdo->query($sql);
    }
    
    $fasilitas = $stmt->fetchAll();
    
    // Format untuk Leaflet (koordinat sebagai array [lat, lng])
    $result = array_map(function($f) {
      return [
        'id' => (int)$f['id'],
        'nama' => $f['nama'],
        'kategori' => $f['kategori_nama'] ?? 'Lainnya',
        'alamat' => $f['alamat'] ?? '',
        'koordinat' => [(float)$f['lat'], (float)$f['lng']],
        'deskripsi' => $f['deskripsi'] ?? '',
      ];
    }, $fasilitas);
    
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    break;

  case 'POST':
    // Tambah fasilitas baru
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nama']) || !isset($data['lat']) || !isset($data['lng'])) {
      http_response_code(400);
      echo json_encode(['error' => 'Data tidak lengkap']);
      exit;
    }
    
    $sql = "INSERT INTO fasilitas (nama, kategori_id, alamat, lat, lng, deskripsi) 
            VALUES (:nama, :kategori_id, :alamat, :lat, :lng, :deskripsi)";
    
    $stmt = $pdo->prepare($sql);
    
    // Cari kategori_id dari nama kategori
    $kategoriId = null;
    if (isset($data['kategori'])) {
      $katStmt = $pdo->prepare("SELECT id FROM kategori WHERE nama = :nama");
      $katStmt->execute(['nama' => $data['kategori']]);
      $kat = $katStmt->fetch();
      $kategoriId = $kat ? $kat['id'] : null;
    }
    
    $stmt->execute([
      'nama' => $data['nama'],
      'kategori_id' => $kategoriId,
      'alamat' => $data['alamat'] ?? '',
      'lat' => $data['lat'],
      'lng' => $data['lng'],
      'deskripsi' => $data['deskripsi'] ?? '',
    ]);
    
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    break;

  case 'PUT':
    // Update fasilitas
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    if (!$id || !isset($data['nama'])) {
      http_response_code(400);
      echo json_encode(['error' => 'ID atau data tidak valid']);
      exit;
    }
    
    // Cari kategori_id jika ada
    $kategoriId = null;
    if (isset($data['kategori'])) {
      $katStmt = $pdo->prepare("SELECT id FROM kategori WHERE nama = :nama");
      $katStmt->execute(['nama' => $data['kategori']]);
      $kat = $katStmt->fetch();
      $kategoriId = $kat ? $kat['id'] : null;
    }
    
    $sql = "UPDATE fasilitas 
            SET nama = :nama, kategori_id = :kategori_id, alamat = :alamat, 
                lat = :lat, lng = :lng, deskripsi = :deskripsi 
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      'id' => $id,
      'nama' => $data['nama'],
      'kategori_id' => $kategoriId,
      'alamat' => $data['alamat'] ?? '',
      'lat' => $data['lat'],
      'lng' => $data['lng'],
      'deskripsi' => $data['deskripsi'] ?? '',
    ]);
    
    echo json_encode(['success' => true]);
    break;

  case 'DELETE':
    // Hapus fasilitas
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    if (!$id) {
      http_response_code(400);
      echo json_encode(['error' => 'ID tidak valid']);
      exit;
    }
    
    $stmt = $pdo->prepare("DELETE FROM fasilitas WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    echo json_encode(['success' => true]);
    break;

  default:
    http_response_code(405);
    echo json_encode(['error' => 'Method tidak diizinkan']);
}

