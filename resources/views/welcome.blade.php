<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Si-Kesra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --sky-blue: #A7C7E7;
            --pale-cream: #FCF6D9;
            --warm-orange: #CC6633;
            --warm-tan: #D4A574;
            --forest-green: #1A5F3A;
            --forest-green-dark: #14532D;
            --soft-cream-alt: #F8F0E8;
        }

        .bg-sky-blue { background-color: var(--sky-blue); }
        .bg-pale-cream { background-color: var(--pale-cream); }
        .bg-warm-orange { background-color: var(--warm-orange); }
        .bg-warm-tan { background-color: var(--warm-tan); }
        .bg-forest-green { background-color: var(--forest-green); }
        .bg-forest-green-dark { background-color: var(--forest-green-dark); }
        .bg-soft-cream-alt { background-color: var(--soft-cream-alt); }

        .text-warm-orange { color: var(--warm-orange); }
        .text-forest-green { color: var(--forest-green); }

        .hover\:bg-warm-orange:hover { background-color: var(--warm-orange); }
        .hover\:text-warm-orange:hover { color: var(--warm-orange); }

        /* Mobile Menu Toggle */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .mobile-menu.open {
            max-height: 500px;
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-pale-cream text-gray-800 min-h-screen">
    
    <!-- Header / Nav -->
    <header class="bg-forest-green text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <h1 class="text-xl md:text-2xl font-bold">Si-Kesra</h1>
                
                <!-- Hamburger Button (Mobile) -->
                <button id="menuToggle" class="md:hidden text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-base lg:text-lg">
                    <a href="#" class="hover:text-warm-orange transition font-medium">Beranda</a>
                    <a href="#profil" class="hover:text-warm-orange transition font-medium">Profil Kesra</a>
                    <a href="#kegiatan" class="hover:text-warm-orange transition font-medium">Kegiatan</a>
                     <a href="{{ route('login') }}" class="bg-warm-orange hover:opacity-90 px-6 py-2 rounded-lg font-medium transition">Masuk</a>
                </nav>
            </div>

            <!-- Mobile Nav Menu -->
            <nav id="mobileMenu" class="mobile-menu md:hidden">
                <div class="flex flex-col gap-3 pt-4 pb-2">
                    <a href="#" class="hover:text-warm-orange transition font-medium py-2">Beranda</a>
                    <a href="#profil" class="hover:text-warm-orange transition font-medium py-2">Profil Kesra</a>
                    <a href="#kegiatan" class="hover:text-warm-orange transition font-medium py-2">Kegiatan</a>
                    <a href="#" class="bg-warm-orange hover:opacity-90 px-6 py-2 rounded-lg font-medium transition text-center">Masuk</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-b from-sky-blue to-warm-orange text-white py-16 md:py-32 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-40"></div>
        <div class="container mx-auto px-4 md:px-6 text-center relative z-10">
            <h2 class="text-2xl md:text-4xl lg:text-6xl font-bold mb-4 md:mb-6">
                Selamat Datang di Website Sistem Informasi Kesra
            </h2>
            <p class="text-base md:text-xl lg:text-2xl max-w-4xl mx-auto opacity-90">
                Transparansi informasi pemerintahan desa untuk masyarakat yang lebih sejahtera, lestari, dan harmonis
            </p>
        </div>
    </section>

    <!-- Grid Modul Beranda -->
    <section class="container mx-auto px-4 md:px-6 py-12 md:py-16">
        <h2 class="text-2xl md:text-3xl font-bold text-center text-forest-green mb-8 md:mb-12">
            Informasi Utama Kesra
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">

            <!-- Profil Desa -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Profil Kesra</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Sejarah, visi misi, struktur organisasi, dan aparatur desa.</p>
                <a href="#profil" class="text-warm-orange font-medium hover:underline">Lihat Selengkapnya →</a>
            </div>

            <!-- Statistik Kependudukan -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Statistik</h3>
                <p class="text-sm md:text-base text-gray-600 mb-3 md:mb-4">
                    Jumlah Kartu Keluarga: <strong>1.245 KK</strong><br>
                    Jumlah Dusun: <strong>4 Dusun</strong>
                </p>
                <a href="javascript:void(0)" onclick="openStatistik()" class="text-warm-orange font-medium hover:underline">
                    Detail Statistik →
                </a>
            </div>

            <!-- Peta Wilayah -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Peta Wilayah</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Pemetaan geografis desa, batas wilayah, dan lokasi penting.</p>
                <a href="#" class="text-warm-orange font-medium hover:underline">Buka Peta →</a>
            </div>

            <!-- Koperasi / BUMDes -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Koperasi & BUMDes</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Informasi usaha milik desa dan program ekonomi masyarakat.</p>
                <a href="#" class="text-warm-orange font-medium hover:underline">Lihat Program →</a>
            </div>

            <!-- Jadwal Kajian Bulanan -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Jadwal Kajian Bulanan</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Agenda kegiatan rutin, musyawarah, dan pengajian desa.</p>
                <a href="javascript:void(0)" onclick="openKajian()" class="text-warm-orange font-medium hover:underline">
                    Detail Kajian →
                </a>
            </div>

            <!-- Posyandu -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Layanan Posyandu</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Jadwal, data balita, dan kesehatan ibu & anak.</p>
                <a href="#" class="text-warm-orange font-medium hover:underline">Informasi Posyandu →</a>
            </div>

            <!-- Penerima PKH/BPNT -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Penerima Bantuan Bansos</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Daftar transparan penerima bantuan sosial dari pemerintah.</p>
                <a href="javascript:void(0)" onclick="openBantuanModal()" class="text-warm-orange font-medium hover:underline">
                    Lihat Daftar →
                </a>
            </div>

            <!-- Serapan MBG -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 hover:shadow-xl transition hover:border-warm-orange border-2 border-transparent">
                <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-3 md:mb-4">Program Makan Bergizi Gratis (MBG)</h3>
                <p class="text-sm md:text-base text-gray-600 mb-4 md:mb-6">Monitoring realisasi dan serapan program gizi nasional di desa.</p>
                 <a href="javascript:void(0)" onclick="openPersentaseMbg()" class="text-warm-orange font-medium hover:underline">
                    Lihat Daftar →
                </a>
            </div>

        </div>
    </section>

    <!-- Section Profil Desa -->
    <section id="profil" class="bg-soft-cream-alt py-12 md:py-16">
        <div class="container mx-auto px-4 md:px-6">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-forest-green mb-8 md:mb-12">
                Profil Kesra
            </h2>
            <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
                <div>
                    <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-4 md:mb-6">Visi & Misi Desa</h3>
                    <p class="text-sm md:text-base text-gray-700 mb-3 md:mb-4">
                        <strong>Visi:</strong> Terwujudnya Desa yang Mandiri, Sejahtera, dan Berbudaya
                    </p>
                    <p class="text-sm md:text-base text-gray-700">
                        Misi kami meliputi peningkatan kesejahteraan masyarakat, pelestarian budaya lokal, pengelolaan sumber daya alam berkelanjutan, serta transparansi pemerintahan desa.
                    </p>
                </div>
                <div class="flex justify-center">
                    <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                        <span class="text-gray-500">Gambar Desa</span>
                    </div>
                </div>
            </div>

            <div class="mt-12 md:mt-16 grid md:grid-cols-2 gap-8 md:gap-12 items-center">
                <div class="order-2 md:order-1">
                    <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                        <span class="text-gray-500">Sejarah Desa</span>
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-4 md:mb-6">Sejarah Desa</h3>
                    <p class="text-sm md:text-base text-gray-700">
                        Desa kami berdiri sejak zaman kolonial dengan tradisi rumah adat dan gotong royong yang kuat. Hingga kini, kami terus melestarikan warisan budaya leluhur sambil menatap masa depan yang lebih modern.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Kegiatan Desa -->
    <section id="kegiatan" class="py-12 md:py-16 bg-pale-cream">
        <div class="container mx-auto px-4 md:px-6">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-forest-green mb-8 md:mb-12">
                Kegiatan Masyarakat Desa
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">Gotong Royong</span>
                    </div>
                    <div class="p-4 md:p-6">
                        <h4 class="text-lg md:text-xl font-semibold text-forest-green mb-2">Gotong Royong & Kerja Bakti</h4>
                        <p class="text-sm md:text-base text-gray-600">Tradisi membersihkan lingkungan bersama untuk menjaga kebersihan dan kerukunan desa.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">Musyawarah</span>
                    </div>
                    <div class="p-4 md:p-6">
                        <h4 class="text-lg md:text-xl font-semibold text-forest-green mb-2">Musyawarah & Pertemuan Bulanan</h4>
                        <p class="text-sm md:text-base text-gray-600">Rapat PKK, karang taruna, dan musyawarah desa untuk membahas pembangunan bersama.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">Permainan Tradisional</span>
                    </div>
                    <div class="p-4 md:p-6">
                        <h4 class="text-lg md:text-xl font-semibold text-forest-green mb-2">Permainan Tradisional Anak Desa</h4>
                        <p class="text-sm md:text-base text-gray-600">Melestarikan permainan tradisional agar generasi muda tetap mengenal budaya lokal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-forest-green-dark text-white py-6 md:py-8 mt-12 md:mt-16">
        <div class="container mx-auto px-4 md:px-6 text-center">
            <p class="mb-2 text-sm md:text-base">© 2026 Pemerintah Desa. All rights reserved.</p>
            <p class="text-xs md:text-sm opacity-80">Membangun Desa yang Hijau, Harmonis, dan Sejahtera Bersama</p>
        </div>
    </footer>

    <!-- MODAL STATISTIK -->
    <div id="modalStatistik" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-4 md:p-6 relative">
            <button onclick="closeStatistik()" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl z-10">
                ✕
            </button>

            <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-4">
                Grafik Statistik Kependudukan
            </h3>

            <div class="bg-gray-50 p-3 md:p-4 rounded-lg mb-4">
                <canvas id="statistikChart" height="180"></canvas>
            </div>

            <div class="mb-3 text-center">
                <p class="text-xs md:text-sm text-gray-500">Total Penduduk</p>
                <p id="totalPenduduk" class="text-2xl md:text-3xl font-bold text-forest-green">
                    0 Jiwa
                </p>
            </div>

            <div class="flex flex-wrap gap-2 mb-4 justify-center">
                <button onclick="loadDusun(1)" class="dusun-btn px-3 py-1.5 rounded-lg bg-warm-orange text-white text-sm">
                    Dusun 1
                </button>
                <button onclick="loadDusun(2)" class="dusun-btn px-3 py-1.5 rounded-lg bg-gray-200 text-gray-700 text-sm">
                    Dusun 2
                </button>
                <button onclick="loadDusun(3)" class="dusun-btn px-3 py-1.5 rounded-lg bg-gray-200 text-gray-700 text-sm">
                    Dusun 3
                </button>
                <button onclick="loadDusun(4)" class="dusun-btn px-3 py-1.5 rounded-lg bg-gray-200 text-gray-700 text-sm">
                    Dusun 4
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL BANTUAN -->
    <div id="modalBantuan" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto p-4 md:p-6 relative">
            <button onclick="closeBantuan()" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl z-10">
                ✕
            </button>

            <h3 class="text-xl md:text-2xl font-semibold text-forest-green mb-4">
                Daftar Penerima Bantuan Sosial
            </h3>

            <div class="flex flex-wrap gap-2 mb-4">
                <button onclick="filterBantuan('ALL')" class="bantuan-btn bg-warm-orange text-white px-3 py-1.5 rounded-lg text-xs md:text-sm">
                    Semua
                </button>
                <button onclick="filterBantuan('PKH')" class="bantuan-btn bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs md:text-sm">
                    PKH
                </button>
                <button onclick="filterBantuan('BPNT')" class="bantuan-btn bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs md:text-sm">
                    BPNT
                </button>
                <button onclick="filterBantuan('BPJS')" class="bantuan-btn bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs md:text-sm">
                    BPJS
                </button>
                <button onclick="filterBantuan('KIP')" class="bantuan-btn bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs md:text-sm">
                    KIP
                </button>
            </div>

            <div class="overflow-x-auto -mx-4 md:mx-0">
                <table class="w-full text-xs md:text-sm border-collapse min-w-[500px]">
                    <thead>
                        <tr class="bg-green-50 text-gray-700">
                            <th class="px-2 md:px-4 py-2 text-left">Nama</th>
                            <th class="px-2 md:px-4 py-2 text-left">Dusun</th>
                            <th class="px-2 md:px-4 py-2 text-center">Jenis Bantuan</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBantuan" class="text-gray-700">
                        <!-- diisi JS -->
                    </tbody>
                </table>
            </div>
       
            <div class="bg-gray-50 p-3 md:p-4 rounded-lg my-4">
                <canvas id="grafikBantuanDusun" height="140"></canvas>
            </div>

            <div class="text-center mb-3">
                <p class="text-xs md:text-sm text-gray-500">Total Penerima Bantuan</p>
                <p id="totalBantuan" class="text-2xl md:text-3xl font-bold text-forest-green transition-all">
                    0 Orang
                </p>
            </div>
        </div>
    </div>

   <!-- Modal script Statistik Kependudukan -->
   <script>
let chartStatistik = null;

function openStatistik() {
    document.getElementById('modalStatistik').classList.remove('hidden');
    loadDusun(1); // muat Dusun 1 saat pertama kali
}

function loadDusun(dusun) {
    // Update tombol aktif
    document.querySelectorAll('.dusun-btn').forEach(btn => {
        btn.classList.remove('bg-warm-orange', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    const clickedBtn = event?.target;
    if (clickedBtn) {
        clickedBtn.classList.add('bg-warm-orange', 'text-white');
        clickedBtn.classList.remove('bg-gray-200', 'text-gray-700');
    }

    // Ambil data dari API
    const baseUrl = window.location.origin + '/desa/public';
    fetch(`${baseUrl}/api/statistik-dusun?dusun=${dusun}`)
        .then(res => res.json())
        .then(data => {
            // Update total
            document.getElementById('totalPenduduk').textContent = 
                new Intl.NumberFormat('id-ID').format(data.total) + ' Jiwa';

            // Hancurkan chart lama
            if (chartStatistik) {
                chartStatistik.destroy();
            }

            const ctx = document.getElementById('statistikChart').getContext('2d');
            chartStatistik = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Jumlah Jiwa',
                        data: data.data,
                        backgroundColor: [
                            '#3b82f6', // Laki-laki
                            '#ec4899', // Perempuan
                            '#f59e0b', // Balita
                            '#10b981', // Lansia
                            '#ef4444', // Janda
                            '#6366f1', // Duda
                            '#fb7185', // Ibu Hamil
                            '#22c55e'  // Ibu Menyusui
                        ],
                        borderRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    animation: {
                        duration: 1200,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: c => c.raw + ' orang'
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        })
        .catch(err => {
            console.error('Gagal muat statistik:', err);
            document.getElementById('totalPenduduk').textContent = 'Gagal memuat data';
        });
}

function closeStatistik() {
    document.getElementById('modalStatistik').classList.add('hidden');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js  "></script>
<!-- modal   bantuan  -->
<script>
let chartInstance = null;

function loadBantuanData(jenis = 'ALL') {
    // ✅ BASE URL DINAMIS SESUAI LOKASI SAAT INI
      const apiBase = window.location.origin + '/desa/public/api/bantuan';
    const url = apiBase + '?jenis=' + encodeURIComponent(jenis);


    fetch(url)
        .then(res => {
            if (!res.ok) {
                throw new Error(`HTTP error! status: ${res.status}`);
            }
            return res.json();
        })
        .then(data => {
            // === ISI TABEL ===
            const tbody = document.getElementById('tabelBantuan');
            if (!tbody) {
                console.error('Elemen #tabelBantuan tidak ditemukan!');
                return;
            }
            tbody.innerHTML = '';

            if (!data.penerima || data.penerima.length === 0) {
                tbody.innerHTML = `<tr><td colspan="3" class="text-center py-4 text-gray-500">Tidak ada data</td></tr>`;
            } else {
                data.penerima.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b hover:bg-orange-50';
                    tr.innerHTML = `
                        <td class="px-4 py-2 font-medium">${item.nama || '-'}</td>
                        <td class="px-4 py-2">${item.dusun || '-'}</td>
                        <td class="px-4 py-2 text-center">
                           <span class="px-2 py-1 rounded-full text-xs font-bold ${
                            item.jenis === 'PKH'  ? 'bg-orange-100 text-orange-700' :
                            item.jenis === 'BPNT' ? 'bg-emerald-100 text-emerald-700' :
                            item.jenis === 'BPJS' ? 'bg-sky-100 text-sky-700' :
                            item.jenis === 'KIP'  ? 'bg-purple-100 text-purple-700' :
                            'bg-gray-100 text-gray-700'
                        }">
                            ${item.jenis || '-'}
                        </span>

                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            // === UPDATE TOTAL ===
            const totalEl = document.getElementById('totalBantuan');
            if (totalEl) {
                totalEl.textContent = new Intl.NumberFormat('id-ID').format(data.total || 0) + ' Orang';
            }

            // === UPDATE GRAFIK ===
            const canvas = document.getElementById('grafikBantuanDusun');
            if (!canvas) {
                console.warn('Canvas #grafikBantuanDusun tidak ditemukan');
                return;
            }

            const ctx = canvas.getContext('2d');

            // Hancurkan chart lama
            if (chartInstance) {
                chartInstance.destroy();
            }

            if (data.grafik && data.grafik.labels && data.grafik.labels.length > 0) {
                chartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.grafik.labels,
                        datasets: [{
                            label: 'Jumlah Penerima',
                            data: data.grafik.data,
                            backgroundColor: '#4ade80',
                            borderColor: '#22c55e',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            } else {
                // Tampilkan pesan "tidak ada data"
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.font = '16px sans-serif';
                ctx.fillStyle = '#9ca3af';
                ctx.textAlign = 'center';
                ctx.fillText('Tidak ada data per dusun', canvas.width / 2, canvas.height / 2);
            }
        })
        .catch(err => {
            console.error('Gagal muat data bantuan:', err);
            const tbody = document.getElementById('tabelBantuan');
            if (tbody) {
                tbody.innerHTML = `<tr><td colspan="3" class="text-center py-4 text-red-500">Gagal memuat data: ${err.message}</td></tr>`;
            }
        });
}

// Fungsi filter tombol
function filterBantuan(jenis) {
    // Update active button
    document.querySelectorAll('.bantuan-btn').forEach(btn => {
        btn.classList.remove('bg-warm-orange', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    // Ambil tombol yang diklik
    const clickedBtn = event.target;
    clickedBtn.classList.remove('bg-gray-200', 'text-gray-700');
    clickedBtn.classList.add('bg-warm-orange', 'text-white');

    loadBantuanData(jenis);
}

// Saat modal dibuka
function openBantuanModal() {
    const modal = document.getElementById('modalBantuan');
    if (modal) {
        modal.classList.remove('hidden');
        loadBantuanData('ALL');
    }
}

function closeBantuan() {
    const modal = document.getElementById('modalBantuan');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Tutup modal saat klik di luar
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalBantuan');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeBantuan();
        });
    }
});
</script>
<!-- Modal script Kajian Bulanan -->
<script>
function loadKajianData(filter = 'semua') {
    const apiBase = window.location.origin + '/desa/public/api/kajian';
    const url = apiBase + '?filter=' + encodeURIComponent(filter);

    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            const tbody = document.getElementById('tabelKajian');
            if (!tbody) {
                console.error('Elemen #tabelKajian tidak ditemukan!');
                return;
            }
            tbody.innerHTML = '';

            if (!data.kajian || data.kajian.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-3 text-center text-gray-500">Tidak ada data kajian.</td></tr>`;
            } else {
                data.kajian.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b hover:bg-purple-50';
                    tr.innerHTML = `
                        <td class="px-4 py-3">${item.tema || '-'}</td>
                        <td class="px-4 py-3">${item.tanggal || '-'}</td>
                        <td class="px-4 py-3">${item.pemateri || '-'}</td>
                        <td class="px-4 py-3">${item.lokasi || '-'}</td>
                        <td class="px-4 py-3 text-center">
                           ${item.dokumentasi_path 
                                ? `<img src="${item.dokumentasi_path}" 
                                    alt="Poto kajian" 
                                    class="w-12 h-12 object-cover rounded border border-orange-300 shadow-sm cursor-pointer inline-block"
                                    onclick="window.open('${item.dokumentasi_path}', '_blank')"
                                    loading="lazy">` 
                                : '<span class="text-gray-400">-</span>'}
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            const totalEl = document.getElementById('totalKajian');
            if (totalEl) {
                totalEl.textContent = `${data.total || 0} Kajian`;
            }
        })
        .catch(err => {
            console.error('Gagal muat data kajian:', err);
            const tbody = document.getElementById('tabelKajian');
            if (tbody) {
                tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-3 text-center text-red-500">Gagal memuat: ${err.message}</td></tr>`;
            }
        });
}

// Fungsi filter tombol
function filterKajian(filter) {
    // Update active button
    document.querySelectorAll('.kajian-btn').forEach(btn => {
        btn.classList.remove('bg-warm-orange', 'text-white');
        btn.classList.add('bg-purple-100', 'text-purple-700');
    });
    
    // Ambil tombol yang diklik
    const clickedBtn = event.target;
    clickedBtn.classList.remove('bg-purple-100', 'text-purple-700');
    clickedBtn.classList.add('bg-warm-orange', 'text-white');

    loadKajianData(filter);
}

// Saat modal dibuka
function openKajian() {
    const modal = document.getElementById('modalKajian');
    if (modal) {
        modal.classList.remove('hidden');
        loadKajianData('semua');
    }
}

function closeKajian() {
    const modal = document.getElementById('modalKajian');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Tutup modal saat klik di luar
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalKajian');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeKajian();
        });
    }
});
</script>

<!-- model persentasi mbg -->
 // ========================================
    // JAVASCRIPT
    // ========================================
    <script>
    console.log('🚀 Script loaded!');

    let chartMbg = null; // Variable untuk menyimpan instance chart

    // ========================================
    // TEST DUMMY DATA
    // ========================================

    function testDummyData() {
        console.log('🧪 Loading dummy data...');
        
        // Buka modal dulu
        openPersentaseMbg();
        
        // Dummy data dengan 10 hari
        const dummyData = {
            agregat: {
                sd: 96,
                smp: 94,
                sma: 91,
                bayi: 98
            },
            data: [
                {
                    tanggal: '06 Jan 2026',
                    sd: 95,
                    smp: 92,
                    sma: 88,
                    bayi: 97,
                    balita: 96,
                    ibu_hamil: 99,
                    lansia: 94
                },
                {
                    tanggal: '07 Jan 2026',
                    sd: 96,
                    smp: 93,
                    sma: 90,
                    bayi: 98,
                    balita: 97,
                    ibu_hamil: 100,
                    lansia: 95
                },
                {
                    tanggal: '08 Jan 2026',
                    sd: 94,
                    smp: 91,
                    sma: 87,
                    bayi: 96,
                    balita: 95,
                    ibu_hamil: 98,
                    lansia: 93
                },
                {
                    tanggal: '09 Jan 2026',
                    sd: 97,
                    smp: 95,
                    sma: 92,
                    bayi: 99,
                    balita: 98,
                    ibu_hamil: 100,
                    lansia: 96
                },
                {
                    tanggal: '10 Jan 2026',
                    sd: 98,
                    smp: 96,
                    sma: 93,
                    bayi: 100,
                    balita: 99,
                    ibu_hamil: 100,
                    lansia: 97
                },
                {
                    tanggal: '11 Jan 2026',
                    sd: 95,
                    smp: 94,
                    sma: 89,
                    bayi: 97,
                    balita: 96,
                    ibu_hamil: 99,
                    lansia: 95
                },
                {
                    tanggal: '12 Jan 2026',
                    sd: 96,
                    smp: 92,
                    sma: 91,
                    bayi: 98,
                    balita: 97,
                    ibu_hamil: 100,
                    lansia: 94
                },
                {
                    tanggal: '13 Jan 2026',
                    sd: 97,
                    smp: 95,
                    sma: 90,
                    bayi: 99,
                    balita: 98,
                    ibu_hamil: 100,
                    lansia: 96
                },
                {
                    tanggal: '14 Jan 2026',
                    sd: 99,
                    smp: 96,
                    sma: 92,
                    bayi: 100,
                    balita: 99,
                    ibu_hamil: 100,
                    lansia: 97
                },
                {
                    tanggal: '15 Jan 2026',
                    sd: 99,
                    smp: 95,
                    sma: 0,
                    bayi: 100,
                    balita: 100,
                    ibu_hamil: 100,
                    lansia: 100
                }
            ]
        };
        
        // Render semua
        setTimeout(() => {
            renderRingkasan(dummyData.agregat);
            renderTabel(dummyData.data);
            renderGrafik(dummyData.data);
            renderTotalAgregat(dummyData.agregat);
            console.log('✅ Dummy data loaded!');
        }, 500);
    }

    // ========================================
    // MODAL MBG - OPEN/CLOSE
    // ========================================

    function openPersentaseMbg() {
        console.log('📂 Opening MBG Modal...');
        
        const modal = document.getElementById('modalPersentaseMbg');
        if (!modal) {
            console.error('❌ Modal tidak ditemukan!');
            alert('Error: Modal tidak ditemukan!');
            return;
        }

        // Tampilkan modal
        modal.style.display = 'flex';
        console.log('✅ Modal displayed');
        
        // Set default tanggal
        setDefaultDates();
        
        // Reset tabel dan grafik
        resetTabelMbg();
    }

    function closePersentaseMbg() {
        console.log('🔒 Closing modal...');
        
        const modal = document.getElementById('modalPersentaseMbg');
        if (modal) {
            modal.style.display = 'none';
            console.log('✅ Modal closed');
        }
        
        // Hancurkan chart saat modal ditutup
        if (chartMbg) {
            chartMbg.destroy();
            chartMbg = null;
        }
    }

    // ========================================
    // SET DEFAULT DATES
    // ========================================

    function setDefaultDates() {
        const today = new Date();
        const lastMonth = new Date();
        lastMonth.setMonth(today.getMonth() - 1);
        
        const dariInput = document.getElementById('filterDariMbg');
        const sampaiInput = document.getElementById('filterSampaiMbg');
        
        if (dariInput) {
            dariInput.valueAsDate = lastMonth;
            console.log('📅 Dari:', dariInput.value);
        }
        
        if (sampaiInput) {
            sampaiInput.valueAsDate = today;
            console.log('📅 Sampai:', sampaiInput.value);
        }
    }

    // ========================================
    // RESET TABEL & GRAFIK
    // ========================================

    function resetTabelMbg() {
        const tbody = document.getElementById('tabelPersentaseMbg');
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-8 text-center text-gray-500 border">Klik "Tampilkan Data" untuk memuat informasi</td></tr>';
        }
        
        const ringkasan = document.getElementById('ringkasanPersentase');
        if (ringkasan) {
            ringkasan.innerHTML = '<div class="col-span-4 text-center text-gray-500 py-8">Pilih rentang tanggal dan klik "Tampilkan Data"</div>';
        }
        
        // Reset grafik
        if (chartMbg) {
            chartMbg.destroy();
            chartMbg = null;
        }
    }

    // ========================================
    // LOAD DATA
    // ========================================

    function loadPersentaseMbg() {
        console.log('📊 Loading data...');
        
        const dariInput = document.getElementById('filterDariMbg');
        const sampaiInput = document.getElementById('filterSampaiMbg');
        
        const dari = dariInput?.value;
        const sampai = sampaiInput?.value;
        
        if (!dari || !sampai) {
            alert('⚠️ Pilih rentang tanggal!');
            return;
        }
        
        if (new Date(dari) > new Date(sampai)) {
            alert('⚠️ Tanggal "Dari" tidak boleh lebih besar dari "Sampai"!');
            return;
        }

        showLoadingMbg();

        // URL API
        const baseUrl = window.location.origin + '/desa/public';
        const url = `${baseUrl}/api/serapan-mbg/persentase?dari=${dari}&sampai=${sampai}`;
        
        console.log('🌐 Fetching:', url);
        
        fetch(url)
            .then(res => {
                console.log('📡 Status:', res.status);
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            })
            .then(data => {
                console.log('✅ Data:', data);
                renderRingkasan(data.agregat);
                renderTabel(data.data);
                renderGrafik(data.data); // Tambahan: render grafik
                renderTotalAgregat(data.agregat);
            })
            .catch(err => {
                console.error('❌ Error:', err);
                showErrorMbg(err.message);
            });
    }

    // ========================================
    // RENDER FUNCTIONS
    // ========================================

    function showLoadingMbg() {
        const tbody = document.getElementById('tabelPersentaseMbg');
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-8 text-center text-blue-500 border">⏳ Memuat data...</td></tr>';
        }
    }

    function showErrorMbg(message) {
        const tbody = document.getElementById('tabelPersentaseMbg');
        if (tbody) {
            tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-8 text-center text-red-500 border">❌ Gagal: ${message}</td></tr>`;
        }
    }

    function renderRingkasan(agregat) {
        const ringkasan = document.getElementById('ringkasanPersentase');
        if (!ringkasan) return;
        
        ringkasan.innerHTML = `
            <div class="bg-green-50 p-4 rounded-lg text-center shadow border-2 border-green-200">
                <div class="text-3xl font-bold text-green-700">${agregat.sd || 0}%</div>
                <div class="text-sm text-gray-600 mt-1">SD</div>
            </div>
            <div class="bg-blue-50 p-4 rounded-lg text-center shadow border-2 border-blue-200">
                <div class="text-3xl font-bold text-blue-700">${agregat.smp || 0}%</div>
                <div class="text-sm text-gray-600 mt-1">SMP</div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg text-center shadow border-2 border-purple-200">
                <div class="text-3xl font-bold text-purple-700">${agregat.sma || 0}%</div>
                <div class="text-sm text-gray-600 mt-1">SMA</div>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg text-center shadow border-2 border-orange-200">
                <div class="text-3xl font-bold text-orange-700">${agregat.bayi || 0}%</div>
                <div class="text-sm text-gray-600 mt-1">Bayi</div>
            </div>
        `;
    }

    function renderTabel(data) {
        const tbody = document.getElementById('tabelPersentaseMbg');
        if (!tbody) return;
        
        if (!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-8 text-center text-gray-500 border">📭 Tidak ada data</td></tr>';
            return;
        }
        
        tbody.innerHTML = data.map(row => `
            <tr class="hover:bg-green-50 transition">
                <td class="px-4 py-3 font-medium border">${row.tanggal || '-'}</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.sd || 0)}">${row.sd || 0}%</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.smp || 0)}">${row.smp || 0}%</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.sma || 0)}">${row.sma || 0}%</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.bayi || 0)}">${row.bayi || 0}%</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.balita || 0)}">${row.balita || 0}%</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.ibu_hamil || 0)}">${row.ibu_hamil || 0}%</td>
                <td class="px-4 py-3 text-center border ${getColorClass(row.lansia || 0)}">${row.lansia || 0}%</td>
            </tr>
        `).join('');
    }

    // ========================================
    // RENDER GRAFIK CHART.JS
    // ========================================

    function renderGrafik(data) {
        const canvas = document.getElementById('grafikMbg');
        if (!canvas) {
            console.error('❌ Canvas tidak ditemukan!');
            return;
        }

        const ctx = canvas.getContext('2d');
        
        // Hancurkan chart lama jika ada
        if (chartMbg) {
            chartMbg.destroy();
            chartMbg = null;
        }

        if (!data || data.length === 0) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.font = '16px sans-serif';
            ctx.fillStyle = '#9ca3af';
            ctx.textAlign = 'center';
            ctx.fillText('Tidak ada data untuk ditampilkan', canvas.width / 2, canvas.height / 2);
            console.warn('⚠️ Tidak ada data untuk grafik');
            return;
        }

        console.log('📈 Membuat grafik dengan', data.length, 'data points');

        // Siapkan data untuk chart
        const labels = data.map(row => row.tanggal);
        
        const datasets = [
            {
                label: 'SD',
                data: data.map(row => row.sd || 0),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#22c55e',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'SMP',
                data: data.map(row => row.smp || 0),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'SMA',
                data: data.map(row => row.sma || 0),
                borderColor: '#a855f7',
                backgroundColor: 'rgba(168, 85, 247, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#a855f7',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'Bayi',
                data: data.map(row => row.bayi || 0),
                borderColor: '#f97316',
                backgroundColor: 'rgba(249, 115, 22, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#f97316',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'Balita',
                data: data.map(row => row.balita || 0),
                borderColor: '#eab308',
                backgroundColor: 'rgba(234, 179, 8, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#eab308',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'Ibu Hamil',
                data: data.map(row => row.ibu_hamil || 0),
                borderColor: '#ec4899',
                backgroundColor: 'rgba(236, 72, 153, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ec4899',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'Lansia',
                data: data.map(row => row.lansia || 0),
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.2)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }
        ];

        // Buat chart baru
        chartMbg = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: { 
                                size: 12,
                                weight: 'bold'
                            },
                            boxWidth: 15,
                            boxHeight: 15
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: { size: 14, weight: 'bold' },
                        bodyFont: { size: 13 },
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + '%';
                            }
                        }
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: true
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            },
                            font: { size: 12 },
                            stepSize: 10
                        },
                        title: {
                            display: true,
                            text: 'Persentase Serapan (%)',
                            font: { size: 13, weight: 'bold' },
                            padding: 10
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: true
                        },
                        ticks: {
                            font: { size: 11 },
                            maxRotation: 45,
                            minRotation: 0
                        },
                        title: {
                            display: true,
                            text: 'Tanggal',
                            font: { size: 13, weight: 'bold' },
                            padding: 10
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });

        console.log('✅ Grafik berhasil dibuat dengan', chartMbg.data.datasets.length, 'datasets');
    }

    function renderTotalAgregat(agregat) {
        const totalEl = document.getElementById('totalAgregat');
        if (!totalEl) return;
        
        totalEl.innerHTML = `
            <p class="text-sm text-gray-600 mb-3"> Total Agregat Periode:</p>
            <div class="flex flex-wrap gap-4 justify-center text-sm font-semibold">
                <span>SD: <span class="text-green-700 text-lg">${agregat.sd || 0}%</span></span>
                <span>SMP: <span class="text-blue-700 text-lg">${agregat.smp || 0}%</span></span>
                <span>SMA: <span class="text-purple-700 text-lg">${agregat.sma || 0}%</span></span>
                <span>Bayi: <span class="text-orange-700 text-lg">${agregat.bayi || 0}%</span></span>
            </div>
        `;
    }

    function getColorClass(persen) {
        const p = parseFloat(persen) || 0;
        if (p >= 95) return 'text-green-700 font-bold bg-green-100';
        if (p >= 80) return 'text-yellow-700 font-bold bg-yellow-100';
        return 'text-red-700 font-bold bg-red-100';
    }

    // ========================================
    // EVENT LISTENERS
    // ========================================

    // Tutup dengan klik di luar
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('modalPersentaseMbg');
        if (modal && modal.style.display === 'flex') {
            if (e.target === modal) {
                closePersentaseMbg();
            }
        }
    });

    // Tutup dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('modalPersentaseMbg');
            if (modal && modal.style.display === 'flex') {
                closePersentaseMbg();
            }
        }
    });

    // Log saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ DOM Ready');
        const modal = document.getElementById('modalPersentaseMbg');
        console.log('Modal found:', modal ? '✅ YES' : '❌ NO');
    });
    </script>


