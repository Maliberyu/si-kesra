<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Si-Kesra — Sistem Informasi Kesejahteraan Desa</title>

    {{-- PWA --}}
    <link rel="manifest" href="{{ route('pwa.manifest') }}">
    <meta name="theme-color" content="#f97316">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Si-Kesra">

    {{-- iOS Safari --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Si-Kesra">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-152.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('icons/icon-152.png') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">

    {{-- Microsoft / Windows --}}
    <meta name="msapplication-TileImage" content="{{ asset('icons/icon-144.png') }}">
    <meta name="msapplication-TileColor" content="#f97316">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('icons/icon-96.png') }}">
    <link rel="shortcut icon" href="{{ asset('icons/icon-96.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#f0fdf4', 100:'#dcfce7', 500:'#22c55e', 700:'#15803d', 800:'#166534', 900:'#14532d' },
                        accent: { 400:'#fb923c', 500:'#f97316', 600:'#ea580c' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }

        .hero-gradient { background: linear-gradient(135deg, #0f2914 0%, #1a5f3a 50%, #1e7e34 100%); }
        .glass-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .module-card {
            transition: transform .2s, box-shadow .2s;
        }
        .module-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        }
        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px;
            background: #f97316; transition: width .25s;
        }
        .nav-link:hover::after { width: 100%; }

        .counter { display: inline-block; }
        .badge-public {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 10px; border-radius: 9999px; font-size: .7rem; font-weight: 700; letter-spacing: .05em;
        }
        .section-title { position: relative; display: inline-block; }
        .section-title::after {
            content: ''; position: absolute; bottom: -6px; left: 0; width: 48px; height: 3px;
            background: #f97316; border-radius: 2px;
        }
        /* modal */
        .pub-modal { display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(0,0,0,.55); align-items: center; justify-content: center; padding: 1rem; }
        .pub-modal.open { display: flex; }
        .pub-modal-box {
            background: #fff; border-radius: 1rem; width: 100%; max-width: 56rem;
            max-height: 90vh; overflow-y: auto; position: relative; padding: 1.5rem;
            animation: fadeUp .25s ease;
        }
        @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }

        /* Mobile menu */
        #mobile-menu { max-height: 0; overflow: hidden; transition: max-height .3s ease; }
        #mobile-menu.open { max-height: 400px; }

        /* progress bar */
        .prog-bar { height: 8px; border-radius: 4px; background: #e2e8f0; overflow: hidden; }
        .prog-fill { height: 100%; border-radius: 4px; transition: width 1s ease; }
    </style>
</head>
<body class="bg-slate-50 text-gray-800 min-h-screen">

{{-- ═══════════ NAVBAR ═══════════ --}}
<header class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="#" class="flex items-center gap-2.5">
                <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 drop-shadow-sm">
                    <defs>
                        <linearGradient id="wl-bg" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fb923c"/>
                            <stop offset="100%" stop-color="#c2410c"/>
                        </linearGradient>
                        <linearGradient id="wl-gloss" x1="0" y1="0" x2="0" y2="18" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="white" stop-opacity="0.18"/>
                            <stop offset="100%" stop-color="white" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <rect width="40" height="40" rx="9" fill="url(#wl-bg)"/>
                    <rect width="40" height="20" rx="9" fill="url(#wl-gloss)"/>
                    <polyline points="7.5,22 20,8.5 32.5,22" stroke="white" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="20" cy="8.5" r="2.3" fill="white"/>
                    <circle cx="7.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                    <circle cx="32.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                    <path d="M12 22 L12 33.5 L28 33.5 L28 22" stroke="white" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="31" width="3" height="2.5" rx="0.5" fill="white" opacity="0.6"/>
                    <rect x="18.5" y="29" width="3" height="4.5" rx="0.5" fill="white" opacity="0.8"/>
                    <rect x="23" y="27" width="3" height="6.5" rx="0.5" fill="white"/>
                </svg>
                <div>
                    <span class="font-bold text-green-900 text-base leading-tight block">Si-Kesra</span>
                    <span class="text-xs text-gray-500 leading-tight block">Kesejahteraan Desa</span>
                </div>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                <a href="#statistik" class="nav-link hover:text-green-800 transition">Statistik</a>
                <a href="#bansos"    class="nav-link hover:text-green-800 transition">Bansos</a>
                <a href="#kajian"    class="nav-link hover:text-green-800 transition">Kajian</a>
                <a href="#program"   class="nav-link hover:text-green-800 transition">Program</a>
                <a href="#peta"      class="nav-link hover:text-green-800 transition">Peta</a>
            </nav>

            <div class="flex items-center gap-3">
                {{-- Tombol Install PWA (muncul otomatis hanya jika browser support) --}}
                <button id="btn-install-pwa" onclick="installPWA()"
                        class="hidden items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-3 py-2 rounded-lg transition shadow-sm">
                    <i class="fa-solid fa-download text-xs"></i>
                    <span class="hidden sm:inline">Install App</span>
                </button>
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex items-center gap-2 bg-green-800 hover:bg-green-900 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                    <i class="fa-solid fa-right-to-bracket text-xs"></i> Masuk
                </a>
                {{-- Hamburger --}}
                <button id="hamburger" onclick="toggleMenu()" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                    <i class="fa-solid fa-bars text-gray-700"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" class="md:hidden border-t border-gray-100 bg-white">
        <div class="px-4 py-3 space-y-1">
            <a href="#statistik" onclick="toggleMenu()" class="block py-2 px-3 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700">Statistik</a>
            <a href="#bansos"    onclick="toggleMenu()" class="block py-2 px-3 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700">Bansos</a>
            <a href="#kajian"    onclick="toggleMenu()" class="block py-2 px-3 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700">Kajian</a>
            <a href="#program"   onclick="toggleMenu()" class="block py-2 px-3 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700">Program</a>
            <a href="#peta"      onclick="toggleMenu()" class="block py-2 px-3 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700">Peta Wilayah</a>
            <a href="{{ route('login') }}"
               class="block mt-2 py-2 px-3 rounded-lg bg-green-800 text-white text-sm font-semibold text-center">
                <i class="fa-solid fa-right-to-bracket mr-1"></i> Masuk ke Dashboard
            </a>
        </div>
    </div>
</header>

{{-- ═══════════ HERO ═══════════ --}}
<section class="hero-gradient text-white pt-16 pb-24 relative overflow-hidden">
    {{-- Decorative circles --}}
    <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white opacity-5"></div>
    <div class="absolute bottom-0 -left-10 w-52 h-52 rounded-full bg-orange-400 opacity-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="max-w-2xl mb-12">
            <span class="inline-flex items-center gap-1.5 bg-green-700/60 text-green-200 text-xs font-semibold px-3 py-1.5 rounded-full mb-4 border border-green-600/40">
                <i class="fa-solid fa-circle text-[6px] text-green-400"></i> Sistem Aktif &amp; Terpercaya
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mb-4">
                Sistem Informasi<br>Kesejahteraan Desa
            </h1>
            <p class="text-green-200 text-base sm:text-lg leading-relaxed max-w-xl">
                Portal transparansi data pemerintahan desa — penduduk, bantuan sosial, program gizi, dan layanan masyarakat dalam satu platform terpadu.
            </p>
            <div class="flex flex-wrap gap-3 mt-6">
                <a href="#statistik"
                   class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition shadow">
                    <i class="fa-solid fa-chart-bar text-xs"></i> Lihat Statistik
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 border border-white/40 hover:bg-white/10 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition">
                    <i class="fa-solid fa-lock text-xs"></i> Login Admin
                </a>
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass-card rounded-xl p-4 sm:p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-users text-blue-300 text-sm"></i>
                    </div>
                    <span class="text-green-300 text-xs font-medium">Jiwa</span>
                </div>
                <div class="text-3xl font-extrabold counter" data-target="{{ $totalPenduduk }}">0</div>
                <div class="text-green-200 text-sm mt-1">Total Penduduk</div>
            </div>
            <div class="glass-card rounded-xl p-4 sm:p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-orange-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-house text-orange-300 text-sm"></i>
                    </div>
                    <span class="text-green-300 text-xs font-medium">KK</span>
                </div>
                <div class="text-3xl font-extrabold counter" data-target="{{ $totalKK }}">0</div>
                <div class="text-green-200 text-sm mt-1">Kartu Keluarga</div>
            </div>
            <div class="glass-card rounded-xl p-4 sm:p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-map-location-dot text-purple-300 text-sm"></i>
                    </div>
                    <span class="text-green-300 text-xs font-medium">Dusun</span>
                </div>
                <div class="text-3xl font-extrabold counter" data-target="{{ $totalDusun }}">0</div>
                <div class="text-green-200 text-sm mt-1">Jumlah Dusun</div>
            </div>
            <div class="glass-card rounded-xl p-4 sm:p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-hand-holding-heart text-rose-300 text-sm"></i>
                    </div>
                    <span class="text-green-300 text-xs font-medium">Penerima</span>
                </div>
                <div class="text-3xl font-extrabold counter" data-target="{{ $totalBansos }}">0</div>
                <div class="text-green-200 text-sm mt-1">Penerima Bansos</div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ MODULE CARDS ═══════════ --}}
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-10">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Layanan Informasi Publik</h2>
        <p class="text-gray-500 mt-2 text-sm sm:text-base">Akses data dan program desa secara transparan tanpa perlu login</p>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5">
        @php
        $modules = [
            ['icon'=>'fa-chart-pie',        'color'=>'bg-blue-50 text-blue-600',    'label'=>'Statistik',      'sub'=>'Data kependudukan',      'href'=>'#statistik'],
            ['icon'=>'fa-hand-holding-heart','color'=>'bg-rose-50 text-rose-600',   'label'=>'Bansos',         'sub'=>'Penerima PKH, BPNT, KIP', 'href'=>'#bansos'],
            ['icon'=>'fa-kaaba',            'color'=>'bg-purple-50 text-purple-600','label'=>'Kajian',         'sub'=>'Jadwal & dokumentasi',    'href'=>'#kajian'],
            ['icon'=>'fa-bowl-food',        'color'=>'bg-orange-50 text-orange-600','label'=>'Program MBG',    'sub'=>'Makan bergizi gratis',     'href'=>'#program'],
            ['icon'=>'fa-stethoscope',      'color'=>'bg-teal-50 text-teal-600',    'label'=>'Posyandu',       'sub'=>'Kegiatan bulan ini',       'href'=>'#posyandu'],
            ['icon'=>'fa-store',            'color'=>'bg-amber-50 text-amber-600',  'label'=>'BUMDes',         'sub'=>'Unit usaha desa',           'href'=>'#program'],
            ['icon'=>'fa-map-location-dot', 'color'=>'bg-green-50 text-green-700',  'label'=>'Peta Wilayah',   'sub'=>'Koordinat & wilayah',      'href'=>'#peta'],
            ['icon'=>'fa-envelope-open-text','color'=>'bg-slate-50 text-slate-600', 'label'=>'Surat Menyurat', 'sub'=>'Arsip surat desa',          'href'=> route('login')],
        ];
        @endphp
        @foreach($modules as $m)
        <a href="{{ $m['href'] }}" class="module-card bg-white rounded-xl border border-gray-100 shadow-sm p-4 sm:p-5 flex flex-col items-center text-center gap-3">
            <div class="w-12 h-12 rounded-xl {{ $m['color'] }} flex items-center justify-center text-xl shadow-sm">
                <i class="fa-solid {{ $m['icon'] }}"></i>
            </div>
            <div>
                <div class="font-semibold text-gray-800 text-sm sm:text-base">{{ $m['label'] }}</div>
                <div class="text-xs text-gray-500 mt-0.5">{{ $m['sub'] }}</div>
            </div>
        </a>
        @endforeach
    </div>
