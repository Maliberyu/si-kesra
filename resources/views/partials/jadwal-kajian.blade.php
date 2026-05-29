{{-- Jadwal Kajian Bulanan — admin design system --}}
<div id="kajian" class="menu-content hidden">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Jadwal Kajian Bulanan</h2>
            <p class="text-sm text-gray-500 mt-0.5">Dokumentasi kegiatan kajian, pengajian, dan rencana keagamaan desa</p>
        </div>
    </div>

    {{-- Stat cards --}}
    @php
        $totalKajian    = isset($kajianList) ? $kajianList->count() : 0;
        $kajianBulanIni = isset($kajianList) ? $kajianList->filter(fn($k) =>
            \Carbon\Carbon::parse($k->tanggal)->isCurrentMonth())->count() : 0;
        $kajianTahunIni = isset($kajianList) ? $kajianList->filter(fn($k) =>
            \Carbon\Carbon::parse($k->tanggal)->isCurrentYear())->count() : 0;
        $kajianBerdok   = isset($kajianList) ? $kajianList->filter(fn($k) => !empty($k->dokumentasi_path))->count() : 0;
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-book-open text-purple-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-gray-400">Total</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $totalKajian }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Total Kajian</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-calendar-day text-blue-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-blue-400">Bulan ini</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $kajianBulanIni }}</div>
            <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center">
                    <i class="fa-solid fa-calendar text-green-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-green-400">Tahun ini</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $kajianTahunIni }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Kajian {{ date('Y') }}</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-camera text-orange-500 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-orange-400">Terdokumentasi</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $kajianBerdok }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Ada foto dokumentasi</div>
        </div>
    </div>

    {{-- Tab pills --}}
    <div class="flex gap-1 mb-5 bg-slate-100 p-1 rounded-xl w-fit">
        <button onclick="switchKajianTab('daftarKajianTab','btnKajianDaftar')"
                id="btnKajianDaftar"
                class="kajian-tab-btn active-tab px-4 py-2 text-sm font-semibold rounded-lg transition bg-white text-gray-800 shadow-sm">
            <i class="fa-solid fa-list mr-1.5 text-xs"></i>Daftar Kajian
        </button>
        @if(Auth::user()->hasAnyRole(['super_admin','admin_desa','petugas_keagamaan']))
        <button onclick="switchKajianTab('tambahKajianTab','btnKajianTambah')"
                id="btnKajianTambah"
                class="kajian-tab-btn px-4 py-2 text-sm font-semibold rounded-lg transition text-gray-500 hover:text-gray-700">
            <i class="fa-solid fa-plus mr-1.5 text-xs"></i>Tambah Kajian
        </button>
        @endif
    </div>

    {{-- ── TAB: Daftar Kajian ─────────────────────────────────────────────── --}}
    <div id="daftarKajianTab">
        @if(isset($kajianList) && $kajianList->count() > 0)

        {{-- Filter bar --}}
        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <div class="relative flex-1 max-w-sm">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="searchKajian" oninput="filterKajianList()"
                       placeholder="Cari tema atau pemateri..."
                       class="sk-input pl-8 w-full text-sm">
            </div>
            <select id="filterBulanKajian" onchange="filterKajianList()"
                    class="sk-input text-sm w-full sm:w-auto">
                <option value="">Semua Bulan</option>
                @for($m=1;$m<=12;$m++)
                <option value="{{ $m }}">{{ \Carbon\Carbon::create(null,$m)->translatedFormat('F') }}</option>
                @endfor
            </select>
            <select id="filterTahunKajian" onchange="filterKajianList()"
                    class="sk-input text-sm w-full sm:w-auto">
                <option value="">Semua Tahun</option>
                @foreach(array_unique(($kajianList ?? collect())->map(fn($k)=>\Carbon\Carbon::parse($k->tanggal)->year)->toArray()) as $yr)
                <option value="{{ $yr }}">{{ $yr }}</option>
                @endforeach
            </select>
        </div>

        {{-- Kajian cards list --}}
        <div id="kajianCardsWrapper" class="space-y-4">
            @foreach($kajianList as $kajian)
            @php
                $bln  = \Carbon\Carbon::parse($kajian->tanggal)->month;
                $thn  = \Carbon\Carbon::parse($kajian->tanggal)->year;
                $tema = strtolower($kajian->tema ?? '');
                $pema = strtolower($kajian->pemateri ?? '');
            @endphp
            <div class="kajian-card sk-card rounded-xl p-5 border border-gray-100"
                 data-bulan="{{ $bln }}" data-tahun="{{ $thn }}"
                 data-tema="{{ $tema }}" data-pemateri="{{ $pema }}">
                <div class="flex flex-col md:flex-row md:items-start gap-4">
                    {{-- Foto / placeholder --}}
                    <div class="w-full md:w-32 h-24 rounded-xl overflow-hidden shrink-0 bg-purple-50 flex items-center justify-center">
                        @if($kajian->dokumentasi_path)
                        <img src="{{ asset($kajian->dokumentasi_path) }}"
                             alt="{{ $kajian->tema }}"
                             class="w-full h-full object-cover cursor-pointer"
                             onclick="window.open('{{ asset($kajian->dokumentasi_path) }}','_blank')">
                        @else
                        <i class="fa-solid fa-kaaba text-purple-200 text-3xl"></i>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                            <h3 class="font-bold text-gray-800 text-base leading-snug">{{ $kajian->tema }}</h3>
                            <span class="badge badge-purple text-xs whitespace-nowrap">
                                <i class="fa-regular fa-calendar mr-1"></i>
                                {{ \Carbon\Carbon::parse($kajian->tanggal)->format('d M Y') }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-1.5 gap-x-4 text-sm text-gray-600 mb-3">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-chalkboard-user text-gray-400 text-xs w-4"></i>
                                <span>{{ $kajian->pemateri ?: '—' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-gray-400 text-xs w-4"></i>
                                <span>{{ $kajian->lokasi ?: '—' }}</span>
                            </div>
                            @if($kajian->alamat_pemateri)
                            <div class="flex items-center gap-2 sm:col-span-2">
                                <i class="fa-solid fa-map-pin text-gray-400 text-xs w-4"></i>
                                <span class="text-xs text-gray-400">{{ $kajian->alamat_pemateri }}</span>
                            </div>
                            @endif
                        </div>

                        @if($kajian->daftar_hadir)
                        @php $hadir = is_string($kajian->daftar_hadir) ? json_decode($kajian->daftar_hadir, true) : []; @endphp
                        @if(is_array($hadir) && count($hadir) > 0)
                        <div class="flex items-start gap-2 mt-1">
                            <i class="fa-solid fa-users text-gray-400 text-xs w-4 mt-0.5 shrink-0"></i>
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice($hadir,0,5) as $nama)
                                <span class="badge badge-gray text-xs">{{ $nama }}</span>
                                @endforeach
                                @if(count($hadir) > 5)
                                <span class="badge badge-blue text-xs">+{{ count($hadir)-5 }} lainnya</span>
                                @endif
                            </div>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div id="noKajianFound" class="hidden text-center py-12 bg-slate-50 rounded-xl border border-dashed border-gray-200">
            <i class="fa-solid fa-search text-3xl text-gray-300 mb-3"></i>
            <p class="text-gray-400 text-sm">Tidak ada kajian yang sesuai filter</p>
        </div>

        @else
        <div class="text-center py-16 bg-slate-50 rounded-xl border border-dashed border-gray-200">
            <i class="fa-solid fa-kaaba text-5xl text-gray-300 mb-4"></i>
            <h3 class="font-semibold text-gray-500 mb-1">Belum ada data kajian</h3>
            <p class="text-sm text-gray-400">Tambahkan kajian pertama melalui tab "Tambah Kajian"</p>
        </div>
        @endif
    </div>

    {{-- ── TAB: Tambah Kajian ──────────────────────────────────────────────── --}}
    @if(Auth::user()->hasAnyRole(['super_admin','admin_desa','petugas_keagamaan']))
    <div id="tambahKajianTab" class="hidden">
        <div class="sk-card rounded-xl p-6 max-w-2xl">
            <h3 class="font-bold text-gray-800 mb-5 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-plus text-purple-600 text-xs"></i>
                </span>
                Input Data Kajian
            </h3>
            <form action="{{ route('kajian.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="sk-label">Tema / Judul Kajian <span class="text-red-500">*</span></label>
                        <input type="text" name="tema" required placeholder="Contoh: Kajian Rutin Bulanan — Kitab Riyadhus Shalihin"
                               class="sk-input w-full" value="{{ old('tema') }}">
                    </div>
                    <div>
                        <label class="sk-label">Tanggal Kajian <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" required class="sk-input w-full" value="{{ old('tanggal') }}">
                    </div>
                    <div>
                        <label class="sk-label">Nama Pemateri</label>
                        <input type="text" name="pemateri" placeholder="Nama ustadz / penceramah"
                               class="sk-input w-full" value="{{ old('pemateri') }}">
                    </div>
                    <div>
                        <label class="sk-label">Alamat Pemateri</label>
                        <input type="text" name="alamat_pemateri" placeholder="Asal daerah / pondok"
                               class="sk-input w-full" value="{{ old('alamat_pemateri') }}">
                    </div>
                    <div>
                        <label class="sk-label">Tempat Kajian</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Masjid Jami Al-Huda"
                               class="sk-input w-full" value="{{ old('lokasi') }}">
                    </div>
                    @if(isset($daftarAlamat) && $daftarAlamat->count() > 0)
                    <div class="sm:col-span-2">
                        <label class="sk-label">Alamat Tempat (Pilih dari data)</label>
                        <select name="id_alamat_lokasi" class="sk-input w-full">
                            <option value="">— Pilih alamat —</option>
                            @foreach($daftarAlamat as $alamat)
                            <option value="{{ $alamat->id_alamat }}">
                                {{ $alamat->alamat_lengkap }}, RT{{ $alamat->rt }}/RW{{ $alamat->rw }}, {{ $alamat->dusun }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="sm:col-span-2">
                        <label class="sk-label">Daftar Hadir <span class="text-xs text-gray-400">(pisahkan dengan koma)</span></label>
                        <textarea name="daftar_hadir_input" rows="3"
                                  placeholder="Ahmad, Budi, Siti, ..."
                                  class="sk-input w-full resize-none">{{ old('daftar_hadir_input') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sk-label">Upload Foto Dokumentasi</label>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-orange-300 transition cursor-pointer bg-slate-50">
                            <input type="file" name="dokumentasi" accept="image/*" class="w-full text-sm text-gray-600" id="fotoKajianInput">
                            <p class="text-xs text-gray-400 mt-2">JPG, PNG, WebP — Maks 5MB</p>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="sk-btn-primary">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i>Simpan Kajian
                    </button>
                    <button type="reset" class="sk-btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
function switchKajianTab(tabId, btnId) {
    ['daftarKajianTab','tambahKajianTab'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
    document.querySelectorAll('.kajian-tab-btn').forEach(btn => {
        btn.classList.remove('bg-white','text-gray-800','shadow-sm','active-tab');
        btn.classList.add('text-gray-500');
    });
    const tab = document.getElementById(tabId);
    const btn = document.getElementById(btnId);
    if (tab) tab.classList.remove('hidden');
    if (btn) {
        btn.classList.add('bg-white','text-gray-800','shadow-sm','active-tab');
        btn.classList.remove('text-gray-500');
    }
}

function filterKajianList() {
    const q     = (document.getElementById('searchKajian')?.value || '').toLowerCase().trim();
    const bulan = document.getElementById('filterBulanKajian')?.value || '';
    const tahun = document.getElementById('filterTahunKajian')?.value || '';
    const cards = document.querySelectorAll('.kajian-card');
    let visible = 0;
    cards.forEach(card => {
        const matchQ = !q || card.dataset.tema.includes(q) || card.dataset.pemateri.includes(q);
        const matchB = !bulan || card.dataset.bulan === bulan;
        const matchT = !tahun || card.dataset.tahun === tahun;
        const show = matchQ && matchB && matchT;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const noEl = document.getElementById('noKajianFound');
    if (noEl) noEl.classList.toggle('hidden', visible > 0);
}
</script>
@endpush
