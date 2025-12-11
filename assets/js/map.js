/* global L, fasilitas, kategoriFasilitas */

(() => {
  // Set view ke Bumiharjo, Keling, Jepara (sesuaikan pusat polygon)
  const map = L.map('map').setView([-6.445, 110.84], 14);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap',
  }).addTo(map);

  const batasStyle = { color: '#2c7be5', weight: 2, fillOpacity: 0.05 };
  const jalanStyle = { color: '#ffb703', weight: 2 };

  // Layer batas desa & jalan memakai data lokal (hindari kendala file://)
  if (typeof batasGeojson !== 'undefined') {
    L.geoJSON(batasGeojson, { style: batasStyle }).addTo(map);
  }
  if (typeof jalanGeojson !== 'undefined') {
    L.geoJSON(jalanGeojson, { style: jalanStyle }).addTo(map);
  }

  // Marker fasilitas
  let markers = [];
  let activeKategori = '';
  const listContainer = document.getElementById('facility-list');

  const renderMarkers = (filterKategori) => {
    markers.forEach((m) => map.removeLayer(m));
    markers = fasilitas
      .filter((f) => !filterKategori || f.kategori === filterKategori)
      .map((f) =>
        L.marker(f.koordinat)
          .addTo(map)
          .bindPopup(`<strong>${f.nama}</strong><br>${f.alamat}<br><em>${f.kategori}</em>`)
      );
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

  // Filter UI
  const filterContainer = document.getElementById('filter-container');
  if (filterContainer) {
    const pills = [
      '<button class="filter-pill is-active" data-kat="">Semua</button>',
      ...kategoriFasilitas.map(
        (kat) => `<button class="filter-pill" data-kat="${kat}">${kat}</button>`
      ),
    ];
    filterContainer.innerHTML = pills.join('');

    filterContainer.addEventListener('click', (e) => {
      if (e.target.matches('.filter-pill')) {
        const selected = e.target.dataset.kat || '';
        const willClear = selected === activeKategori; // toggle on/off
        activeKategori = willClear ? '' : selected;

        filterContainer
          .querySelectorAll('.filter-pill')
          .forEach((btn) => btn.classList.toggle('is-active', btn.dataset.kat === activeKategori));

        // Always keep "Semua" highlighted when none is active
        const allBtn = filterContainer.querySelector('.filter-pill[data-kat=""]');
        if (allBtn) allBtn.classList.toggle('is-active', activeKategori === '');

        renderMarkers(activeKategori || undefined);
        renderList(activeKategori || undefined);
      }
    });
  }
})();