</section>

{{-- ═══════════ STATISTIK ═══════════ --}}
<section id="statistik" class="bg-white py-16 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="mb-10">
            <h2 class="section-title text-2xl font-bold text-gray-900">Statistik Kependudukan</h2>
            <p class="text-gray-500 text-sm mt-4">Distribusi penduduk per dusun dan demografi desa</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Bar chart --}}
            <div class="lg:col-span-2 bg-slate-50 rounded-2xl p-5 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-700 text-sm">Penduduk per Dusun</h3>
                    <span class="text-xs text-gray-400 font-medium">Jiwa</span>
                </div>
                <div style="height:240px; position:relative;">
                    <canvas id="chartDusunPublik"></canvas>
                </div>
            </div>
            {{-- Donut + detail --}}
            <div class="bg-slate-50 rounded-2xl p-5 sm:p-6 border border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm mb-4">Jenis Kelamin</h3>
                <div style="height:160px; position:relative;" class="mb-4">
                    <canvas id="chartGenderPublik"></canvas>
                </div>
                <div class="space-y-3 mt-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Laki-laki</span>
                        <span class="font-bold text-gray-800">{{ number_format($totalLaki) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-pink-400 inline-block"></span> Perempuan</span>
                        <span class="font-bold text-gray-800">{{ number_format($totalPerempuan) }}</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2 flex items-center justify-between text-sm font-semibold">
                        <span class="text-gray-600">Total</span>
                        <span class="text-green-700">{{ number_format($totalLaki + $totalPerempuan) }} Jiwa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ BANSOS ═══════════ --}}