</body>
</html>

  <div id="modalPersentaseMbg"
         style="display: none;"
         class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl p-6 relative animate-fade-in max-h-[90vh] overflow-y-auto m-4">
            <!-- Close Button -->
            <button onclick="closePersentaseMbg()"
                    class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-2xl font-bold">
                ✕
            </button>

            <h3 class="text-2xl font-semibold text-green-800 mb-4">
                 Persentase Realisasi Serapan MBG
            </h3>

            <!-- Filter Tanggal -->
            <div class="flex flex-wrap gap-3 mb-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" id="filterDariMbg" 
                           class="border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" id="filterSampaiMbg" 
                           class="border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-green-500">
                </div>
                <button onclick="loadPersentaseMbg()" 
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Tampilkan Data
                </button>
            </div>

            <!-- Ringkasan Persentase -->
            <div >
                
                    Pilih rentang tanggal dan klik "Tampilkan Data"
                
            </div>

            <!-- Tabel Detail -->
            <div class="overflow-x-auto rounded-lg shadow-lg">
                <table class="w-full text-sm border-collapse">
                    <thead style="background: linear-gradient(135deg, #1e7e34 0%, #2d6a3f 100%);" class="text-white">
                        <tr>
                            <th class="px-4 py-3 text-left border-r border-white/20 font-bold">Tanggal</th>
                            <th class="px-4 py-3 text-center border-r border-white/20 font-bold">SD</th>
                            <th class="px-4 py-3 text-center border-r border-white/20 font-bold">SMP</th>
                            <th class="px-4 py-3 text-center border-r border-white/20 font-bold">SMA</th>
                            <th class="px-4 py-3 text-center border-r border-white/20 font-bold">Bayi</th>
                            <th class="px-4 py-3 text-center border-r border-white/20 font-bold">Balita</th>
                            <th class="px-4 py-3 text-center border-r border-white/20 font-bold">Ibu Hamil</th>
                            <th class="px-4 py-3 text-center font-bold">Lansia</th>
                        </tr>
                    </thead>
                    <tbody id="tabelPersentaseMbg" class="text-gray-700 bg-white">
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                Klik "Tampilkan Data" untuk memuat informasi
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Grafik Visualisasi -->
            <div class="mt-6 bg-gray-50 p-4 rounded-lg border-2 border-gray-200">
                <h4 class="text-lg font-semibold text-gray-700 mb-4 text-center">
                    Grafik Persentase Serapan MBG
                </h4>
                <div style="height: 400px; position: relative;">
                    <canvas id="grafikMbg"></canvas>
                </div>
            </div>

            <!-- Total Agregat -->
            <div id="totalAgregat" class="mt-6 pt-4 border-t border-gray-200 text-center">
                <!-- Diisi via JS -->
            </div>
        </div>
    </div>

