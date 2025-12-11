/* global L */

/**
 * Map Viewer - Fetch data dari API database
 */

let map;
let osmLayer;
let satelitLayer;
let currentLayer = 'peta';

(async () => {
  // Set view ke Bumiharjo, Keling, Jepara
  map = L.map('map').setView([-6.445, 110.84], 14);

  // Layer OpenStreetMap
  osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors',
  });

  // Layer Satelit (Esri World Imagery)
  satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19,
    attribution: '&copy; Esri, Maxar, GeoEye, Earthstar Geographics, CNES/Airbus DS, USDA, USGS, AeroGRID, IGN, IGP, dan komunitas GIS',
  });

  // Default layer
  osmLayer.addTo(map);

  const batasStyle = { color: '#2c7be5', weight: 2, fillOpacity: 0.05 };
  
  // Style untuk infrastruktur
  const infrastrukturStyles = {
    jalan: { color: '#ffb703', weight: 3, opacity: 0.8 },
    jembatan: { color: '#10b981', weight: 3, opacity: 0.8 },
    irigasi: { color: '#3b82f6', weight: 2, opacity: 0.7, dashArray: '5, 5' },
    listrik: { color: '#f59e0b', weight: 2, opacity: 0.7 },
    air: { color: '#06b6d4', weight: 2, opacity: 0.7 },
    telekomunikasi: { color: '#8b5cf6', weight: 2, opacity: 0.7 },
    lainnya: { color: '#6b7280', weight: 2, opacity: 0.7 },
  };

  // Style untuk penggunaan lahan
  const lahanStyles = {
    permukiman: { color: '#8b5cf6', weight: 1, fillOpacity: 0.4 },
    persawahan: { color: '#22c55e', weight: 1, fillOpacity: 0.4 },
    perkebunan: { color: '#84cc16', weight: 1, fillOpacity: 0.4 },
    hutan: { color: '#166534', weight: 1, fillOpacity: 0.5 },
    tambak: { color: '#06b6d4', weight: 1, fillOpacity: 0.4 },
    lahan_kosong: { color: '#d1d5db', weight: 1, fillOpacity: 0.3 },
    lainnya: { color: '#9ca3af', weight: 1, fillOpacity: 0.3 },
  };

  let infrastrukturLayers = [];
  let lahanLayers = [];

  // Layer-layer untuk filter: inisialisasi sebagai LayerGroup sehingga mudah dikontrol
  window.mapLayers = {};
  const infraKeys = ['jalan','jembatan','irigasi','listrik','air','telekomunikasi','lainnya'];
  const lahanKeys = ['permukiman','persawahan','perkebunan','hutan','tambak','lahan_kosong','lainnya'];
  // buat layer groups
  window.mapLayers.batas_desa = L.layerGroup().addTo(map);
  infraKeys.forEach(k => window.mapLayers[k] = L.layerGroup());
  lahanKeys.forEach(k => window.mapLayers[k] = L.layerGroup());
  window.mapLayers.fasilitas = L.layerGroup().addTo(map);

  // Load batas desa dari API
  try {
    const batasResponse = await fetch('../api/batas.php');
    const batasGeojson = await batasResponse.json();
    if (batasGeojson) {
      // Handle both direct FeatureCollection and array of features
      const features = batasGeojson.features || (Array.isArray(batasGeojson) ? batasGeojson : [batasGeojson]);
      if (features && features.length) {
        const batasGeoLayer = L.geoJSON({ type: 'FeatureCollection', features: features }, { style: batasStyle });
        window.mapLayers.batas_desa.addLayer(batasGeoLayer);
        window.mapLayers.batas_desa.addTo(map);
      }
    }
  } catch (error) {
    console.error('Error loading batas desa:', error);
  }

  // Load infrastruktur dari database
  try {
    const infrastrukturResponse = await fetch('../api/infrastruktur.php');
    const infrastruktur = await infrastrukturResponse.json();
    infrastruktur.forEach((item) => {
      if (item.geojson && item.geojson.features) {
        const style = infrastrukturStyles[item.jenis] || infrastrukturStyles.lainnya;
        const geo = L.geoJSON(item.geojson, {
          style: style,
          onEachFeature: (feature, layer) => {
            layer.bindPopup(`
              <strong>${item.nama}</strong><br>
              Jenis: ${item.jenis}<br>
              Kondisi: ${item.kondisi}<br>
              ${item.alamat ? 'Alamat: ' + item.alamat + '<br>' : ''}
              ${item.deskripsi ? item.deskripsi : ''}
            `);
          }
        });
        const key = item.jenis || 'lainnya';
        if (!window.mapLayers[key]) window.mapLayers[key] = L.layerGroup();
        window.mapLayers[key].addLayer(geo);
        // pastikan group tampil di peta
        if (!map.hasLayer(window.mapLayers[key])) map.addLayer(window.mapLayers[key]);
        infrastrukturLayers.push(geo);
      }
    });
  } catch (error) {
    console.error('Error loading infrastruktur:', error);
  }

  // Load penggunaan lahan dari database
  try {
    const lahanResponse = await fetch('../api/penggunaan_lahan.php');
    const lahan = await lahanResponse.json();
    lahan.forEach((item) => {
      if (item.geojson && item.geojson.features) {
        const style = lahanStyles[item.jenis] || lahanStyles.lainnya;
        const geo = L.geoJSON(item.geojson, {
          style: style,
          onEachFeature: (feature, layer) => {
            layer.bindPopup(`
              <strong>${item.nama}</strong><br>
              Jenis: ${item.jenis}<br>
              ${item.luas_hektar ? 'Luas: ' + item.luas_hektar + ' ha<br>' : ''}
              ${item.deskripsi ? item.deskripsi : ''}
            `);
          }
        });
        const key = item.jenis || 'lainnya';
        if (!window.mapLayers[key]) window.mapLayers[key] = L.layerGroup();
        window.mapLayers[key].addLayer(geo);
        if (!map.hasLayer(window.mapLayers[key])) map.addLayer(window.mapLayers[key]);
        lahanLayers.push(geo);
      }
    });
  } catch (error) {
    console.error('Error loading penggunaan lahan:', error);
  }

  // Load fasilitas dari database
  let fasilitas = [];
  let kategoriFasilitas = [];

  try {
    // Ambil semua kategori
    const kategoriResponse = await fetch('../api/kategori.php');
    const kategori = await kategoriResponse.json();
    kategoriFasilitas = kategori.map((k) => k.nama);

    // Ambil semua fasilitas
    const fasilitasResponse = await fetch('../api/fasilitas.php');
    fasilitas = await fasilitasResponse.json();
  } catch (error) {
    console.error('Error loading data:', error);
  }


  // Kategori icon mapping
  const kategoriIcons = {
    'Kesehatan': '🏥',
    'Pendidikan': '🎓',
    'Pelayanan': '🏛️',
    'Ekonomi': '🏪',
    'Ibadah': '🕌',
    'Olahraga': '⚽',
    'Hiburan': '🎭',
    'Transportasi': '🚌',
    'Lainnya': '📍'
  };

  const getKategoriIcon = (kategori) => {
    return kategoriIcons[kategori] || '📍';
  };

  // Marker fasilitas
  let markers = [];
  let activeKategori = '';
  const listContainer = document.getElementById('facility-list');

  const renderMarkers = (filterKategori) => {
    markers.forEach((m) => map.removeLayer(m));
    markers = fasilitas
      .filter((f) => !filterKategori || f.kategori === filterKategori)
      .map((f) => {
        const icon = getKategoriIcon(f.kategori);
        return L.marker(f.koordinat)
          .bindPopup(
            `<strong>${f.nama}</strong><br>${f.alamat}<br><em>${f.kategori}</em>${f.deskripsi ? '<br>' + f.deskripsi : ''}`
          )
          .bindTooltip(`${icon} ${f.nama}`, { permanent: true, direction: 'top' })
          .addTo(map);
      });
    // Layer fasilitas publik untuk filter
    if (window.mapLayers.fasilitas) {
      if (map.hasLayer(window.mapLayers.fasilitas)) {
        map.removeLayer(window.mapLayers.fasilitas);
      }
    }
    window.mapLayers.fasilitas = L.layerGroup(markers);
    window.mapLayers.fasilitas.addTo(map);
  };

  const renderList = (filterKategori) => {
    if (!listContainer) return;
    const items = fasilitas.filter((f) => !filterKategori || f.kategori === filterKategori);
    listContainer.innerHTML = items
      .map(
        (f) => `
        <article class="facility-card">
          <p class="eyebrow">${f.kategori}</p>
          <h3>${f.nama}</h3>
          <p class="meta">${f.alamat}</p>
        </article>
      `
      )
      .join('');
  };

  renderMarkers();
  renderList();

  // Render kategori filter buttons dinamis
  const kategoriFilterContainer = document.getElementById('kategori-filters');
  if (kategoriFilterContainer && kategoriFasilitas.length > 0) {
    const buttons = kategoriFasilitas.map(kat => 
      `<button class="btn btn-sm btn-outline-primary filter-btn" data-filter="kategori-${kat}">${kat}</button>`
    ).join('');
    kategoriFilterContainer.innerHTML = buttons;
  }

  // Wire filter buttons untuk HANYA fasilitas
  const filterBtns = document.querySelectorAll('.filter-btn');
  if (filterBtns && filterBtns.length) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', (e) => {
        // Update active button style
        filterBtns.forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
        
        const filter = e.target.getAttribute('data-filter');
        
        // Filter "all" - show all fasilitas
        if (filter === 'all') {
          renderMarkers();
          renderList();
          return;
        }

        // Filter by kategori (format: "kategori-NamaKategori")
        if (filter && filter.startsWith('kategori-')) {
          const kategori = filter.replace('kategori-', '');
          renderMarkers(kategori);
          renderList(kategori);
        }
      });
    });
  }
})();

// Fungsi toggle layer
function toggleSatelit() {
  if (currentLayer === 'peta') {
    map.removeLayer(osmLayer);
    satelitLayer.addTo(map);
    currentLayer = 'satelit';
    document.getElementById('btn-satelit').classList.add('active');
    document.getElementById('btn-peta').classList.remove('active');
  }
}

function togglePeta() {
  if (currentLayer === 'satelit') {
    map.removeLayer(satelitLayer);
    osmLayer.addTo(map);
    currentLayer = 'peta';
    document.getElementById('btn-peta').classList.add('active');
    document.getElementById('btn-satelit').classList.remove('active');
  }
}

function toggleLegenda() {
  const legendSection = document.getElementById('legend-section');
  if (legendSection) {
    const isVisible = legendSection.style.display !== 'none';
    legendSection.style.display = isVisible ? 'none' : 'block';
    const btn = document.getElementById('btn-legenda');
    if (btn) {
      btn.classList.toggle('active', !isVisible);
    }
  }
}

