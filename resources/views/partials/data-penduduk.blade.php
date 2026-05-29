{{-- Data Penduduk — admin design system --}}
<div id="dataPenduduk" class="menu-content hidden">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Data Penduduk</h2>
            <p class="text-sm text-gray-500 mt-0.5">Daftar lengkap penduduk desa beserta data kependudukan</p>
        </div>
    </div>

    {{-- Stat cards --}}
    @php
        $statLaki     = isset($pendudukList) ? $pendudukList->count() : 0;  // fallback, controller already has $totalLaki
        $totalAll     = isset($totalLaki) && isset($totalPerempuan) ? ($totalLaki + $totalPerempuan) : $statLaki;
        $laki         = $totalLaki ?? 0;
        $perempuan    = $totalPerempuan ?? 0;
        $totalKKStat  = $totalKK ?? 0;
        $totalDusunStat = $totalDusun ?? 0;
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-users text-blue-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-gray-400">Jiwa</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ number_format($totalAll) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Total Penduduk</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-house text-orange-500 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-gray-400">KK</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ number_format($totalKKStat) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Kartu Keluarga</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-sky-50 flex items-center justify-center">
                    <i class="fa-solid fa-person text-sky-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-blue-400">L</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ number_format($laki) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Laki-laki</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-pink-50 flex items-center justify-center">
                    <i class="fa-solid fa-person-dress text-pink-500 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-pink-400">P</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ number_format($perempuan) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Perempuan</div>
        </div>
    </div>

    {{-- ── Detail Penduduk (hanya tampil jika ada $penduduk) ──────────────── --}}
    @if(isset($penduduk) && $penduduk)
    <div class="sk-card rounded-xl overflow-hidden mb-6">
        {{-- Back bar --}}
        <div class="px-5 py-3 bg-slate-50 border-b border-gray-100 flex items-center justify-between">
            <span class="text-sm font-semibold text-gray-600 flex items-center gap-2">
                <i class="fa-solid fa-id-card text-orange-500"></i>
                Detail: {{ $penduduk->nama_lengkap }}
            </span>
            <a href="{{ route('dashboard', ['tab'=>'dataPenduduk']) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Kembali ke daftar
            </a>
        </div>

        {{-- Detail tabs --}}
        <div class="flex gap-1 m-4 bg-slate-100 p-1 rounded-xl w-fit">
            @foreach(['identitas'=>'Identitas','alamat'=>'Alamat','sosialekon'=>'Sosial &amp; Ekonomi','keluarga'=>'Keluarga'] as $tabId => $tabLabel)
            <button onclick="switchPendudukTab('tab{{ $tabId }}')"
                    class="penduduk-tab-btn {{ $loop->first ? 'bg-white shadow-sm text-gray-800' : 'text-gray-500' }} px-3 py-1.5 text-xs font-semibold rounded-lg transition">
                {!! $tabLabel !!}
            </button>
            @endforeach
        </div>

        {{-- Identitas --}}
        <div id="tabidentitas" class="penduduk-tab-panel px-5 pb-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                $fields = [
                    ['NIK', $penduduk->nik ?? '-'],
                    ['No. KK', $penduduk->no_kk ?? '-'],
                    ['Jenis Kelamin', ($penduduk->jenis_kelamin ?? '') === 'L' ? 'Laki-laki' : 'Perempuan'],
                    ['Tempat Lahir', $penduduk->tempat_lahir ?? '-'],
                    ['Tanggal Lahir', isset($penduduk->tanggal_lahir) ? \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d F Y') : '-'],
                    ['Agama', $penduduk->agama ?? '-'],
                    ['Gol. Darah', $penduduk->golongan_darah ?? '-'],
                    ['Status Hidup', $penduduk->status_hidup ?? '-'],
                    ['Status Perkawinan', $penduduk->status_perkawinan ?? '-'],
                ];
                @endphp
                @foreach($fields as [$label, $value])
                <div class="bg-slate-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 font-medium mb-0.5">{{ $label }}</div>
                    <div class="text-sm font-semibold text-gray-800">{{ $value }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Alamat --}}
        <div id="tabalamat" class="penduduk-tab-panel hidden px-5 pb-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                $alamatFields = [
                    ['Alamat Lengkap', $penduduk->alamat_lengkap ?? '-'],
                    ['Dusun', $penduduk->dusun ?? '-'],
                    ['RT / RW', ($penduduk->rt ?? '-') . ' / ' . ($penduduk->rw ?? '-')],
                    ['Desa/Kelurahan', $penduduk->desa_kelurahan ?? '-'],
                    ['Kecamatan', $penduduk->kecamatan ?? '-'],
                    ['Kabupaten/Kota', $penduduk->kabupaten_kota ?? '-'],
                    ['Provinsi', $penduduk->provinsi ?? '-'],
                    ['Kode Pos', $penduduk->kode_pos ?? '-'],
                ];
                @endphp
                @foreach($alamatFields as [$label, $value])
                <div class="bg-slate-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 font-medium mb-0.5">{{ $label }}</div>
                    <div class="text-sm font-semibold text-gray-800">{{ $value }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Sosial & Ekonomi --}}
        <div id="tabsosialekon" class="penduduk-tab-panel hidden px-5 pb-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                $sosialFields = [
                    ['Pendidikan Terakhir', $penduduk->pendidikan_terakhir ?? '-'],
                    ['Pekerjaan', $penduduk->pekerjaan ?? '-'],
                    ['Penghasilan/Bulan', isset($penduduk->penghasilan_per_bulan) ? 'Rp '.number_format($penduduk->penghasilan_per_bulan,0,',','.') : '-'],
                    ['Disabilitas', ($penduduk->disabilitas ?? '') === 'Ya' ? 'Ya ('.($penduduk->jenis_disabilitas ?? '-').')' : 'Tidak'],
                    ['Status Rumah', $penduduk->status_rumah ?? '-'],
                    ['Bansos', $penduduk->daftar_bansos ?? '-'],
                    ['Kategori Usia', $penduduk->kategori_usia ?? '-'],
                    ['MCK', $penduduk->kepemilikan_wc ?? '-'],
                    ['Jenis Lantai', $penduduk->jenis_lantai ?? '-'],
                    ['Jenis Dinding', $penduduk->jenis_dinding ?? '-'],
                    ['Sumber Air', $penduduk->sumber_air ?? '-'],
                    ['Sumber Listrik', $penduduk->sumber_listrik ?? '-'],
                    ['Jml Penghuni', $penduduk->jumlah_penghuni_rumah ?? '-'],
                    ['Luas Lantai', $penduduk->luas_lantai ?? '-'],
                    ['Pembuangan Tinja', $penduduk->tempat_pembuangan_akhir_tinja ?? '-'],
                ];
                @endphp
                @foreach($sosialFields as [$label, $value])
                <div class="bg-slate-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 font-medium mb-0.5">{{ $label }}</div>
                    <div class="text-sm font-semibold text-gray-800">{{ $value }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Keluarga --}}
        <div id="tabkeluarga" class="penduduk-tab-panel hidden px-5 pb-5">
            <div class="flex items-center gap-2 mb-3">
                <i class="fa-solid fa-house text-orange-500 text-xs"></i>
                <span class="text-sm font-semibold text-gray-600">No. KK: {{ $penduduk->no_kk ?? '-' }}</span>
            </div>
            @if(($anggotaKeluarga ?? collect())->count() > 1)
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="sk-table w-full text-sm">
                    <thead>
                        <tr>
                            <th>No</th><th>Nama Lengkap</th><th>NIK</th>
                            <th>Jenis Kelamin</th><th>Hubungan dalam KK</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($anggotaKeluarga as $anggota)
                        <tr class="{{ $anggota->id_penduduk == $penduduk->id_penduduk ? 'bg-orange-50' : '' }}">
                            <td class="text-center text-gray-500">{{ $loop->iteration }}</td>
                            <td class="font-medium">
                                {{ $anggota->nama_lengkap }}
                                @if($anggota->id_penduduk == $penduduk->id_penduduk)
                                <span class="badge badge-orange ml-1 text-xs">Dipilih</span>
                                @endif
                            </td>
                            <td class="text-gray-500">{{ $anggota->nik }}</td>
                            <td>{{ ($anggota->jenis_kelamin ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>
                                @php
                                $hub = $anggota->status_dalam_keluarga ?? $anggota->hubungan_dengan_kk ?? '-';
                                $badgeHub = match($hub) { 'Kepala Keluarga'=>'badge-blue','Istri'=>'badge-purple','Anak'=>'badge-green', default=>'badge-gray' };
                                @endphp
                                <span class="badge {{ $badgeHub }} text-xs">{{ $hub }}</span>
                            </td>
                            <td class="text-center">
                                @if($anggota->id_penduduk != $penduduk->id_penduduk)
                                <a href="{{ route('penduduk.detail', $anggota->id_penduduk) }}"
                                   class="text-blue-600 hover:underline text-xs font-medium">Detail</a>
                                @else
                                <span class="text-gray-400 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-sm text-gray-400 italic">Tidak ada anggota keluarga lain dengan No. KK ini.</p>
            @endif
        </div>
    </div>
    @endif

    {{-- ── Daftar Penduduk ─────────────────────────────────────────────────── --}}
    <div class="sk-card rounded-xl overflow-hidden">
        {{-- Filter bar --}}
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
            <h3 class="font-semibold text-gray-700 text-sm">
                Daftar Penduduk
                <span class="ml-1.5 badge badge-blue text-xs">{{ isset($pendudukList) ? $pendudukList->count() : 0 }}</span>
            </h3>
            <div class="flex flex-wrap gap-2 items-center">
                <div class="relative">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" id="searchPenduduk" oninput="filterPendudukTable()"
                           placeholder="Cari nama / NIK..."
                           class="sk-input pl-8 text-sm w-48 sm:w-56">
                </div>
                <select id="filterDusunPenduduk" onchange="filterPendudukTable()"
                        class="sk-input text-sm w-full sm:w-auto">
                    <option value="">Semua Dusun</option>
                    @php
                    $dusunList = isset($pendudukList) ? $pendudukList->pluck('dusun')->filter()->unique()->sort()->values() : collect();
                    @endphp
                    @foreach($dusunList as $d)
                    <option value="{{ strtolower($d) }}">{{ $d }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="sk-table w-full text-sm" id="tablePenduduk">
                <thead>
                    <tr>
                        <th class="text-center w-10">No</th>
                        <th>Nama Lengkap</th>
                        <th class="hidden sm:table-cell">NIK</th>
                        <th class="hidden md:table-cell">Dusun</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="bodyPenduduk">
                    @forelse($pendudukList as $p)
                    <tr class="penduduk-row"
                        data-nama="{{ strtolower($p->nama_lengkap ?? '') }}"
                        data-nik="{{ $p->nik ?? '' }}"
                        data-dusun="{{ strtolower($p->dusun ?? '') }}">
                        <td class="text-center text-gray-500">{{ $loop->iteration }}</td>
                        <td>
                            <div class="font-semibold text-gray-800">{{ $p->nama_lengkap }}</div>
                            <div class="text-xs text-gray-400 sm:hidden">{{ $p->nik }}</div>
                        </td>
                        <td class="hidden sm:table-cell text-gray-500 font-mono text-xs">{{ $p->nik }}</td>
                        <td class="hidden md:table-cell">
                            @if($p->dusun)
                            <span class="badge badge-green text-xs">{{ $p->dusun }}</span>
                            @else
                            <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('penduduk.detail', $p->id_penduduk) }}"
                               class="sk-btn-secondary text-xs px-3 py-1">
                                <i class="fa-solid fa-eye text-[10px] mr-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-400">
                            <i class="fa-solid fa-users text-3xl mb-3 opacity-30 block"></i>
                            Belum ada data penduduk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Info row --}}
        <div class="px-5 py-3 bg-slate-50 border-t border-gray-100 flex items-center justify-between">
            <span id="infoPendudukCount" class="text-xs text-gray-400">
                Menampilkan {{ isset($pendudukList) ? $pendudukList->count() : 0 }} data
            </span>
        </div>
    </div>

