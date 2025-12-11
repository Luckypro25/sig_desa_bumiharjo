<?php
/**
 * Halaman Admin - Dashboard
 * Akses untuk mengelola data fasilitas (CRUD)
 */
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - SIG Bumiharjo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-header {
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
      padding: 16px 24px;
      margin-bottom: 24px;
    }
    .admin-nav {
      display: flex;
      gap: 16px;
      align-items: center;
    }
    .admin-content {
      padding: 24px;
    }
  </style>
</head>
<body>
  <header class="admin-header">
    <div class="admin-nav">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-gear-fill text-primary" style="font-size: 1.5rem;"></i>
        <h2 style="margin: 0;">Admin SIG Bumiharjo</h2>
      </div>
      <a href="fasilitas.php" class="btn primary d-flex align-items-center gap-1">
        <i class="bi bi-pencil-square"></i> Kelola Fasilitas
      </a>
      <a href="../viewer/index.php" class="btn ghost d-flex align-items-center gap-1">
        <i class="bi bi-map"></i> Lihat Peta
      </a>
      <a href="../index.html" class="btn ghost d-flex align-items-center gap-1">
        <i class="bi bi-house"></i> Beranda
      </a>
    </div>
  </header>

  <main class="admin-content">
    <div class="container">
      <h1>Dashboard Admin</h1>
      <p>Selamat datang di panel administrasi Sistem Informasi Geografis Desa Bumiharjo.</p>
      
      <div class="grid three" style="margin-top: 32px;">
        <div class="card">
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-building text-primary" style="font-size: 1.5rem;"></i>
            <h3 style="margin: 0;">Fasilitas Publik</h3>
          </div>
          <p id="total-fasilitas" style="font-size: 1.25rem; font-weight: 600; color: var(--primary);">Memuat...</p>
          <a href="fasilitas.php" class="btn primary small d-flex align-items-center gap-1 mt-3">
            <i class="bi bi-pencil-square"></i> Kelola
          </a>
        </div>
        <div class="card">
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-hammer text-primary" style="font-size: 1.5rem;"></i>
            <h3 style="margin: 0;">Infrastruktur</h3>
          </div>
          <p id="total-infrastruktur" style="font-size: 1.25rem; font-weight: 600; color: var(--primary);">Memuat...</p>
          <a href="infrastruktur.php" class="btn primary small d-flex align-items-center gap-1 mt-3">
            <i class="bi bi-pencil-square"></i> Kelola
          </a>
        </div>
        <div class="card">
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-leaf text-primary" style="font-size: 1.5rem;"></i>
            <h3 style="margin: 0;">Penggunaan Lahan</h3>
          </div>
          <p id="total-lahan" style="font-size: 1.25rem; font-weight: 600; color: var(--primary);">Memuat...</p>
          <a href="penggunaan_lahan.php" class="btn primary small d-flex align-items-center gap-1 mt-3">
            <i class="bi bi-pencil-square"></i> Kelola
          </a>
        </div>
      </div>

      <div class="mt-5">
        <h2>Akses Cepat</h2>
        <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-top: 16px;">
          <a href="fasilitas.php" class="btn btn-outline-primary d-flex align-items-center gap-2">
            <i class="bi bi-building"></i> Kelola Fasilitas
          </a>
          <a href="infrastruktur.php" class="btn btn-outline-primary d-flex align-items-center gap-2">
            <i class="bi bi-hammer"></i> Kelola Infrastruktur
          </a>
          <a href="penggunaan_lahan.php" class="btn btn-outline-primary d-flex align-items-center gap-2">
            <i class="bi bi-leaf"></i> Kelola Lahan
          </a>
          <a href="../viewer/index.php" class="btn btn-outline-secondary d-flex align-items-center gap-2">
            <i class="bi bi-map"></i> Lihat Peta
          </a>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Load statistik dengan error handling
    function loadStatistik() {
      // Load fasilitas
      fetch('../api/fasilitas.php')
        .then(r => {
          if (!r.ok) throw new Error('Network response was not ok');
          return r.json();
        })
        .then(data => {
          if (Array.isArray(data)) {
            document.getElementById('total-fasilitas').textContent = data.length + ' fasilitas';
          } else {
            document.getElementById('total-fasilitas').textContent = '0 fasilitas';
          }
        })
        .catch(error => {
          console.error('Error loading fasilitas:', error);
          document.getElementById('total-fasilitas').textContent = 'Error';
        });

      // Load infrastruktur
      fetch('../api/infrastruktur.php')
        .then(r => {
          if (!r.ok) throw new Error('Network response was not ok');
          return r.json();
        })
        .then(data => {
          if (Array.isArray(data)) {
            document.getElementById('total-infrastruktur').textContent = data.length + ' infrastruktur';
          } else {
            document.getElementById('total-infrastruktur').textContent = '0 infrastruktur';
          }
        })
        .catch(error => {
          console.error('Error loading infrastruktur:', error);
          document.getElementById('total-infrastruktur').textContent = 'Error';
        });

      // Load penggunaan lahan
      fetch('../api/penggunaan_lahan.php')
        .then(r => {
          if (!r.ok) throw new Error('Network response was not ok');
          return r.json();
        })
        .then(data => {
          if (Array.isArray(data)) {
            document.getElementById('total-lahan').textContent = data.length + ' penggunaan lahan';
          } else {
            document.getElementById('total-lahan').textContent = '0 penggunaan lahan';
          }
        })
        .catch(error => {
          console.error('Error loading penggunaan lahan:', error);
          document.getElementById('total-lahan').textContent = 'Error';
        });
    }

    // Jalankan saat halaman dimuat
    loadStatistik();
  </script>
</body>
</html>