<!-- MODAL STATISTIK -->
<div id="modalStatistik" 
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 relative animate-fade-in">
        <button onclick="closeStatistik()"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl">
            ✕
        </button>

        <h3 class="text-2xl font-semibold text-forest-green mb-4">
            Grafik Statistik Kependudukan
        </h3>

        <!-- Grafik -->
        <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <canvas id="statistikChart" height="140"></canvas>
        </div>
       <!-- TOTAL PENDUDUK -->
        <div class="mb-3 text-center">
            <p class="text-sm text-gray-500">Total Penduduk</p>
            <p id="totalPenduduk" class="text-3xl font-bold text-forest-green">
                0 Jiwa
            </p>
        </div>


        <!-- MENU DUSUN -->
            <div class="flex flex-wrap gap-2 mb-4">
                <button onclick="loadDusun(1)" 
                    class="dusun-btn px-3 py-1 rounded-lg bg-warm-orange text-white text-sm">
                    Dusun 1
                </button>
                <button onclick="loadDusun(2)" 
                    class="dusun-btn px-3 py-1 rounded-lg bg-gray-200 text-gray-700 text-sm">
                    Dusun 2
                </button>
                <button onclick="loadDusun(3)" 
                    class="dusun-btn px-3 py-1 rounded-lg bg-gray-200 text-gray-700 text-sm">
                    Dusun 3
                </button>
                <button onclick="loadDusun(4)" 
                    class="dusun-btn px-3 py-1 rounded-lg bg-gray-200 text-gray-700 text-sm">
                    Dusun 4
                </button>
            </div>
            


    </div>