</div>

@push('scripts')
<script>
function filterPendudukTable() {
    const q     = (document.getElementById('searchPenduduk')?.value || '').toLowerCase().trim();
    const dusun = (document.getElementById('filterDusunPenduduk')?.value || '').toLowerCase();
    const rows  = document.querySelectorAll('.penduduk-row');
    let count   = 0;
    rows.forEach(row => {
        const matchQ = !q || row.dataset.nama.includes(q) || row.dataset.nik.includes(q);
        const matchD = !dusun || row.dataset.dusun.includes(dusun);
        const show   = matchQ && matchD;
        row.style.display = show ? '' : 'none';
        if (show) count++;
    });
    const info = document.getElementById('infoPendudukCount');
    if (info) info.textContent = `Menampilkan ${count} data`;
}

function switchPendudukTab(activeId) {
    document.querySelectorAll('.penduduk-tab-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.penduduk-tab-btn').forEach(b => {
        b.classList.remove('bg-white','shadow-sm','text-gray-800');
        b.classList.add('text-gray-500');
    });
    const panel = document.getElementById(activeId);
    if (panel) panel.classList.remove('hidden');
    // activate clicked button — find by onClick
    document.querySelectorAll('.penduduk-tab-btn').forEach(b => {
        if (b.getAttribute('onclick')?.includes("'" + activeId + "'")) {
            b.classList.add('bg-white','shadow-sm','text-gray-800');
            b.classList.remove('text-gray-500');
        }
    });
}
</script>
@endpush