<section id="bansos" class="py-16 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="mb-8">
        <h2 class="section-title text-2xl font-bold text-gray-900">Transparansi Bantuan Sosial</h2>
        <p class="text-gray-500 text-sm mt-4">Data penerima bantuan sosial aktif tahun {{ date('Y') }}</p>
    </div>

    {{-- Stats bansos --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        @php
        $bansosCards = [
            ['label'=>'PKH',  'count'=>$pkhCount,  'color'=>'bg-orange-50 border-orange-200 text-orange-700', 'icon'=>'fa-house-chimney-user'],
            ['label'=>'BPNT', 'count'=>$bpntCount, 'color'=>'bg-emerald-50 border-emerald-200 text-emerald-700','icon'=>'fa-basket-shopping'],
            ['label'=>'BPJS', 'count'=>$bpjsCount, 'color'=>'bg-sky-50 border-sky-200 text-sky-700',          'icon'=>'fa-notes-medical'],
            ['label'=>'KIP',  'count'=>$kipCount,  'color'=>'bg-purple-50 border-purple-200 text-purple-700', 'icon'=>'fa-graduation-cap'],
        ];
        @endphp
        @foreach($bansosCards as $bc)
        <div class="bg-white rounded-xl border {{ $bc['color'] }} p-4 flex items-center gap-3 shadow-sm">
            <div class="w-9 h-9 rounded-lg {{ $bc['color'] }} flex items-center justify-center text-sm">
                <i class="fa-solid {{ $bc['icon'] }}"></i>
            </div>
            <div>
                <div class="text-xl font-bold text-gray-800">{{ number_format($bc['count']) }}</div>
                <div class="text-xs font-semibold {{ $bc['color'] }}">{{ $bc['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Table with live data --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap gap-3 items-center justify-between">
            <h3 class="font-semibold text-gray-700 text-sm">Daftar Penerima Aktif</h3>
            <div class="flex flex-wrap gap-2">
                @foreach(['ALL'=>'Semua','PKH'=>'PKH','BPNT'=>'BPNT','BPJS'=>'BPJS','KIP'=>'KIP'] as $key => $label)
                <button onclick="filterBantuanPub('{{ $key }}')"
                        class="filter-bansos-btn {{ $key==='ALL'?'bg-green-700 text-white':'bg-gray-100 text-gray-600 hover:bg-gray-200' }} px-3 py-1 rounded-lg text-xs font-semibold transition"
                        data-key="{{ $key }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-100">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Dusun</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Program</th>
                    </tr>
                </thead>
                <tbody id="tabelBansosPublik" class="divide-y divide-gray-50">
                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">
                        <i class="fa-solid fa-spinner fa-spin mr-2"></i>Memuat data...
                    </td></tr>
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 bg-slate-50 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <span id="infoBansosPublik">—</span>
            <button onclick="filterBantuanPub('ALL')"
                    class="text-green-700 font-semibold hover:underline">Tampilkan Semua</button>
        </div>
    </div>
</section>

{{-- ═══════════ KAJIAN ═══════════ --}}
<section id="kajian" class="bg-white border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-8 flex-wrap gap-4">
            <div>
                <h2 class="section-title text-2xl font-bold text-gray-900">Kajian Terbaru</h2>
                <p class="text-gray-500 text-sm mt-4">Dokumentasi kegiatan kajian dan pengajian desa</p>
            </div>
            <button onclick="openModal('modalKajianPub')"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-900 transition">
                Lihat semua <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </div>

        @if($kajianTerbaru->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($kajianTerbaru as $kj)
            <div class="bg-slate-50 rounded-xl border border-gray-100 overflow-hidden module-card">
                @if($kj->dokumentasi_path)
                <div class="h-36 bg-gray-200 overflow-hidden">
                    <img src="{{ asset($kj->dokumentasi_path) }}" alt="{{ $kj->tema }}"
                         class="w-full h-full object-cover">
                </div>
                @else
                <div class="h-36 bg-gradient-to-br from-purple-100 to-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-kaaba text-purple-300 text-4xl"></i>
                </div>
                @endif
                <div class="p-4">
                    <div class="flex items-center gap-1.5 text-xs text-purple-600 font-semibold mb-2">
                        <i class="fa-regular fa-calendar text-[10px]"></i>
                        {{ \Carbon\Carbon::parse($kj->tanggal)->format('d M Y') }}
                    </div>
                    <div class="font-semibold text-gray-800 text-sm leading-snug mb-1 line-clamp-2">{{ $kj->tema }}</div>
                    <div class="text-xs text-gray-500">
                        @if($kj->pemateri)<span><i class="fa-solid fa-user text-[10px] mr-1"></i>{{ $kj->pemateri }}</span>@endif
                    </div>
                    @if($kj->lokasi)
                    <div class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-location-dot text-[10px] mr-1"></i>{{ $kj->lokasi }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-14 bg-slate-50 rounded-2xl border border-dashed border-gray-200">
            <i class="fa-solid fa-kaaba text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-400 text-sm">Belum ada kajian terdokumentasi</p>
        </div>
        @endif
    </div>
</section>

{{-- ═══════════ PROGRAM (MBG + POSYANDU) ═══════════ --}}
<section id="program" class="py-16 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="mb-8">
        <h2 class="section-title text-2xl font-bold text-gray-900">Program Desa</h2>
        <p class="text-gray-500 text-sm mt-4">Monitoring program kesejahteraan masyarakat desa</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Posyandu --}}
        <div id="posyandu" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center">
                    <i class="fa-solid fa-stethoscope text-teal-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Layanan Posyandu</h3>
                    <p class="text-xs text-gray-500">Kesehatan ibu &amp; anak</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div class="bg-teal-50 rounded-xl p-4 text-center">
                    <div class="text-2xl font-bold text-teal-700">{{ $posyanduBulanIni }}</div>
                    <div class="text-xs text-teal-600 font-medium mt-1">Kegiatan Bulan Ini</div>
                </div>
                <div class="bg-slate-50 rounded-xl p-4 text-center">
                    <div class="text-2xl font-bold text-gray-700">{{ date('Y') }}</div>
                    <div class="text-xs text-gray-500 font-medium mt-1">Tahun Aktif</div>
                </div>
            </div>
            <p class="text-xs text-gray-500 leading-relaxed">
                Posyandu aktif melayani balita, ibu hamil, dan lansia setiap bulan dengan pencatatan sesuai standar Kemenkes RI.
            </p>
        </div>

        {{-- MBG --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-bowl-food text-orange-500"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Program MBG</h3>
                    <p class="text-xs text-gray-500">Makan Bergizi Gratis</p>
                </div>
            </div>
            <button onclick="openModalMbgPub()"
                    class="w-full mb-4 inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition">
                <i class="fa-solid fa-chart-line text-xs"></i> Lihat Persentase Serapan
            </button>
            @php
            $mbgKategori = [
                ['label'=>'SD',         'color'=>'bg-green-500', 'persen'=>0],
                ['label'=>'SMP',        'color'=>'bg-blue-500',  'persen'=>0],
                ['label'=>'SMA',        'color'=>'bg-purple-500','persen'=>0],
                ['label'=>'Balita',     'color'=>'bg-yellow-500','persen'=>0],
                ['label'=>'Ibu Hamil',  'color'=>'bg-pink-500',  'persen'=>0],
                ['label'=>'Lansia',     'color'=>'bg-indigo-500','persen'=>0],
            ];
            @endphp
            <div class="space-y-2.5">
                @foreach($mbgKategori as $mk)
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500 w-16 shrink-0">{{ $mk['label'] }}</span>
                    <div class="prog-bar flex-1">
                        <div class="prog-fill {{ $mk['color'] }}" style="width:{{ $mk['persen'] }}%"></div>
                    </div>
                    <span class="text-xs font-semibold text-gray-700 w-8 text-right">—</span>
                </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-400 mt-3">Data serapan diperbarui secara berkala</p>
        </div>
    </div>
</section>

{{-- ═══════════ PETA WILAYAH ═══════════ --}}
<section id="peta" class="bg-white border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="mb-8">
            <h2 class="section-title text-2xl font-bold text-gray-900">Peta Wilayah Desa</h2>
            <p class="text-gray-500 text-sm mt-4">Distribusi geografis dusun, posyandu, dan titik penting desa</p>
        </div>
        <div class="bg-slate-50 rounded-2xl overflow-hidden border border-gray-100 shadow-sm" style="height:420px;">
            <div id="mapPublik" style="height:100%; width:100%;"></div>
        </div>
        @if($petaPublik->count() > 0)
        <div class="mt-4 flex flex-wrap gap-2">
            @php
            $warnaPeta = ['DUSUN'=>'bg-green-100 text-green-700','POSYANDU'=>'bg-teal-100 text-teal-700','RW'=>'bg-blue-100 text-blue-700','RT'=>'bg-orange-100 text-orange-700','LAINNYA'=>'bg-gray-100 text-gray-600'];
            $counts = $petaPublik->groupBy('jenis_wilayah');
            @endphp
            @foreach($counts as $jenis => $items)
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full {{ $warnaPeta[$jenis] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $jenis }}: {{ $items->count() }}
            </span>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- ═══════════ FOOTER ═══════════ --}}
<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                        <defs>
                            <linearGradient id="ft-bg" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#fb923c"/>
                                <stop offset="100%" stop-color="#c2410c"/>
                            </linearGradient>
                            <linearGradient id="ft-gloss" x1="0" y1="0" x2="0" y2="18" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="white" stop-opacity="0.18"/>
                                <stop offset="100%" stop-color="white" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <rect width="40" height="40" rx="9" fill="url(#ft-bg)"/>
                        <rect width="40" height="20" rx="9" fill="url(#ft-gloss)"/>
                        <polyline points="7.5,22 20,8.5 32.5,22" stroke="white" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="20" cy="8.5" r="2.3" fill="white"/>
                        <circle cx="7.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                        <circle cx="32.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                        <path d="M12 22 L12 33.5 L28 33.5 L28 22" stroke="white" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="14" y="31" width="3" height="2.5" rx="0.5" fill="white" opacity="0.6"/>
                        <rect x="18.5" y="29" width="3" height="4.5" rx="0.5" fill="white" opacity="0.8"/>
                        <rect x="23" y="27" width="3" height="6.5" rx="0.5" fill="white"/>
                    </svg>
                    <div>
                        <span class="font-bold text-white text-base">Si-Kesra</span>
                        <p class="text-xs text-gray-400">Sistem Informasi Kesejahteraan</p>
                    </div>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Portal transparansi pemerintahan desa untuk mewujudkan masyarakat yang sejahtera, harmonis, dan berbudaya.
                </p>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-white mb-3">Layanan Publik</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#statistik" class="hover:text-white transition">Statistik Kependudukan</a></li>
                    <li><a href="#bansos"    class="hover:text-white transition">Transparansi Bansos</a></li>
                    <li><a href="#kajian"    class="hover:text-white transition">Jadwal Kajian</a></li>
                    <li><a href="#peta"      class="hover:text-white transition">Peta Wilayah</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-white mb-3">Akses Petugas</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Login Dashboard</a></li>
                    <li><a href="#" class="hover:text-white transition">Bantuan &amp; Dukungan</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
            <span>© {{ date('Y') }} Pemerintah Desa. Hak cipta dilindungi.</span>
            <span>Si-Kesra v2.0 — Powered by Laravel</span>
        </div>
    </div>
</footer>

{{-- ═══════════ MODAL KAJIAN SEMUA ═══════════ --}}
<div id="modalKajianPub" class="pub-modal">
    <div class="pub-modal-box">
        <button onclick="closeModal('modalKajianPub')"
                class="absolute top-4 right-4 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
        <h3 class="font-bold text-lg text-gray-800 mb-4">Dokumentasi Kajian Bulanan</h3>
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach(['semua'=>'Semua','bulan_ini'=>'Bulan Ini','tahun_ini'=>'Tahun Ini'] as $key=>$label)
            <button onclick="filterKajianPub('{{ $key }}')"
                    class="filter-kajian-btn {{ $key==='semua'?'bg-green-700 text-white':'bg-gray-100 text-gray-600' }} px-3 py-1 rounded-lg text-xs font-semibold transition"
                    data-key="{{ $key }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tema</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Pemateri</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Lokasi</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Foto</th>
                    </tr>
                </thead>
                <tbody id="tabelKajianPub" class="divide-y divide-gray-50">
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Memuat...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════════ MODAL MBG ═══════════ --}}
<div id="modalMbgPub" class="pub-modal">
    <div class="pub-modal-box" style="max-width:52rem;">
        <button onclick="closeModal('modalMbgPub')"
                class="absolute top-4 right-4 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
        <h3 class="font-bold text-lg text-gray-800 mb-1">Persentase Serapan MBG</h3>
        <p class="text-xs text-gray-500 mb-4">Program Makan Bergizi Gratis — realisasi harian</p>
        <div class="flex flex-wrap gap-3 mb-4 items-end bg-slate-50 rounded-xl p-3 border border-gray-100">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Dari</label>
                <input type="date" id="mbgDariPub" class="border border-gray-200 px-3 py-1.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:outline-none bg-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Sampai</label>
                <input type="date" id="mbgSampaiPub" class="border border-gray-200 px-3 py-1.5 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:outline-none bg-white">
            </div>
            <button onclick="loadMbgPub()"
                    class="bg-green-700 hover:bg-green-800 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                Tampilkan
            </button>
        </div>
        <div id="ringkasanMbgPub" class="grid grid-cols-4 gap-3 mb-4"></div>
        <div class="overflow-x-auto rounded-xl border border-gray-100 mb-4">
            <table class="w-full text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">SD</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">SMP</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">SMA</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">Bayi</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">Balita</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">Ibu Hamil</th>
                        <th class="px-3 py-2 text-center font-semibold text-gray-500 uppercase">Lansia</th>
                    </tr>
                </thead>
                <tbody id="tabelMbgPub" class="divide-y divide-gray-50">
                    <tr><td colspan="8" class="px-4 py-6 text-center text-gray-400">Pilih rentang tanggal lalu klik Tampilkan</td></tr>
                </tbody>
            </table>
        </div>
        <div style="height:280px; position:relative;">
            <canvas id="chartMbgPub"></canvas>
        </div>
    </div>
</div>

{{-- Banner iOS Install --}}
<div id="ios-install-banner" class="hidden fixed bottom-0 left-0 right-0 z-50 p-3 safe-bottom">
    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('icons/icon-72.png') }}" class="w-9 h-9 rounded-xl shadow" alt="Si-Kesra">
                <div>
                    <div class="text-white font-bold text-sm leading-tight">Install Si-Kesra</div>
                    <div class="text-orange-100 text-xs">Tambahkan ke Home Screen</div>
                </div>
            </div>
            <button onclick="closeIosBanner()" class="text-white/80 hover:text-white p-1">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="px-4 py-3 bg-white">
            <p class="text-gray-500 text-xs mb-3">Ikuti 2 langkah berikut untuk install di iPhone/iPad:</p>
            <div class="flex flex-col gap-2.5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-50 border border-orange-100 flex items-center justify-center flex-shrink-0">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
                            <polyline points="16 6 12 2 8 6"/>
                            <line x1="12" y1="2" x2="12" y2="15"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-800">Tap tombol <span class="text-orange-500">Bagikan</span></div>
                        <div class="text-xs text-gray-400">Ikon kotak dengan panah ke atas di Safari</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-50 border border-orange-100 flex items-center justify-center flex-shrink-0">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                            <line x1="12" y1="8" x2="12" y2="16"/>
                            <line x1="8" y1="12" x2="16" y2="12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-800">Pilih <span class="text-orange-500">"Add to Home Screen"</span></div>
                        <div class="text-xs text-gray-400">Scroll ke bawah lalu tap tombol tersebut</div>
                    </div>
                </div>
            </div>
            {{-- Panah menunjuk ke bawah (ke tombol share) --}}
            <div class="flex justify-center mt-3">
                <div class="flex items-center gap-1 text-xs text-orange-400 font-medium animate-bounce">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                    Tombol Share ada di bawah layar
                </div>
            </div>
        </div>
    </div>
