
<?php
require_once '../config/database.php';
$stmt = $pdo->query("SELECT * FROM penggunaan_lahan");
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kelola Penggunaan Lahan - Admin SIG Bumiharjo</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <style>
            .admin-header { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 16px 24px; margin-bottom: 24px; }
            .admin-nav { display: flex; gap: 16px; align-items: center; }
            .admin-content { padding: 24px; }
            .table-actions { display: flex; gap: 8px; }
        </style>
</head>
<body>
    <header class="admin-header">
        <div class="admin-nav">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-tree text-success" style="font-size: 1.5rem;"></i>
                <h2 style="margin: 0;">Kelola Penggunaan Lahan</h2>
            </div>
            <a href="index.php" class="btn btn-outline-secondary d-flex align-items-center gap-1">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="../viewer/index.php" class="btn btn-outline-secondary d-flex align-items-center gap-1">
                <i class="bi bi-map"></i> Lihat Peta
            </a>
        </div>
    </header>
    <main class="admin-content">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h1>Daftar Penggunaan Lahan</h1>
                <button class="btn btn-success d-flex align-items-center gap-1" onclick="openModal()">
                    <i class="bi bi-plus-circle"></i> Tambah Lahan
                </button>
            </div>
            <div class="card">
                <table class="table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Luas (ha)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="lahan-table">
                        <tr><td colspan="5">Memuat data...</td></tr>
                    </tbody>
                        <!-- Modal Form -->
                        <div class="modal fade" id="modalLahan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form id="form-lahan">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalLabel">Tambah Penggunaan Lahan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" id="form-id" name="id">
                                            <div class="mb-3">
                                                <label class="form-label">Nama</label>
                                                <input type="text" class="form-control" id="form-nama" name="nama" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Jenis</label>
                                                <select class="form-select" id="form-jenis" name="jenis" required>
                                                    <option value="">Pilih jenis...</option>
                                                    <option value="permukiman">Permukiman</option>
                                                    <option value="persawahan">Persawahan</option>
                                                    <option value="perkebunan">Perkebunan</option>
                                                    <option value="hutan">Hutan</option>
                                                    <option value="tambak">Tambak</option>
                                                    <option value="lahan_kosong">Lahan Kosong</option>
                                                    <option value="lainnya">Lainnya</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Luas (ha)</label>
                                                <input type="number" class="form-control" id="form-luas" name="luas_hektar" min="0" step="0.01">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi</label>
                                                <textarea class="form-control" id="form-deskripsi" name="deskripsi"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">GeoJSON (Polygon/Feature)</label>
                                                <textarea class="form-control" id="form-geojson" name="geojson" placeholder='{"type":"Polygon","coordinates":[[[...]]]}' rows="4"></textarea>
                                                <small class="text-muted">Format: Point, LineString, atau Polygon. Dapat di-copy dari QGIS atau paste manual.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-success">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                </table>
            </div>
        </div>
    </main>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let editingId = null;
const modal = new bootstrap.Modal(document.getElementById('modalLahan'));

function loadLahan() {
    fetch('../api/penggunaan_lahan.php')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('lahan-table');
            if (!data.length) {
                tbody.innerHTML = '<tr><td colspan="5">Tidak ada data</td></tr>';
                return;
            }
            tbody.innerHTML = data.map((l, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${l.nama}</td>
                    <td>${l.jenis}</td>
                    <td>${l.luas_hektar || '-'} </td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary" onclick="editLahan(${l.id})"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteLahan(${l.id})"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `).join('');
        });
}

function openModal(id = null) {
    editingId = id;
    document.getElementById('form-lahan').reset();
    document.getElementById('modalLabel').textContent = id ? 'Edit Penggunaan Lahan' : 'Tambah Penggunaan Lahan';
    if (id) {
        fetch(`../api/penggunaan_lahan.php?id=${id}`)
            .then(r => r.json())
            .then(data => {
                const l = Array.isArray(data) ? data[0] : data;
                document.getElementById('form-id').value = l.id;
                document.getElementById('form-nama').value = l.nama;
                document.getElementById('form-jenis').value = l.jenis;
                document.getElementById('form-luas').value = l.luas_hektar || '';
                document.getElementById('form-deskripsi').value = l.deskripsi;
                document.getElementById('form-geojson').value = l.geojson ? JSON.stringify(l.geojson) : '';
            });
    } else {
        document.getElementById('form-id').value = '';
        document.getElementById('form-geojson').value = '';
    }
    modal.show();
}

function editLahan(id) {
    openModal(id);
}

function deleteLahan(id) {
    if (!confirm('Yakin hapus data ini?')) return;
    fetch(`../api/penggunaan_lahan.php?id=${id}`, { method: 'DELETE' })
        .then(r => r.json())
        .then(data => {
            if (data.success) loadLahan();
        });
}

document.getElementById('form-lahan').onsubmit = function(e) {
    e.preventDefault();
    let geojsonVal = document.getElementById('form-geojson').value;
    let geojsonObj = null;
    if (geojsonVal) {
        try { 
            geojsonObj = JSON.parse(geojsonVal); 
        } catch(err) { 
            alert('GeoJSON tidak valid! Error: ' + err.message); 
            return; 
        }
    }
    const formData = {
        nama: document.getElementById('form-nama').value,
        jenis: document.getElementById('form-jenis').value,
        luas_hektar: document.getElementById('form-luas').value,
        deskripsi: document.getElementById('form-deskripsi').value,
        geojson: geojsonObj
    };
    const id = document.getElementById('form-id').value;
    const url = '../api/penggunaan_lahan.php' + (id ? `?id=${id}` : '');
    const method = id ? 'PUT' : 'POST';
    fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                modal.hide();
                loadLahan();
            } else {
                alert('Gagal menyimpan data!');
            }
        });
};

loadLahan();
</script>
</body>
</html>