</div>

<!-- MODAL BANTUAN PKH & BPNT -->
<div id="modalBantuan"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl p-6 relative animate-fade-in">
        <!-- Close -->
        <button onclick="closeBantuan()"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl">
            ✕
        </button>

        <h3 class="text-2xl font-semibold text-forest-green mb-4">
            Daftar Penerima Bantuan Sosial
        </h3>

        <!-- Filter -->
        <div class="flex flex-wrap gap-2 mb-4 items-center">
            <button onclick="filterBantuan('ALL')" 
                class="bantuan-btn bg-gray-200 text-gray-700 px-3 py-1 rounded-lg text-sm">
                Semua
            </button>

            <button onclick="filterBantuan('PKH')" 
                class="bantuan-btn bg-orange-200 text-orange-700 px-3 py-1 rounded-lg text-sm">
                PKH
            </button>

            <button onclick="filterBantuan('BPNT')" 
                class="bantuan-btn bg-emerald-200 text-emerald-700 px-3 py-1 rounded-lg text-sm">
                BPNT
            </button>

            <button onclick="filterBantuan('BPJS')" 
                class="bantuan-btn bg-sky-200 text-sky-700 px-3 py-1 rounded-lg text-sm">
                BPJS
            </button>

            <button onclick="filterBantuan('KIP')" 
                class="bantuan-btn bg-purple-200 text-purple-700 px-3 py-1 rounded-lg text-sm">
                KIP
            </button>
        </div>

        <!-- TABEL -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-green-50 text-gray-700">
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Dusun</th>
                        <th class="px-4 py-2 text-center">Jenis Bantuan</th>
                    </tr>
                </thead>
                <tbody id="tabelBantuan" class="text-gray-700">
                    <!-- diisi JS -->
                </tbody>
            </table>
        </div>
       
        <div class="bg-gray-50 p-4 rounded-lg mb-4">
                <canvas id="grafikBantuanDusun" height="120"></canvas>
            </div>
             <!-- TOTAL PENERIMA -->
            <div class="text-center mb-3">
                <p class="text-sm text-gray-500">Total Penerima Bantuan</p>
                <p id="totalBantuan"
                class="text-3xl font-bold text-forest-green transition-all">
                    1204 Orang
                </p>
            </div>

    </div>