</div>

{{-- PWA Service Worker --}}
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('{{ asset("sw.js") }}', {
            scope: '{{ url("/") }}/'
        }).then(function(reg) {
            console.log('SW registered:', reg.scope);
        }).catch(function(err) {
            console.warn('SW failed:', err);
        });
    });
}

// Install prompt (Android Chrome)
let _deferredPrompt = null;
window.addEventListener('beforeinstallprompt', function(e) {
    e.preventDefault();
    _deferredPrompt = e;
    var btn = document.getElementById('btn-install-pwa');
    if (btn) btn.classList.remove('hidden');
});

function installPWA() {
    if (!_deferredPrompt) return;
    _deferredPrompt.prompt();
    _deferredPrompt.userChoice.then(function(result) {
        _deferredPrompt = null;
        var btn = document.getElementById('btn-install-pwa');
        if (btn) btn.classList.add('hidden');
    });
}

window.addEventListener('appinstalled', function() {
    var btn = document.getElementById('btn-install-pwa');
    if (btn) btn.classList.add('hidden');
});

// ── iOS Safari detection ──────────────────────────────────────────────────────
var isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
var isInStandalone = ('standalone' in navigator && navigator.standalone)
    || window.matchMedia('(display-mode: standalone)').matches;
var iosBannerDismissed = localStorage.getItem('sikesra-ios-banner') === '1';

