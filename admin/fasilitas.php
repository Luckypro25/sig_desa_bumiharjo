<?php
/**
 * Halaman Admin - Kelola Fasilitas (CRUD)
 */
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Fasilitas - Admin SIG Bumiharjo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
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
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .map-picker {
      height: 300px;
      margin-top: 16px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
    }
    .table-actions {
      display: flex;
      gap: 8px;
    }
  </style>
</head>
<body>
  <header class="admin-header">
    <div class="admin-nav">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-pencil-square text-primary" style="font-size: 1.5rem;"></i>
        <h2 style="margin: 0;">Kelola Fasilitas</h2>
      </div>
      <a href="index.php" class="btn ghost d-flex align-items-center gap-1">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="../viewer/index.php" class="btn ghost d-flex align-items-center gap-1">
        <i class="bi bi-map"></i> Lihat Peta
      </a>
    </div>
  </header>

  <main class="admin-content">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1>Daftar Fasilitas</h1>
        <button class="btn primary d-flex align-items-center gap-1" onclick="openModal()">
          <i class="bi bi-plus-circle"></i> Tambah Fasilitas
        </button>
      </div>

      <div class="card">
        <table class="table" style="width: 100%;">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Kategori</th>
              <th>Alamat</th>
              <th>Koordinat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="fasilitas-table">
            <tr><td colspan="6">Memuat data...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- Modal Form -->
  <div id="modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
      <h2 id="modal-title">Tambah Fasilitas</h2>
      <form id="fasilitas-form" onsubmit="saveFasilitas(event)">
        <input type="hidden" id="form-id" name="id">
        
        <div class="form-grid">
          <div>
            <label>Nama Fasilitas *</label>
            <input type="text" id="form-nama" name="nama" required class="form-control">
          </div>
          <div>
            <label>Kategori</label>
            <select id="form-kategori" name="kategori" class="form-control">
              <option value="">Pilih kategori...</option>
            </select>
          </div>
        </div>

        <div style="margin-top: 16px;">
          <label>Alamat</label>
          <input type="text" id="form-alamat" name="alamat" class="form-control">
        </div>

        <div class="form-grid" style="margin-top: 16px;">
          <div>
            <label>Latitude *</label>
            <input type="number" id="form-lat" name="lat" step="any" required class="form-control">
          </div>
          <div>
            <label>Longitude *</label>
            <input type="number" id="form-lng" name="lng" step="any" required class="form-control">
          </div>
        </div>

        <div style="margin-top: 16px;">
          <label>Deskripsi</label>
          <textarea id="form-deskripsi" name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <div style="margin-top: 16px;">
          <label>Pilih Lokasi di Peta</label>
          <div id="map-picker" class="map-picker"></div>
          <small>Klik di peta untuk mengatur koordinat</small>
        </div>

        <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
          <button type="button" class="btn ghost d-flex align-items-center gap-1" onclick="closeModal()">
            <i class="bi bi-x-circle"></i> Batal
          </button>
          <button type="submit" class="btn primary d-flex align-items-center gap-1">
            <i class="bi bi-check-circle"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    let fasilitas = [];
    let kategori = [];
    let mapPicker = null;
    let marker = null;
    let editingId = null;

    // Load kategori untuk dropdown
    fetch('../api/kategori.php')
      .then(r => {
        if (!r.ok) throw new Error('Network response was not ok');
        return r.json();
      })
      .then(data => {
        kategori = data;
        const select = document.getElementById('form-kategori');
        if (select) {
          select.innerHTML = '<option value="">Pilih kategori...</option>';
          data.forEach(k => {
            const option = document.createElement('option');
            option.value = k.nama;
            option.textContent = k.nama;
            select.appendChild(option);
          });
        }
      })
      .catch(error => {
        console.error('Error loading kategori:', error);
        alert('Error memuat kategori: ' + error.message);
      });

    // Load dan render tabel fasilitas
    function loadFasilitas() {
      const tbody = document.getElementById('fasilitas-table');
      if (tbody) {
        tbody.innerHTML = '<tr><td colspan="6">Memuat data...</td></tr>';
      }
      
      fetch('../api/fasilitas.php')
        .then(r => {
          if (!r.ok) throw new Error('Network response was not ok');
          return r.json();
        })
        .then(data => {
          fasilitas = data;
          renderTable();
        })
        .catch(error => {
          console.error('Error loading fasilitas:', error);
          if (tbody) {
            tbody.innerHTML = '<tr><td colspan="6" style="color: red;">Error: ' + error.message + '</td></tr>';
          }
          alert('Error memuat fasilitas: ' + error.message);
        });
    }

    function renderTable() {
      const tbody = document.getElementById('fasilitas-table');
      if (fasilitas.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6">Tidak ada data</td></tr>';
        return;
      }

      tbody.innerHTML = fasilitas.map((f, idx) => `
        <tr>
          <td>${idx + 1}</td>
          <td>${f.nama}</td>
          <td>${f.kategori}</td>
          <td>${f.alamat || '-'}</td>
          <td>${f.koordinat[0].toFixed(6)}, ${f.koordinat[1].toFixed(6)}</td>
          <td>
            <div class="table-actions">
              <button class="btn small d-flex align-items-center gap-1" onclick="editFasilitas(${f.id})">
                <i class="bi bi-pencil"></i> Edit
              </button>
              <button class="btn small d-flex align-items-center gap-1" onclick="deleteFasilitas(${f.id})" style="background: #ef4444; color: white;">
                <i class="bi bi-trash"></i> Hapus
              </button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    function openModal(id = null) {
      editingId = id;
      document.getElementById('modal').style.display = 'flex';
      document.getElementById('modal-title').textContent = id ? 'Edit Fasilitas' : 'Tambah Fasilitas';
      document.getElementById('fasilitas-form').reset();
      document.getElementById('form-id').value = id || '';

      if (id) {
        const f = fasilitas.find(x => x.id === id);
        if (f) {
          document.getElementById('form-nama').value = f.nama;
          document.getElementById('form-kategori').value = f.kategori;
          document.getElementById('form-alamat').value = f.alamat || '';
          document.getElementById('form-lat').value = f.koordinat[0];
          document.getElementById('form-lng').value = f.koordinat[1];
          document.getElementById('form-deskripsi').value = f.deskripsi || '';
        }
      }

      // Init map picker
      if (!mapPicker) {
        mapPicker = L.map('map-picker').setView([-6.445, 110.84], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapPicker);
        
        mapPicker.on('click', (e) => {
          const { lat, lng } = e.latlng;
          document.getElementById('form-lat').value = lat.toFixed(7);
          document.getElementById('form-lng').value = lng.toFixed(7);
          
          if (marker) mapPicker.removeLayer(marker);
          marker = L.marker([lat, lng]).addTo(mapPicker);
        });
      }

      // Update marker jika edit
      if (id) {
        const f = fasilitas.find(x => x.id === id);
        if (f) {
          const [lat, lng] = f.koordinat;
          if (marker) mapPicker.removeLayer(marker);
          marker = L.marker([lat, lng]).addTo(mapPicker);
          mapPicker.setView([lat, lng], 14);
        }
      }
    }

    function closeModal() {
      document.getElementById('modal').style.display = 'none';
      editingId = null;
    }

    function editFasilitas(id) {
      openModal(id);
    }

    function deleteFasilitas(id) {
      if (!confirm('Yakin hapus fasilitas ini?')) return;
      
      fetch(`../api/fasilitas.php?id=${id}`, { method: 'DELETE' })
        .then(r => {
          if (!r.ok) throw new Error('Network response was not ok');
          return r.json();
        })
        .then(data => {
          if (data.success) {
            loadFasilitas();
            alert('Fasilitas berhasil dihapus');
          } else {
            alert('Error: ' + (data.error || 'Gagal menghapus'));
          }
        })
        .catch(error => {
          console.error('Error deleting fasilitas:', error);
          alert('Error menghapus fasilitas: ' + error.message);
        });
    }

    function saveFasilitas(e) {
      e.preventDefault();
      const formData = {
        nama: document.getElementById('form-nama').value,
        kategori: document.getElementById('form-kategori').value,
        alamat: document.getElementById('form-alamat').value,
        lat: parseFloat(document.getElementById('form-lat').value),
        lng: parseFloat(document.getElementById('form-lng').value),
        deskripsi: document.getElementById('form-deskripsi').value,
      };

      const id = editingId;
      const url = '../api/fasilitas.php' + (id ? `?id=${id}` : '');
      const method = id ? 'PUT' : 'POST';

      fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData),
      })
        .then(r => {
          if (!r.ok) throw new Error('Network response was not ok');
          return r.json();
        })
        .then(data => {
          if (data.success) {
            closeModal();
            loadFasilitas();
            alert('Fasilitas berhasil disimpan');
          } else {
            alert('Error: ' + (data.error || 'Gagal menyimpan'));
          }
        })
        .catch(error => {
          console.error('Error saving fasilitas:', error);
          alert('Error menyimpan fasilitas: ' + error.message);
        });
    }

    loadFasilitas();
  </script>
</body>
</html>

