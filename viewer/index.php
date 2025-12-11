<?php
/**
 * Halaman Viewer - Peta Interaktif (Read-only)
 * Akses publik untuk melihat peta dan fasilitas
 */
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peta Interaktif Desa Bumiharjo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .topbar__brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .topbar__icon {
      font-size: 1.75rem;
      color: var(--primary);
    }
    .map-controls {
      position: absolute;
      top: 80px;
      right: 20px;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .map-control-btn {
      background: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: all 0.2s;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
    }
    .map-control-btn:hover {
      background: #f5f5f5;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .map-control-btn.active {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }
    #legend-section {
      transition: all 0.3s ease;
    }
    #map {
      border-radius: 8px;
      overflow: hidden;
    }
    .leaflet-container {
      border-radius: 8px;
    }
  </style>
</head>
<body class="map-page">
  <header class="topbar">
    <div class="topbar__brand">
      <i class="bi bi-geo-alt-fill topbar__icon"></i>
      <div>
        <p class="eyebrow">Peta Desa</p>
        <strong>Desa Bumiharjo</strong>
      </div>
    </div>
    <nav class="topbar__nav">
      <a href="../index.html" class="d-flex align-items-center gap-1">
        <i class="bi bi-house"></i> Beranda
      </a>
      <a href="admin/index.php" class="btn small ghost d-flex align-items-center gap-1">
        <i class="bi bi-gear"></i> Admin
      </a>
    </nav>
  </header>

  <main class="map-layout">
    <section class="map-panel position-relative">
      <div id="map"></div>
      <div class="map-controls">
        <button class="btn btn-primary map-control-btn active" id="btn-peta" onclick="togglePeta()">
          <i class="bi bi-map"></i> Peta
        </button>
        <button class="btn btn-outline-secondary map-control-btn" id="btn-satelit" onclick="toggleSatelit()">
          <i class="bi bi-satellite"></i> Satelit
        </button>
        <!-- Legend removed -->
      </div>
      <div class="container-fluid mt-3">
        <div class="row justify-content-center">
          <div class="col-12 col-md-10">
            <div class="filters-bar bg-white shadow rounded p-2 d-flex flex-wrap gap-2 align-items-center justify-content-center" style="position:relative;z-index:1001;">
              <span class="fw-bold me-2">Filter Fasilitas:</span>
              <button class="btn btn-sm btn-outline-dark filter-btn active" data-filter="all">Tampilkan Semua</button>
              <div id="kategori-filters"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <aside class="side-panel shadow rounded bg-white p-3" style="min-width:320px;">
      <div class="side-panel__section" id="facility-list">
        <!-- populated by JS -->
      </div>
    </aside>
  </main>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="viewer-map.js"></script>
</body>
</html>

