(() => {
  // Populate statistik profil
  const statList = document.getElementById('stat-list');
  if (statList && Array.isArray(desaStats)) {
    statList.innerHTML = desaStats
      .map(
        (stat) =>
          `<span class="chip"><strong>${stat.value}</strong> — ${stat.label}</span>`
      )
      .join('');
  }

  // Render kartu fasilitas
  const facilityContainer = document.getElementById('facility-cards');
  if (facilityContainer && Array.isArray(fasilitas)) {
    facilityContainer.innerHTML = fasilitas
      .slice(0, 6)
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
  }
})();