if (isIOS && !isInStandalone && !iosBannerDismissed) {
    // Tunda 3 detik supaya tidak langsung muncul
    setTimeout(function() {
        var banner = document.getElementById('ios-install-banner');
        if (banner) banner.classList.remove('hidden');
    }, 3000);
}

function closeIosBanner() {
    var banner = document.getElementById('ios-install-banner');
    if (banner) banner.classList.add('hidden');
    localStorage.setItem('sikesra-ios-banner', '1');
}
</script>

{{-- SCRIPTS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const API_BASE = window.location.origin + '/desa/public';
let chartMbgPubInstance = null;

// ── Animated counters ──────────────────────────────────────────────────────
function animateCounter(el) {
    const target = parseInt(el.dataset.target, 10) || 0;
    const duration = 1400;
    const step = Math.ceil(target / (duration / 16));
    let current = 0;
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = new Intl.NumberFormat('id-ID').format(current);
        if (current >= target) clearInterval(timer);
    }, 16);
}
document.querySelectorAll('.counter[data-target]').forEach(animateCounter);

// ── Mobile menu ─────────────────────────────────────────────────────────────
function toggleMenu() {
    document.getElementById('mobile-menu').classList.toggle('open');
}

// ── Modal helpers ───────────────────────────────────────────────────────────
function openModal(id) {
    document.getElementById(id).classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}
