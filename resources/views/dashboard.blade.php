<x-app-layout>
  {{-- SECTION PARTIALS - ditampilkan bergantian via showMenu() --}}
  @include('partials.data-penduduk')
  @include('partials.statistik-desa')
  @include('partials.peta-wilayah')
  @include('partials.jadwal-kajian')
  @include('partials.koperasi-bumdes')
  @include('partials.layanan-posyandu')
  @include('partials.penerima-bantuan')
  @include('partials.program-mbg')
  @include('partials.surat-menyurat')
  @include('partials.profil-desa-form', ['profil' => $profilDesa ?? null])

  {{-- CDN Libraries --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css"/>
  <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

  <script>
    /* ═══════════════════════════════
       SHOW/HIDE MENU SECTIONS
    ═══════════════════════════════ */
    function showMenu(menuId) {
      document.querySelectorAll('.menu-content').forEach(el => el.classList.add('hidden'));
      const target = document.getElementById(menuId);
      if (target) {
        target.classList.remove('hidden');
        if (menuId === 'petaWilayah') setTimeout(initLeafletPeta, 150);
      }
      // Update URL without reload
      const url = new URL(window.location.href);
      url.searchParams.set('tab', menuId);
      history.replaceState(null, '', url.toString());
    }

    /* ═══════════════════════════════
       INIT ON DOM READY
    ═══════════════════════════════ */
    document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const tab = urlParams.get('tab') || 'dataPenduduk';
      showMenu(tab);

      // Counter animation
      document.querySelectorAll('.counter').forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target')) || 0;
        let current = 0;
        const increment = target / 60;
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            counter.textContent = target.toLocaleString('id-ID');
            clearInterval(timer);
          } else {
            counter.textContent = Math.ceil(current).toLocaleString('id-ID');
          }
        }, 20);
      });

      // Chart statistik dusun
      const ctxDusun = document.getElementById('chartPendudukDusun');
      if (ctxDusun) {
        const labels = @json($dusunLabels);
        const data   = @json($dusunData);
        new Chart(ctxDusun, {
          type: 'bar',
          data: {
            labels,
            datasets: [{
              label: 'Jumlah Penduduk',
              data,
              backgroundColor: ['#f97316','#3b82f6','#10b981','#a855f7'],
              borderRadius: 6,
              borderSkipped: false,
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  label: ctx => ctx.raw.toLocaleString('id-ID') + ' jiwa'
                }
              }
            },
            scales: {
              x: { grid: { display: false } },
              y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } }
            },
            animation: { duration: 1000, easing: 'easeOutQuart' }
          }
        });
      }
    });

    /* ═══════════════════════════════
       PETA WILAYAH (LEAFLET)
    ═══════════════════════════════ */
    let leafletPetaInitialized = false;
    function initLeafletPeta() {
      if (leafletPetaInitialized) return;
      const mapContainer = document.getElementById('mapPeta');
      if (!mapContainer || mapContainer.clientHeight === 0) return;

      const map = L.map('mapPeta').setView([-7.5, 110.75], 12);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);

      const markers = L.markerClusterGroup();
      const wilayahData = @json($petaWilayah);
      const colorMap = { 'DUSUN':'blue','POSYANDU':'green','RW':'orange','RT':'violet','LAINNYA':'grey' };

      if (wilayahData.length === 0) {
        L.popup().setLatLng(map.getCenter()).setContent('<b>Belum ada data wilayah.</b>').openOn(map);
      } else {
        wilayahData.forEach(w => {
          if (!w.latitude || !w.longitude) return;
          const color = colorMap[w.jenis_wilayah] || 'red';
          const icon = L.icon({
            iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
            iconSize: [25,41], iconAnchor: [12,41], popupAnchor: [1,-34], shadowSize: [41,41]
          });
          let popup = `<div style="min-width:180px">
            <b style="font-size:14px">${w.nama_wilayah}</b><br>
            <span style="font-size:12px;color:#64748b">${w.jenis_wilayah||'-'}</span><br>
            <span style="font-size:11px">Lat: ${Number(w.latitude).toFixed(6)}, Lng: ${Number(w.longitude).toFixed(6)}</span>`;
          if (w.poto) {
            popup += `<br><img src="/desa/public/storage/${w.poto}" style="width:100%;margin-top:6px;border-radius:6px">`;
          }
          if (w.deskripsi) popup += `<p style="font-size:12px;margin-top:4px;color:#475569">${w.deskripsi}</p>`;
          popup += `<div style="margin-top:8px;display:flex;gap:6px">
            <a href="https://www.openstreetmap.org/?mlat=${w.latitude}&mlon=${w.longitude}#map=18/${w.latitude}/${w.longitude}" target="_blank" style="background:#16a34a;color:#fff;padding:3px 10px;border-radius:20px;font-size:11px;text-decoration:none">OSM</a>
            <a href="https://www.google.com/maps?q=&layer=c&cbll=${w.latitude},${w.longitude}" target="_blank" style="background:#dc2626;color:#fff;padding:3px 10px;border-radius:20px;font-size:11px;text-decoration:none">Street View</a>
          </div></div>`;
          L.marker([w.latitude, w.longitude], { icon }).bindPopup(popup).addTo(markers);
        });
        map.addLayer(markers);
        if (markers.getLayers().length > 0) map.fitBounds(markers.getBounds().pad(0.1));
      }

      // Klik peta → isi koordinat form
      map.on('click', e => {
        const latInput = document.getElementById('input-latitude');
        const lngInput = document.getElementById('input-longitude');
        if (latInput && lngInput) {
          latInput.value = e.latlng.lat.toFixed(8);
          lngInput.value = e.latlng.lng.toFixed(8);
          if (window.tempMarker) map.removeLayer(window.tempMarker);
          window.tempMarker = L.marker([e.latlng.lat, e.latlng.lng]).addTo(map);
        }
      });

      setTimeout(() => map.invalidateSize(), 100);
      leafletPetaInitialized = true;
      window.mapInstance = map;
    }

    /* ═══════════════════════════════
       GPS LOCATION
    ═══════════════════════════════ */
    function getCurrentLocation() {
      const status = document.getElementById('location-status');
      const latInput = document.getElementById('input-latitude');
      const lngInput = document.getElementById('input-longitude');
      if (!navigator.geolocation) {
        status.textContent = 'Geolokasi tidak didukung browser ini.';
        return;
      }
      status.textContent = 'Mengambil lokasi GPS...';
      status.className = 'text-xs text-blue-600';
      navigator.geolocation.getCurrentPosition(pos => {
        latInput.value = pos.coords.latitude.toFixed(8);
        lngInput.value = pos.coords.longitude.toFixed(8);
        status.textContent = 'Lokasi berhasil diambil!';
        status.className = 'text-xs text-green-600';
        if (window.mapInstance) {
          if (window.currentLocationMarker) window.mapInstance.removeLayer(window.currentLocationMarker);
          window.currentLocationMarker = L.marker([pos.coords.latitude, pos.coords.longitude])
            .addTo(window.mapInstance).bindPopup('Lokasi Anda').openPopup();
          window.mapInstance.setView([pos.coords.latitude, pos.coords.longitude], 16);
        }
      }, err => {
        const msgs = { 1: 'Izin lokasi ditolak.', 2: 'Lokasi tidak tersedia.', 3: 'Timeout.' };
        status.textContent = msgs[err.code] || 'Gagal mengambil lokasi.';
        status.className = 'text-xs text-red-600';
      }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
    }

    /* ═══════════════════════════════
       POSYANDU TOGGLE ANAK FORM
    ═══════════════════════════════ */
    function toggleAnakForm(pesertaId) {
      document.getElementById('anak-form-' + pesertaId)?.classList.toggle('hidden');
    }
  </script>
</x-app-layout>
