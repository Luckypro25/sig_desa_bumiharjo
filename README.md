SIG Desa Bumiharjo – Dokumentasi Inti (Versi Ringkas)

Sistem Informasi Geografis Desa Bumiharjo (Keling, Jepara)
Teknologi: PHP Native + MySQL + Leaflet.js + GeoJSON

1️⃣ Fitur Utama
A. Viewer Peta (Publik)

Peta interaktif Leaflet (Peta + Satelit)

Batas desa Bumiharjo (GeoJSON)

Infrastruktur (selalu tampil):

Jalan, jembatan, irigasi, listrik, air, telekomunikasi

Penggunaan lahan (selalu tampil):

Permukiman, persawahan, perkebunan, hutan, tambak, lahan kosong

Filter khusus fasilitas publik:

"Tampilkan Semua"

Kategori dinamis: Pendidikan, Kesehatan, Ibadah, Ekonomi, dll.

Sidebar daftar fasilitas

Popup detail saat klik marker/feature

2️⃣ Alur Sistem

Admin input data (fasilitas/infrastruktur/lahan)

Data disimpan di MySQL

API mengirim data dalam format JSON + GeoJSON

Viewer menampilkan layer peta secara otomatis

Filter fasilitas bekerja berdasarkan kategori

3️⃣ Struktur Direktori Penting
sig-bumiharjo/
├── api/                 # REST API (GET/POST/PUT/DELETE)
│   ├── fasilitas.php
│   ├── infrastruktur.php
│   ├── penggunaan_lahan.php
│   └── batas.php
│
├── admin/               # CRUD Panel
│   ├── fasilitas.php
│   ├── infrastruktur.php
│   └── penggunaan_lahan.php
│
├── viewer/              # Public map viewer
│   ├── index.php
│   └── viewer-map.js
│
├── config/
│   └── database.php
└── database/
    └── infrastruktur_lahan.sql

4️⃣ Skema Tabel yang Dipakai
A. Tabel fasilitas
id
nama
kategori_id
alamat
lat, lng
deskripsi
created_at, updated_at

B. Tabel infrastruktur
id
nama
jenis
kondisi
alamat
tahun_pembangunan
deskripsi
geojson         <-- LineString/Polygon
created_at, updated_at

C. Tabel penggunaan_lahan
id
nama
jenis
luas_hektar
deskripsi
geojson         <-- Polygon
created_at, updated_at

D. Tabel kategori fasilitas
id
nama
deskripsi

5️⃣ API Endpoint Utama
Fasilitas
GET    /api/fasilitas.php
GET    /api/fasilitas.php?id=1
POST   /api/fasilitas.php
PUT    /api/fasilitas.php?id=1
DELETE /api/fasilitas.php?id=1

Infrastruktur
GET    /api/infrastruktur.php
POST   /api/infrastruktur.php
PUT    /api/infrastruktur.php?id=1
DELETE /api/infrastruktur.php?id=1

Penggunaan Lahan
GET    /api/penggunaan_lahan.php
POST   /api/penggunaan_lahan.php
PUT    /api/penggunaan_lahan.php?id=1
DELETE /api/penggunaan_lahan.php?id=1

Batas Desa
GET    /api/batas.php

6️⃣ Filter Baru – Fasilitas Publik Saja (Versi Simplified)
Apa yang difilter?

✔ Hanya FASILITAS publik
❌ Infrastruktur tidak difilter
❌ Penggunaan lahan tidak difilter

Tombol filter:

"Tampilkan Semua"

Kategori (kesehatan, pendidikan, ekonomi, dll.)

Logika:
if (filter === "all") {
   tampilkan semua fasilitas;
} else {
   tampilkan fasilitas kategori itu saja;
}
Infrastruktur & lahan: tetap tampil.

7️⃣ Cara Menjalankan Project
1. Import database
mysql -u root -p
mysql> source database/infrastruktur_lahan.sql;

2. Jalan di XAMPP

Akses:

Viewer
http://localhost/sig-bumiharjo/viewer/

Admin
http://localhost/sig-bumiharjo/admin/

8️⃣ Prioritas Next Update

Map Picker (draw point/line/polygon)

Validasi GeoJSON di API

Login Admin

Export/Import GeoJSON

Backup SQL otomatis

9️⃣ Status Project
Modul	Status
Viewer peta + layer	✅ Selesai
CRUD fasilitas	✅ Selesai
CRUD infrastruktur	✅ Selesai
CRUD lahan	✅ Selesai
Filter fasilitas saja	✅ Selesai
API CRUD semua modul	✅ Selesai
