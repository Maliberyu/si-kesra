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
       — implementasi ada di partials/peta-wilayah.blade.php
    ═══════════════════════════════ */
    function initLeafletPeta() {
      if (typeof initPetaAdmin === 'function') initPetaAdmin();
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