</div>
<!-- MODAL DOKUMENTASI KAJIAN -->
<div id="modalKajian"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl p-6 relative animate-fade-in">
        <!-- Close Button -->
        <button onclick="closeKajian()"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl font-bold">
            ✕
        </button>

        <h3 class="text-2xl font-semibold text-forest-green mb-4">
            Dokumentasi Kajian Bulanan
        </h3>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-2 mb-4 items-center">
            <span class="text-sm text-gray-600">Tampilkan:</span>
            <button onclick="filterKajian('semua')" 
                class="kajian-btn bg-gray-200 text-gray-700 px-3 py-1 rounded-lg text-sm font-medium">
                Semua
            </button>
            <button onclick="filterKajian('bulan_ini')" 
                class="kajian-btn bg-orange-200 text-orange-700 px-3 py-1 rounded-lg text-sm font-medium">
                Bulan Ini
            </button>
            <button onclick="filterKajian('tahun_ini')" 
                class="kajian-btn bg-orange-300 text-orange-900 px-3 py-1 rounded-lg text-sm font-medium">
                Tahun Ini
            </button>
        </div>

        <!-- TABEL DOKUMENTASI KAJIAN -->
        <div class="overflow-x-auto mb-4">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-forest-green text-white">
                        <th class="px-4 py-2 text-left">Tema</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Pemateri</th>
                        <th class="px-4 py-2 text-left">Lokasi</th>
                        <th class="px-4 py-2 text-center">Dokumentasi</th>
                    </tr>
                </thead>
                <tbody id="tabelKajian" class="text-gray-700">
                    <!-- Diisi via JS -->
                </tbody>
            </table>
        </div>

        <!-- TOTAL KAJIAN -->
        <div class="text-center mt-4 pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-500">Total Kegiatan Kajian Terdokumentasi</p>
            <p id="totalKajian"
               class="text-3xl font-bold text-forest-green transition-all">
                0 Kajian
            </p>
        </div>
    </div>
</div>
<!-- MODAL PERSENTASE SERAPAN MBG -->
<!-- MODAL PERSENTASE SERAPAN MBG -->
