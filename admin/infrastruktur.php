    
<?php
require_once '../config/database.php';
$stmt = $pdo->query("SELECT * FROM infrastruktur");
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kelola Infrastruktur - Admin SIG Bumiharjo</title>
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
                <i class="bi bi-tools text-primary" style="font-size: 1.5rem;"></i>
                <h2 style="margin: 0;">Kelola Infrastruktur</h2>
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
                <h1>Daftar Infrastruktur</h1>
                <button class="btn btn-primary d-flex align-items-center gap-1" onclick="openModal()">
                    <i class="bi bi-plus-circle"></i> Tambah Infrastruktur
                </button>
            </div>
            <div class="card">
                <table class="table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Kondisi</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="infrastruktur-table">
                        <tr><td colspan="6">Memuat data...</td></tr>
                    </tbody>
                        <!-- Modal Form -->
                        <div class="modal fade" id="modalInfrastruktur" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form id="form-infrastruktur">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalLabel">Tambah Infrastruktur</h5>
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
                                                    <option value="jalan">Jalan</option>
                                                    <option value="jembatan">Jembatan</option>
                                                    <option value="irigasi">Irigasi</option>
                                                    <option value="listrik">Listrik</option>
                                                    <option value="air">Air</option>
                                                    <option value="telekomunikasi">Telekomunikasi</option>
                                                    <option value="lainnya">Lainnya</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kondisi</label>
                                                <select class="form-select" id="form-kondisi" name="kondisi">
                                                    <option value="baik">Baik</option>
                                                    <option value="sedang">Sedang</option>
                                                    <option value="rusak">Rusak</option>
                                                    <option value="perlu_perbaikan">Perlu Perbaikan</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alamat</label>
                                                <input type="text" class="form-control" id="form-alamat" name="alamat">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi</label>
                                                <textarea class="form-control" id="form-deskripsi" name="deskripsi"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">GeoJSON (garis/polygon)</label>
                                                <textarea class="form-control" id="form-geojson" name="geojson" rows="3" placeholder='{"type":"FeatureCollection",...}'></textarea>
                                                <small class="text-muted">Masukkan GeoJSON valid untuk menampilkan di peta.</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tahun Pembangunan</label>
                                                <input type="number" class="form-control" id="form-tahun" name="tahun_pembangunan" min="1900" max="2100">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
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
const modal = new bootstrap.Modal(document.getElementById('modalInfrastruktur'));

function loadInfrastruktur() {
    fetch('../api/infrastruktur.php')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('infrastruktur-table');
            if (!data.length) {
                tbody.innerHTML = '<tr><td colspan="6">Tidak ada data</td></tr>';
                return;
            }
            tbody.innerHTML = data.map((i, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${i.nama}</td>
                    <td>${i.jenis}</td>
                    <td>${i.kondisi}</td>
                    <td>${i.alamat || '-'}</td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary" onclick="editInfrastruktur(${i.id})"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteInfrastruktur(${i.id})"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `).join('');
        });
}

function openModal(id = null) {
    editingId = id;
    document.getElementById('form-infrastruktur').reset();
    document.getElementById('modalLabel').textContent = id ? 'Edit Infrastruktur' : 'Tambah Infrastruktur';
    if (id) {
        fetch(`../api/infrastruktur.php?id=${id}`)
            .then(r => r.json())
            .then(data => {
                const i = Array.isArray(data) ? data[0] : data;
                document.getElementById('form-id').value = i.id;
                document.getElementById('form-nama').value = i.nama;
                document.getElementById('form-jenis').value = i.jenis;
                document.getElementById('form-kondisi').value = i.kondisi;
                document.getElementById('form-alamat').value = i.alamat;
                document.getElementById('form-deskripsi').value = i.deskripsi;
                document.getElementById('form-tahun').value = i.tahun_pembangunan || '';
                document.getElementById('form-geojson').value = i.geojson ? JSON.stringify(i.geojson) : '';
            });
    } else {
        document.getElementById('form-id').value = '';
        document.getElementById('form-geojson').value = '';
    }
    modal.show();
}

function editInfrastruktur(id) {
    openModal(id);
}

function deleteInfrastruktur(id) {
    if (!confirm('Yakin hapus data ini?')) return;
    fetch(`../api/infrastruktur.php?id=${id}`, { method: 'DELETE' })
        .then(r => r.json())
        .then(data => {
            if (data.success) loadInfrastruktur();
        });
}

document.getElementById('form-infrastruktur').onsubmit = function(e) {
    e.preventDefault();
    let geojsonVal = document.getElementById('form-geojson').value;
    let geojsonObj = null;
    if (geojsonVal) {
        try { geojsonObj = JSON.parse(geojsonVal); } catch(e) { alert('GeoJSON tidak valid!'); return; }
    }
    const formData = {
        nama: document.getElementById('form-nama').value,
        jenis: document.getElementById('form-jenis').value,
        kondisi: document.getElementById('form-kondisi').value,
        alamat: document.getElementById('form-alamat').value,
        deskripsi: document.getElementById('form-deskripsi').value,
        tahun_pembangunan: document.getElementById('form-tahun').value,
        geojson: geojsonObj
    };
    const id = document.getElementById('form-id').value;
    const url = '../api/infrastruktur.php' + (id ? `?id=${id}` : '');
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
                loadInfrastruktur();
            } else {
                alert('Gagal menyimpan data!');
            }
        });
};

loadInfrastruktur();
</script>
</body>
</html>
