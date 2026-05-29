<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Si-Kesra') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet"/>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── SIDEBAR ── */
        #app-sidebar {
            background: #0f172a;
            transition: transform 0.3s ease, width 0.3s ease;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.55rem 0.9rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #94a3b8;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            text-decoration: none;
            transition: color 0.15s, background 0.15s;
            position: relative;
        }
        .nav-item:hover {
            background: rgba(249,115,22,0.12);
            color: #fb923c;
        }
        .nav-item.active {
            background: rgba(249,115,22,0.18);
            color: #f97316;
            font-weight: 600;
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: #f97316;
        }
        .nav-item .nav-icon {
            width: 1.1rem;
            text-align: center;
            flex-shrink: 0;
            font-size: 0.85rem;
        }
        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #475569;
            padding: 0.75rem 0.9rem 0.35rem;
        }

        /* ── SIDEBAR OVERLAY (mobile) ── */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 30;
        }
        #sidebar-overlay.active { display: block; }

        /* ── SCROLLBAR SIDEBAR ── */
        #sidebar-nav::-webkit-scrollbar { width: 4px; }
        #sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        #sidebar-nav::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

        /* ── TOPBAR ── */
        #app-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        /* ── CONTENT SCROLL ── */
        #app-content {
            background: #f1f5f9;
        }
        #app-content::-webkit-scrollbar { width: 6px; }
        #app-content::-webkit-scrollbar-track { background: #f1f5f9; }
        #app-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        /* ── CARD ── */
        .sk-card {
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07), 0 1px 2px rgba(0,0,0,0.05);
        }

        /* ── BADGE ROLE ── */
        .role-badge {
            font-size: 0.65rem;
            font-weight: 600;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            background: rgba(249,115,22,0.15);
            color: #ea580c;
            letter-spacing: 0.02em;
        }

        /* ── TABLE ── */
        .sk-table th {
            background: #f8fafc;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .sk-table td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .sk-table tbody tr:last-child td { border-bottom: none; }
        .sk-table tbody tr:hover td { background: #fafafa; }

        /* ── FORM INPUTS ── */
        .sk-input {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background: #fff;
            color: #334155;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .sk-input:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249,115,22,0.12);
        }
        .sk-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.3rem;
        }

        /* ── BUTTONS ── */
        .sk-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 0.5rem;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
        }
        .sk-btn-primary { background: #f97316; color: #fff; }
        .sk-btn-primary:hover { background: #ea580c; }
        .sk-btn-secondary { background: #f1f5f9; color: #475569; }
        .sk-btn-secondary:hover { background: #e2e8f0; }
        .sk-btn-danger { background: #fee2e2; color: #dc2626; }
        .sk-btn-danger:hover { background: #fecaca; }
        .sk-btn-success { background: #dcfce7; color: #16a34a; }
        .sk-btn-success:hover { background: #bbf7d0; }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
            border-left: 4px solid;
        }
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .stat-card .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        /* ── BADGE STATUS ── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .badge-green  { background: #dcfce7; color: #15803d; }
        .badge-red    { background: #fee2e2; color: #dc2626; }
        .badge-yellow { background: #fef9c3; color: #ca8a04; }
        .badge-blue   { background: #dbeafe; color: #1d4ed8; }
        .badge-orange { background: #ffedd5; color: #c2410c; }
        .badge-purple { background: #f3e8ff; color: #7e22ce; }
        .badge-gray   { background: #f1f5f9; color: #475569; }

        /* ── PAGE TITLE ── */
        .page-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
        }

        /* Mobile hide sidebar */
        @media (max-width: 767px) {
            #app-sidebar {
                position: fixed;
                top: 0; left: 0; bottom: 0;
                z-index: 40;
                transform: translateX(-100%);
            }
            #app-sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="antialiased bg-slate-100">

<div class="flex h-screen overflow-hidden">

    <!-- ═══════════════════════════════
         SIDEBAR
    ═══════════════════════════════ -->
    <aside id="app-sidebar" class="w-64 flex-shrink-0 flex flex-col h-full z-40">

        <!-- Brand -->
        <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-800">
            <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                <defs>
                    <linearGradient id="sk-bg" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#fb923c"/>
                        <stop offset="100%" stop-color="#c2410c"/>
                    </linearGradient>
                    <linearGradient id="sk-gloss" x1="0" y1="0" x2="0" y2="18" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="white" stop-opacity="0.18"/>
                        <stop offset="100%" stop-color="white" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <!-- Background -->
                <rect width="40" height="40" rx="9" fill="url(#sk-bg)"/>
                <rect width="40" height="20" rx="9" fill="url(#sk-gloss)"/>
                <!-- Roof lines (transparent/open structure) -->
                <polyline points="7.5,22 20,8.5 32.5,22"
                          stroke="white" stroke-width="1.8" fill="none"
                          stroke-linecap="round" stroke-linejoin="round"/>
                <!-- Network nodes (transparency = connected, open data) -->
                <circle cx="20" cy="8.5" r="2.3" fill="white"/>
                <circle cx="7.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                <circle cx="32.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                <!-- House body outline only (see-through = transparency) -->
                <path d="M12 22 L12 33.5 L28 33.5 L28 22"
                      stroke="white" stroke-width="1.8" fill="none"
                      stroke-linecap="round" stroke-linejoin="round"/>
                <!-- Ascending bars (innovation / data growth) -->
                <rect x="14" y="31" width="3" height="2.5" rx="0.5" fill="white" opacity="0.6"/>
                <rect x="18.5" y="29" width="3" height="4.5" rx="0.5" fill="white" opacity="0.8"/>
                <rect x="23" y="27" width="3" height="6.5" rx="0.5" fill="white"/>
            </svg>
            <div>
                <div class="font-bold text-white text-base leading-tight">Si-Kesra</div>
                <div class="text-slate-500 text-xs">Sistem Informasi Desa</div>
            </div>
        </div>

        <!-- Navigation -->
        <nav id="sidebar-nav" class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">
            @php
                $tab = request()->get('tab', 'dataPenduduk');
                $path = request()->path();
                $user = auth()->user();
                $isAdmin = $user && $user->hasAnyRole(['super_admin', 'admin_desa']);
                $isSuperAdmin = $user && $user->hasRole('super_admin');
            @endphp

            <!-- Beranda -->
            <a href="{{ route('dashboard') }}"
               class="nav-item {{ $path === 'dashboard' && !request()->has('tab') ? 'active' : '' }}">
                <i class="fas fa-home nav-icon"></i>
                <span>Beranda</span>
            </a>

            <!-- ── Administrasi ── -->
            @if($isAdmin)
            <div class="nav-section-label">Administrasi</div>

            <a href="{{ route('dashboard') }}?tab=suratMenu"
               class="nav-item {{ $tab === 'suratMenu' ? 'active' : '' }}">
                <i class="fas fa-envelope nav-icon"></i>
                <span>Surat Menyurat</span>
            </a>

            <a href="{{ route('dashboard') }}?tab=dataPenduduk"
               class="nav-item {{ $tab === 'dataPenduduk' ? 'active' : '' }}">
                <i class="fas fa-users nav-icon"></i>
                <span>Data Penduduk</span>
            </a>
            @endif

            <!-- ── Data & Wilayah ── -->
            @if($user && $user->hasAnyRole(['super_admin','admin_desa','petugas_sensus']))
            <div class="nav-section-label">Data & Wilayah</div>

            <a href="{{ route('dashboard') }}?tab=statistik"
               class="nav-item {{ $tab === 'statistik' ? 'active' : '' }}">
                <i class="fas fa-chart-bar nav-icon"></i>
                <span>Statistik</span>
            </a>

            <a href="{{ route('dashboard') }}?tab=petaWilayah"
               class="nav-item {{ $tab === 'petaWilayah' ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt nav-icon"></i>
                <span>Peta Wilayah</span>
            </a>
            @endif

            <!-- ── Program Desa ── -->
            <div class="nav-section-label">Program Desa</div>

            @if($user && $user->hasAnyRole(['super_admin','admin_desa','petugas_koperasi']))
            <a href="{{ route('dashboard') }}?tab=koperasi"
               class="nav-item {{ $tab === 'koperasi' ? 'active' : '' }}">
                <i class="fas fa-store nav-icon"></i>
                <span>Koperasi & BUMDes</span>
            </a>
            @endif

            @if($user && $user->hasAnyRole(['super_admin','admin_desa','petugas_keagamaan']))
            <a href="{{ route('dashboard') }}?tab=kajian"
               class="nav-item {{ $tab === 'kajian' ? 'active' : '' }}">
                <i class="fas fa-book-open nav-icon"></i>
                <span>Jadwal Kajian</span>
            </a>
            @endif

            @if($user && $user->hasAnyRole(['super_admin','admin_desa','kader_posyandu','bidan_desa']))
            <a href="{{ route('dashboard') }}?tab=posyandu"
               class="nav-item {{ $tab === 'posyandu' ? 'active' : '' }}">
                <i class="fas fa-heartbeat nav-icon"></i>
                <span>Layanan Posyandu</span>
            </a>
            @endif

            @if($isAdmin)
            <a href="{{ route('dashboard') }}?tab=bantuan"
               class="nav-item {{ $tab === 'bantuan' ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart nav-icon"></i>
                <span>Penerima Bantuan</span>
            </a>
            @endif

            @if($user && $user->hasAnyRole(['super_admin','admin_desa','guru_sekolah','kader_posyandu']))
            <a href="{{ route('dashboard') }}?tab=serapanMbg"
               class="nav-item {{ $tab === 'serapanMbg' ? 'active' : '' }}">
                <i class="fas fa-utensils nav-icon"></i>
                <span>Program MBG</span>
            </a>
            @endif

            <!-- ── Sistem ── -->
            @if($isAdmin)
            <div class="nav-section-label">Sistem</div>

            <a href="{{ route('admin.users.index') }}"
               class="nav-item {{ str_starts_with($path, 'admin') ? 'active' : '' }}">
                <i class="fas fa-users-cog nav-icon"></i>
                <span>User Management</span>
            </a>

            <a href="{{ route('dashboard') }}?tab=profilDesa"
               class="nav-item {{ $tab === 'profilDesa' ? 'active' : '' }}">
                <i class="fas fa-landmark nav-icon"></i>
                <span>Profil Desa</span>
            </a>
            @endif

            <a href="{{ route('profile.edit') }}"
               class="nav-item {{ $path === 'profile' ? 'active' : '' }}">
                <i class="fas fa-user-circle nav-icon"></i>
                <span>Profil Saya</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full">
                    <i class="fas fa-sign-out-alt nav-icon"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </nav>

        <!-- User Card -->
        @auth
        <div class="px-3 py-3 border-t border-slate-800">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800/60">
                <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-white text-xs font-600 truncate leading-tight">{{ Auth::user()->name }}</div>
                    <div class="role-badge mt-0.5 inline-block">{{ Auth::user()->getRoleName() }}</div>
                </div>
            </div>
        </div>
        @endauth
    </aside>

    <!-- Overlay (mobile) -->
    <div id="sidebar-overlay" onclick="closeSidebar()"></div>

    <!-- ═══════════════════════════════
         MAIN AREA
    ═══════════════════════════════ -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- Topbar -->
        <header id="app-topbar" class="flex items-center justify-between px-5 py-0 h-14 flex-shrink-0 shadow-sm">

            <!-- Left: Hamburger + Page Title -->
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()"
                        class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition">
                    <i class="fas fa-bars text-base"></i>
                </button>
                <!-- Desktop hamburger for larger screens if needed -->
                <button onclick="toggleSidebarDesktop()" id="desktop-toggle"
                        class="hidden md:flex p-2 rounded-lg text-slate-400 hover:bg-slate-100 transition">
                    <i class="fas fa-bars text-sm"></i>
                </button>

                @php
                    $pageTitle = match(request()->get('tab', '')) {
                        'suratMenu'   => 'Surat Menyurat',
                        'dataPenduduk'=> 'Data Penduduk',
                        'statistik'   => 'Statistik Desa',
                        'petaWilayah' => 'Peta Wilayah',
                        'koperasi'    => 'Koperasi & BUMDes',
                        'kajian'      => 'Jadwal Kajian',
                        'posyandu'    => 'Layanan Posyandu',
                        'bantuan'     => 'Penerima Bantuan',
                        'serapanMbg'  => 'Program MBG',
                        'profilDesa'  => 'Profil Desa',
                        default       => 'Dashboard',
                    };
                    if (str_starts_with(request()->path(), 'admin')) $pageTitle = 'User Management';
                    if (request()->path() === 'profile') $pageTitle = 'Profil Saya';
                @endphp

                <h1 class="page-title">{{ $pageTitle }}</h1>
            </div>

            <!-- Right: Info + User -->
            <div class="flex items-center gap-2">
                <!-- Date -->
                <span class="hidden sm:flex items-center gap-1.5 text-xs text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                    <i class="fas fa-calendar-alt text-orange-400"></i>
                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                </span>

                <!-- User dropdown -->
                @auth
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-slate-200 hover:border-orange-300 hover:bg-orange-50 transition text-sm">
                        <div class="w-7 h-7 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold text-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="font-medium text-slate-700 hidden sm:inline">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs"></i>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-50">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <div class="font-semibold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</div>
                            <div class="mt-1">
                                <span class="role-badge">{{ Auth::user()->getRoleName() }}</span>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                            <i class="fas fa-user-circle text-slate-400 w-4"></i> Profil Saya
                        </a>
                        @if(auth()->user()->hasAnyRole(['super_admin','admin_desa']))
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                            <i class="fas fa-users-cog text-slate-400 w-4"></i> User Management
                        </a>
                        @endif
                        <div class="border-t border-slate-100 mt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-sign-out-alt w-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </header>

        <!-- Page Content -->
        <main id="app-content" class="flex-1 overflow-y-auto p-5 sm:p-6">
            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-5 text-sm">
                    <i class="fas fa-check-circle text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-5 text-sm">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

@stack('scripts')

<script>
    function toggleSidebar() {
        const sb = document.getElementById('app-sidebar');
        const ov = document.getElementById('sidebar-overlay');
        sb.classList.toggle('open');
        ov.classList.toggle('active');
    }
    function closeSidebar() {
        document.getElementById('app-sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('active');
    }
    function toggleSidebarDesktop() {
        const sb = document.getElementById('app-sidebar');
        sb.classList.toggle('hidden');
    }

    // Auto-set active menu based on URL tab param
    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const tab = params.get('tab');
        if (tab) {
            document.querySelectorAll('.nav-item').forEach(el => {
                const href = el.getAttribute('href') || '';
                if (href.includes('tab=' + tab)) {
                    el.classList.add('active');
                } else if (href.includes('tab=') && el.classList.contains('active') && !href.includes('tab=' + tab)) {
                    el.classList.remove('active');
                }
            });
        }
    });
</script>
</body>
</html>