document.querySelectorAll('.pub-modal').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) closeModal(m.id); });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') document.querySelectorAll('.pub-modal.open').forEach(m => closeModal(m.id));
});

// ── Charts ──────────────────────────────────────────────────────────────────
Chart.defaults.font.family = 'Plus Jakarta Sans';
Chart.defaults.color = '#64748b';

const dusunLabels = @json($dusunLabels);
const dusunData   = @json($dusunData);

new Chart(document.getElementById('chartDusunPublik'), {
    type: 'bar',
    data: {
        labels: dusunLabels,
        datasets: [{ label: 'Penduduk', data: dusunData,
            backgroundColor: ['#3b82f6','#10b981','#f59e0b','#8b5cf6'],
            borderRadius: 8, borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false },
            tooltip: { callbacks: { label: c => c.raw.toLocaleString('id-ID') + ' jiwa' } }
        },
        scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' },
            ticks: { callback: v => v.toLocaleString('id-ID') } }, x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('chartGenderPublik'), {
    type: 'doughnut',
    data: {
        labels: ['Laki-laki','Perempuan'],
        datasets: [{ data: [{{ $totalLaki }},{{ $totalPerempuan }}],
            backgroundColor: ['#3b82f6','#f472b6'],
            borderWidth: 0, hoverOffset: 4
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '70%',
        plugins: { legend: { display: false },
            tooltip: { callbacks: { label: c => c.raw.toLocaleString('id-ID') + ' jiwa' } }
        }
    }
});

// ── Peta publik ─────────────────────────────────────────────────────────────
const petaData = @json($petaPublik);
if (petaData.length > 0) {
    const coords = petaData.filter(w => w.latitude && w.longitude);
    const center = coords.length > 0 ? [coords[0].latitude, coords[0].longitude] : [-7.0, 110.4];
    const mapP = L.map('mapPublik', { scrollWheelZoom: false }).setView(center, 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors', maxZoom: 18
    }).addTo(mapP);
    const colors = {DUSUN:'#16a34a',POSYANDU:'#0891b2',RW:'#7c3aed',RT:'#ea580c',LAINNYA:'#64748b'};
    coords.forEach(w => {
        const color = colors[w.jenis_wilayah] || colors.LAINNYA;
        const marker = L.circleMarker([w.latitude, w.longitude], {
            radius: 8, color: '#fff', weight: 2, fillColor: color, fillOpacity: 0.85
        }).addTo(mapP);
        marker.bindPopup(`<strong>${w.nama_wilayah}</strong><br><span style="color:${color}">${w.jenis_wilayah}</span>${w.deskripsi ? '<br><span style="color:#64748b;font-size:.8em">'+w.deskripsi+'</span>' : ''}`);
    });
} else {
    document.getElementById('mapPublik').innerHTML = '<div class="flex items-center justify-center h-full text-gray-400"><div class="text-center"><i class="fa-solid fa-map text-5xl mb-3 opacity-30"></i><br>Belum ada data peta wilayah</div></div>';
}

// ── Bansos table ─────────────────────────────────────────────────────────────
let currentFilterBansos = 'ALL';
function filterBantuanPub(jenis) {
    currentFilterBansos = jenis;
    document.querySelectorAll('.filter-bansos-btn').forEach(btn => {
        const active = btn.dataset.key === jenis;
        btn.classList.toggle('bg-green-700', active);
        btn.classList.toggle('text-white', active);
        btn.classList.toggle('bg-gray-100', !active);
        btn.classList.toggle('text-gray-600', !active);
    });
    const url = `${API_BASE}/api/bantuan?jenis=${encodeURIComponent(jenis)}`;
    fetch(url).then(r => r.ok ? r.json() : Promise.reject(r.status))
    .then(data => {
        const tbody = document.getElementById('tabelBansosPublik');
        const info  = document.getElementById('infoBansosPublik');
        if (!data.penerima || data.penerima.length === 0) {
            tbody.innerHTML = `<tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">Tidak ada data</td></tr>`;
            info.textContent = '0 penerima';
            return;
        }
        const badgeColor = {PKH:'bg-orange-100 text-orange-700',BPNT:'bg-emerald-100 text-emerald-700',BPJS:'bg-sky-100 text-sky-700',KIP:'bg-purple-100 text-purple-700'};
        tbody.innerHTML = data.penerima.map(item => `
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-medium text-gray-800">${item.nama||'-'}</td>
                <td class="px-4 py-3 text-gray-500">${item.dusun||'-'}</td>
                <td class="px-4 py-3 text-center">
                    <span class="badge-public ${badgeColor[item.jenis]||'bg-gray-100 text-gray-700'}">${item.jenis||'-'}</span>
                </td>
            </tr>
        `).join('');
        info.textContent = `Total: ${(data.total||0).toLocaleString('id-ID')} penerima`;
    })
    .catch(() => {
        document.getElementById('tabelBansosPublik').innerHTML = `<tr><td colspan="3" class="px-4 py-8 text-center text-red-400">Gagal memuat data</td></tr>`;
    });
}
filterBantuanPub('ALL');

// ── Kajian modal ─────────────────────────────────────────────────────────────
function filterKajianPub(filter) {
    document.querySelectorAll('.filter-kajian-btn').forEach(btn => {
        const active = btn.dataset.key === filter;
        btn.classList.toggle('bg-green-700', active);
        btn.classList.toggle('text-white', active);
        btn.classList.toggle('bg-gray-100', !active);
        btn.classList.toggle('text-gray-600', !active);
    });
    fetch(`${API_BASE}/api/kajian?filter=${filter}`)
    .then(r => r.json()).then(data => {
        const tbody = document.getElementById('tabelKajianPub');
        if (!data.kajian || data.kajian.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Tidak ada data</td></tr>`;
            return;
        }
        tbody.innerHTML = data.kajian.map(item => `
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-medium text-gray-800">${item.tema||'-'}</td>
                <td class="px-4 py-3 text-gray-500 whitespace-nowrap">${item.tanggal||'-'}</td>
                <td class="px-4 py-3 text-gray-500 hidden sm:table-cell">${item.pemateri||'-'}</td>
                <td class="px-4 py-3 text-gray-500 hidden md:table-cell">${item.lokasi||'-'}</td>
                <td class="px-4 py-3 text-center">
                    ${item.dokumentasi_path
                        ? `<img src="${item.dokumentasi_path}" class="w-10 h-10 object-cover rounded-lg border border-gray-200 inline-block cursor-pointer shadow-sm" onclick="window.open('${item.dokumentasi_path}','_blank')">`
                        : '<span class="text-gray-300">—</span>'}
                </td>
            </tr>
        `).join('');
    });
}

// ── MBG modal ─────────────────────────────────────────────────────────────────
function openModalMbgPub() {
    openModal('modalMbgPub');
    const today = new Date();
    const last  = new Date(); last.setMonth(today.getMonth() - 1);
    const fmt = d => d.toISOString().split('T')[0];
    document.getElementById('mbgDariPub').value   = fmt(last);
    document.getElementById('mbgSampaiPub').value = fmt(today);
}

function loadMbgPub() {
    const dari   = document.getElementById('mbgDariPub').value;
    const sampai = document.getElementById('mbgSampaiPub').value;
    if (!dari || !sampai) return alert('Pilih rentang tanggal!');
    if (new Date(dari) > new Date(sampai)) return alert('Tanggal dari tidak boleh lebih besar dari sampai!');

    const tbody = document.getElementById('tabelMbgPub');
    tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-1"></i> Memuat...</td></tr>`;

    fetch(`${API_BASE}/api/serapan-mbg/persentase?dari=${dari}&sampai=${sampai}`)
    .then(r => r.json()).then(data => {
        // Ringkasan cards
        const agg = data.agregat || {};
        const ringkEl = document.getElementById('ringkasanMbgPub');
        ringkEl.innerHTML = [
            ['SD',agg.sd||0,'#22c55e'],['SMP',agg.smp||0,'#3b82f6'],
            ['SMA',agg.sma||0,'#a855f7'],['Bayi',agg.bayi||0,'#f97316']
        ].map(([l,v,c]) => `
            <div class="rounded-xl p-3 text-center border border-gray-100 bg-slate-50">
                <div class="text-2xl font-bold" style="color:${c}">${v}%</div>
                <div class="text-xs text-gray-500 mt-0.5">${l}</div>
            </div>
        `).join('');

        // Table
        const rows = data.data || [];
        const getCC = p => p>=95?'text-green-700 font-bold bg-green-50':p>=80?'text-yellow-700 font-bold bg-yellow-50':'text-red-700 font-bold bg-red-50';
        tbody.innerHTML = rows.length === 0
            ? `<tr><td colspan="8" class="px-4 py-6 text-center text-gray-400">Tidak ada data pada rentang ini</td></tr>`
            : rows.map(row => `
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-2 font-medium whitespace-nowrap">${row.tanggal||'-'}</td>
                    ${['sd','smp','sma','bayi','balita','ibu_hamil','lansia'].map(k =>
                        `<td class="px-3 py-2 text-center rounded ${getCC(row[k]||0)}">${row[k]||0}%</td>`
                    ).join('')}
                </tr>
            `).join('');

        // Chart
        if (chartMbgPubInstance) { chartMbgPubInstance.destroy(); chartMbgPubInstance = null; }
        const labels = rows.map(r => r.tanggal);
        const ds = [
            {label:'SD',   data:rows.map(r=>r.sd||0),   borderColor:'#22c55e', backgroundColor:'rgba(34,197,94,.1)'},
            {label:'SMP',  data:rows.map(r=>r.smp||0),  borderColor:'#3b82f6', backgroundColor:'rgba(59,130,246,.1)'},
            {label:'SMA',  data:rows.map(r=>r.sma||0),  borderColor:'#a855f7', backgroundColor:'rgba(168,85,247,.1)'},
            {label:'Bayi', data:rows.map(r=>r.bayi||0), borderColor:'#f97316', backgroundColor:'rgba(249,115,22,.1)'},
        ].map(d => ({...d, tension:.4, borderWidth:2, pointRadius:3, fill:true}));

        chartMbgPubInstance = new Chart(document.getElementById('chartMbgPub'), {
            type: 'line',
            data: { labels, datasets: ds },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position:'bottom', labels: { usePointStyle: true, padding:12 } } },
                scales: { y: { min:0, max:100, grid:{ color:'#f1f5f9' },
                    ticks: { callback: v => v+'%' } }, x: { grid: { display: false } } }
            }
        });
    })
    .catch(() => {
        tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-red-400">Gagal memuat data</td></tr>`;
    });
}
</script>
</body>
</html>
