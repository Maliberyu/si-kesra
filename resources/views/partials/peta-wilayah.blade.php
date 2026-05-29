{{-- Peta Wilayah — admin design system --}}
<div id="petaWilayah" class="menu-content hidden">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Peta Wilayah Desa</h2>
            <p class="text-sm text-gray-500 mt-0.5">Mapping koordinat, batas wilayah, dan lokasi penting desa</p>
        </div>
    </div>

    {{-- Stat cards --}}
    @php
        $totalWilayah  = isset($petaWilayah) ? $petaWilayah->count() : 0;
        $jumlahDusun   = isset($petaWilayah) ? $petaWilayah->where('jenis_wilayah','DUSUN')->count() : 0;
        $jumlahPosyandu= isset($petaWilayah) ? $petaWilayah->where('jenis_wilayah','POSYANDU')->count() : 0;
        $jumlahRtRw    = isset($petaWilayah) ? $petaWilayah->whereIn('jenis_wilayah',['RT','RW'])->count() : 0;
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center">
                    <i class="fa-solid fa-map-location-dot text-green-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-gray-400">Total</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $totalWilayah }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Total Titik Wilayah</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-village text-blue-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-blue-400">Dusun</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $jumlahDusun }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Titik Dusun</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-teal-50 flex items-center justify-center">
                    <i class="fa-solid fa-stethoscope text-teal-600 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-teal-400">Posyandu</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $jumlahPosyandu }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Titik Posyandu</div>
        </div>
        <div class="stat-card bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center">
                    <i class="fa-solid fa-signs-post text-orange-500 text-sm"></i>
                </div>
                <span class="text-xs font-semibold text-orange-400">RT/RW</span>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $jumlahRtRw }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Titik RT/RW</div>
        </div>
    </div>

    {{-- Tab pills --}}
    <div class="flex gap-1 mb-5 bg-slate-100 p-1 rounded-xl w-fit flex-wrap">
        <button onclick="switchPetaTab('tabPetaMap','btnPetaMap')"
                id="btnPetaMap"
                class="peta-tab-btn bg-white shadow-sm text-gray-800 px-4 py-2 text-sm font-semibold rounded-lg transition">
            <i class="fa-solid fa-map mr-1.5 text-xs"></i>Peta Interaktif
        </button>
        <button onclick="switchPetaTab('tabPetaDaftar','btnPetaDaftar')"
                id="btnPetaDaftar"
                class="peta-tab-btn text-gray-500 hover:text-gray-700 px-4 py-2 text-sm font-semibold rounded-lg transition">
            <i class="fa-solid fa-list mr-1.5 text-xs"></i>Daftar Wilayah
        </button>
        @if(Auth::user()->hasAnyRole(['super_admin','admin_desa','petugas_sensus']))
        <button onclick="switchPetaTab('tabPetaTambah','btnPetaTambah')"
                id="btnPetaTambah"
                class="peta-tab-btn text-gray-500 hover:text-gray-700 px-4 py-2 text-sm font-semibold rounded-lg transition">
            <i class="fa-solid fa-plus mr-1.5 text-xs"></i>Tambah Lokasi
        </button>
        @endif
    </div>

    {{-- ── TAB: Peta Interaktif ───────────────────────────────────────────── --}}
    <div id="tabPetaMap">
        {{-- Legend --}}
        <div class="flex flex-wrap gap-2 mb-3">
            @php
            $legendColors = ['DUSUN'=>['bg-green-100 text-green-700','#22c55e'],'POSYANDU'=>['bg-teal-100 text-teal-700','#14b8a6'],'RW'=>['bg-blue-100 text-blue-700','#3b82f6'],'RT'=>['bg-orange-100 text-orange-700','#f97316'],'LAINNYA'=>['bg-slate-100 text-slate-600','#94a3b8']];
            $jenisCount = isset($petaWilayah) ? $petaWilayah->groupBy('jenis_wilayah') : collect();
            @endphp
            @foreach($jenisCount as $jenis => $items)
            @php $lc = $legendColors[$jenis] ?? $legendColors['LAINNYA']; @endphp
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full {{ $lc[0] }}">
                <span class="w-2.5 h-2.5 rounded-full inline-block" style="background:{{ $lc[1] }}"></span>
                {{ $jenis }}: {{ $items->count() }}
            </span>
            @endforeach
        </div>
        <div class="sk-card rounded-xl overflow-hidden" style="height:500px;">
            <div id="mapPeta" style="height:100%; width:100%;"></div>
        </div>
    </div>

    {{-- ── TAB: Daftar Wilayah ────────────────────────────────────────────── --}}
    <div id="tabPetaDaftar" class="hidden">
        {{-- Flash messages --}}
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2 text-sm">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
        @endif

        {{-- Filter bar --}}
        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <div class="relative flex-1 max-w-xs">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="searchWilayah" oninput="filterWilayahTable()"
                       placeholder="Cari nama wilayah..."
                       class="sk-input pl-8 w-full text-sm">
            </div>
            <select id="filterJenisWilayah" onchange="filterWilayahTable()"
                    class="sk-input text-sm w-full sm:w-auto">
                <option value="">Semua Jenis</option>
                @foreach(['DUSUN','POSYANDU','RW','RT','LAINNYA'] as $jw)
                <option value="{{ $jw }}">{{ $jw }}</option>
                @endforeach
            </select>
        </div>

        @if(isset($petaWilayah) && $petaWilayah->count() > 0)
        <div class="sk-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sk-table w-full text-sm" id="tabelWilayah">
                    <thead>
                        <tr>
                            <th>Nama Wilayah</th>
                            <th>Jenis</th>
                            <th class="text-center hidden md:table-cell">Koordinat</th>
                            <th class="hidden lg:table-cell">Jml Penduduk</th>
                            <th class="hidden lg:table-cell">Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($petaWilayah as $wilayah)
                        @php $lc = $legendColors[$wilayah->jenis_wilayah ?? 'LAINNYA'] ?? $legendColors['LAINNYA']; @endphp
                        <tr class="wilayah-row"
                            data-nama="{{ strtolower($wilayah->nama_wilayah ?? '') }}"
                            data-jenis="{{ $wilayah->jenis_wilayah ?? 'LAINNYA' }}">
                            <td>
                                <div class="font-semibold text-gray-800">{{ $wilayah->nama_wilayah }}</div>
                                @if($wilayah->latitude && $wilayah->longitude)
                                <div class="text-xs text-gray-400 md:hidden">
                                    {{ number_format($wilayah->latitude,6) }}, {{ number_format($wilayah->longitude,6) }}
                                </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-xs {{ $lc[0] }}">{{ $wilayah->jenis_wilayah ?? '-' }}</span>
                            </td>
                            <td class="text-center hidden md:table-cell">
                                @if($wilayah->latitude && $wilayah->longitude)
                                <button onclick="flyToMarker({{ $wilayah->latitude }}, {{ $wilayah->longitude }})"
                                        class="text-xs text-blue-600 hover:underline font-mono">
                                    {{ number_format($wilayah->latitude,5) }}, {{ number_format($wilayah->longitude,5) }}
                                </button>
                                @else
                                <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="hidden lg:table-cell text-gray-600">
                                {{ $wilayah->jumlah_penduduk ? number_format($wilayah->jumlah_penduduk) : '—' }}
                            </td>
                            <td class="hidden lg:table-cell text-gray-500 max-w-xs">
                                <span class="truncate block max-w-[180px]" title="{{ $wilayah->deskripsi ?? '' }}">
                                    {{ \Illuminate\Support\Str::limit($wilayah->deskripsi ?? '—', 45) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if($wilayah->latitude && $wilayah->longitude)
                                    <button onclick="flyToMarker({{ $wilayah->latitude }},{{ $wilayah->longitude }}); switchPetaTab('tabPetaMap','btnPetaMap')"
                                            class="text-xs text-blue-600 hover:text-blue-800 font-medium transition">
                                        <i class="fa-solid fa-map-pin text-[10px]"></i>
                                    </button>
                                    @endif
                                    @if(Auth::user()->hasAnyRole(['super_admin','admin_desa','petugas_sensus']))
                                    <button onclick="editWilayah({{ $wilayah->id }})"
                                            class="text-xs text-orange-600 hover:text-orange-800 font-medium transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('peta.wilayah.destroy', $wilayah->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus {{ $wilayah->nama_wilayah }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium transition">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="text-center py-14 bg-slate-50 rounded-xl border border-dashed border-gray-200">
            <i class="fa-solid fa-map text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-400 text-sm">Belum ada data wilayah tercatat</p>
        </div>
        @endif
    </div>

    {{-- ── TAB: Tambah Lokasi ──────────────────────────────────────────────── --}}
    @if(Auth::user()->hasAnyRole(['super_admin','admin_desa','petugas_sensus']))
    <div id="tabPetaTambah" class="hidden">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
            <ul class="list-disc pl-4 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        <div class="sk-card rounded-xl p-6 max-w-2xl">
            <h3 class="font-bold text-gray-800 mb-5 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center">
                    <i class="fa-solid fa-plus text-green-600 text-xs"></i>
                </span>
                Tambah Titik Wilayah
            </h3>
            <form action="{{ route('peta.wilayah.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sk-label">Nama Wilayah <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_wilayah" required
                               placeholder="Contoh: Dusun Gagak 1"
                               class="sk-input w-full" value="{{ old('nama_wilayah') }}">
                    </div>
                    <div>
                        <label class="sk-label">Jenis Wilayah <span class="text-red-500">*</span></label>
                        <select name="jenis_wilayah" required class="sk-input w-full">
                            <option value="" disabled selected>— Pilih jenis —</option>
                            @foreach(['DUSUN'=>'Dusun','POSYANDU'=>'Posyandu','RW'=>'RW','RT'=>'RT','LAINNYA'=>'Lainnya'] as $val=>$lbl)
                            <option value="{{ $val }}" {{ old('jenis_wilayah')===$val?'selected':'' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sk-label">Latitude <span class="text-red-500">*</span></label>
                        <input type="number" step="0.00000001" name="latitude" id="input-latitude" required
                               placeholder="-7.123456" class="sk-input w-full" value="{{ old('latitude') }}">
                    </div>
                    <div>
                        <label class="sk-label">Longitude <span class="text-red-500">*</span></label>
                        <input type="number" step="0.00000001" name="longitude" id="input-longitude" required
                               placeholder="110.123456" class="sk-input w-full" value="{{ old('longitude') }}">
                    </div>
                    <div class="sm:col-span-2">
                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl border border-blue-100">
                            <button type="button" onclick="getCurrentLocation()"
                                    class="sk-btn-primary text-xs px-3 py-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-location-crosshairs text-[10px]"></i>
                                Ambil Lokasi GPS
                            </button>
                            <span id="location-status" class="text-xs text-blue-600 font-medium"></span>
                        </div>
                    </div>
                    <div>
                        <label class="sk-label">Jumlah Penduduk / KK</label>
                        <input type="number" name="jumlah_penduduk"
                               placeholder="0" class="sk-input w-full" value="{{ old('jumlah_penduduk') }}">
                    </div>
                    <div>
                        <label class="sk-label">Foto Wilayah</label>
                        <input type="file" name="poto" accept="image/*"
                               class="sk-input w-full text-sm text-gray-600">
                        <p class="text-xs text-gray-400 mt-1">JPG/PNG, maks 2MB</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sk-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                                  placeholder="Keterangan singkat wilayah..."
                                  class="sk-input w-full resize-none">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="sk-btn-primary">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i>Simpan Wilayah
                    </button>
                    <button type="reset" class="sk-btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- ── Modal Edit Wilayah ──────────────────────────────────────────────── --}}
    @if(Auth::user()->hasAnyRole(['super_admin','admin_desa','petugas_sensus']))
    <div id="modalEditWilayah" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Edit Wilayah</h3>
                <button onclick="closeEditWilayah()"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <form id="formEditWilayah" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="sk-label">Nama Wilayah</label>
                        <input type="text" name="nama_wilayah" id="editNamaWilayah" class="sk-input w-full">
                    </div>
                    <div>
                        <label class="sk-label">Jenis Wilayah</label>
                        <select name="jenis_wilayah" id="editJenisWilayah" class="sk-input w-full">
                            @foreach(['DUSUN'=>'Dusun','POSYANDU'=>'Posyandu','RW'=>'RW','RT'=>'RT','LAINNYA'=>'Lainnya'] as $val=>$lbl)
                            <option value="{{ $val }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sk-label">Jumlah Penduduk</label>
                        <input type="number" name="jumlah_penduduk" id="editJumlahPenduduk" class="sk-input w-full">
                    </div>
                    <div>
                        <label class="sk-label">Latitude</label>
                        <input type="number" step="0.00000001" name="latitude" id="editLat" class="sk-input w-full">
                    </div>
                    <div>
                        <label class="sk-label">Longitude</label>
                        <input type="number" step="0.00000001" name="longitude" id="editLng" class="sk-input w-full">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sk-label">Deskripsi</label>
                        <textarea name="deskripsi" id="editDeskripsi" rows="3" class="sk-input w-full resize-none"></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="sk-btn-primary">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i>Perbarui
                    </button>
                    <button type="button" onclick="closeEditWilayah()" class="sk-btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>

{{-- ── INLINE SCRIPT: Tab switching & edit modal (tidak butuh Leaflet) ── --}}
<script>
function switchPetaTab(tabId, btnId) {
    ['tabPetaMap','tabPetaDaftar','tabPetaTambah'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
    document.querySelectorAll('.peta-tab-btn').forEach(function(btn) {
        btn.classList.remove('bg-white','shadow-sm','text-gray-800');
        btn.classList.add('text-gray-500');
    });
    var tab = document.getElementById(tabId);
    var btn = document.getElementById(btnId);
    if (tab) {
        tab.classList.remove('hidden');
        if (tabId === 'tabPetaMap' && typeof initPetaAdmin === 'function') {
            setTimeout(initPetaAdmin, 100);
        }
    }
    if (btn) {
        btn.classList.add('bg-white','shadow-sm','text-gray-800');
        btn.classList.remove('text-gray-500');
    }
}

function filterWilayahTable() {
    var q     = (document.getElementById('searchWilayah') ? document.getElementById('searchWilayah').value : '').toLowerCase();
    var jenis = document.getElementById('filterJenisWilayah') ? document.getElementById('filterJenisWilayah').value : '';
    document.querySelectorAll('.wilayah-row').forEach(function(row) {
        var matchQ = !q || row.dataset.nama.includes(q);
        var matchJ = !jenis || row.dataset.jenis === jenis;
        row.style.display = (matchQ && matchJ) ? '' : 'none';
    });
}

var _wilayahEditData = {};
@if(isset($petaWilayah))
@foreach($petaWilayah as $wil)
_wilayahEditData[{{ $wil->id }}] = @json($wil);
@endforeach
@endif

function editWilayah(id) {
    var w = _wilayahEditData[id];
    if (!w) { alert('Data tidak ditemukan'); return; }
    document.getElementById('editNamaWilayah').value     = w.nama_wilayah || '';
    document.getElementById('editJenisWilayah').value    = w.jenis_wilayah || 'LAINNYA';
    document.getElementById('editJumlahPenduduk').value  = w.jumlah_penduduk || '';
    document.getElementById('editLat').value             = w.latitude || '';
    document.getElementById('editLng').value             = w.longitude || '';
    document.getElementById('editDeskripsi').value       = w.deskripsi || '';
    var form = document.getElementById('formEditWilayah');
    if (form) form.action = '{{ url("peta-wilayah") }}/' + id;
    document.getElementById('modalEditWilayah').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeEditWilayah() {
    document.getElementById('modalEditWilayah').classList.add('hidden');
    document.body.style.overflow = '';
}
var _modalEl = document.getElementById('modalEditWilayah');
if (_modalEl) {
    _modalEl.addEventListener('click', function(e) {
        if (e.target.id === 'modalEditWilayah') closeEditWilayah();
    });
}
</script>

@push('scripts')
<script>
// ── Peta Leaflet — butuh Leaflet CDN dimuat terlebih dahulu ──
var adminMap = null;
var _petaMapReady = false;
var petaAdminData = @json($petaWilayah ?? collect());

function initLeafletPeta() { initPetaAdmin(); }

function initPetaAdmin() {
    if (adminMap || _petaMapReady) return;
    if (typeof L === 'undefined') { setTimeout(initPetaAdmin, 200); return; }
    _petaMapReady = true;
    var coords = petaAdminData.filter(function(w) { return w.latitude && w.longitude; });
    var center = coords.length > 0 ? [coords[0].latitude, coords[0].longitude] : [-7.0, 110.4];
    adminMap = L.map('mapPeta', { scrollWheelZoom: true }).setView(center, 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(adminMap);
    var colors = { DUSUN:'#22c55e', POSYANDU:'#14b8a6', RW:'#3b82f6', RT:'#f97316', LAINNYA:'#94a3b8' };
    coords.forEach(function(w) {
        var color = colors[w.jenis_wilayah] || colors.LAINNYA;
        var marker = L.circleMarker([w.latitude, w.longitude], {
            radius: 9, color: '#fff', weight: 2, fillColor: color, fillOpacity: 0.9
        }).addTo(adminMap);
        marker.bindPopup(
            '<div style="min-width:140px">' +
            '<strong style="font-size:.9em">' + (w.nama_wilayah||'') + '</strong><br>' +
            '<span style="color:' + color + ';font-size:.75em;font-weight:600">' + (w.jenis_wilayah||'') + '</span>' +
            (w.jumlah_penduduk ? '<br><small>Penduduk: ' + Number(w.jumlah_penduduk).toLocaleString('id-ID') + '</small>' : '') +
            (w.deskripsi ? '<br><small style="color:#64748b">' + w.deskripsi + '</small>' : '') +
            '</div>'
        );
        marker.on('click', function() {
            var latEl = document.getElementById('input-latitude');
            var lngEl = document.getElementById('input-longitude');
            if (latEl) latEl.value = w.latitude;
            if (lngEl) lngEl.value = w.longitude;
        });
    });
    adminMap.on('click', function(e) {
        var latEl = document.getElementById('input-latitude');
        var lngEl = document.getElementById('input-longitude');
        var stEl  = document.getElementById('location-status');
        if (latEl) latEl.value  = e.latlng.lat.toFixed(8);
        if (lngEl) lngEl.value = e.latlng.lng.toFixed(8);
        if (stEl)  stEl.textContent = 'Koordinat ditentukan dari klik peta';
    });
    adminMap.invalidateSize();
}

function flyToMarker(lat, lng) {
    if (!adminMap) { initPetaAdmin(); return; }
    adminMap.flyTo([lat, lng], 17, { animate: true, duration: 1.2 });
}

document.addEventListener('DOMContentLoaded', function() {
    var hash = new URLSearchParams(window.location.search).get('tab');
    if (hash === 'petaWilayah') {
        @if($errors->any())
        switchPetaTab('tabPetaTambah', 'btnPetaTambah');
        @else
        setTimeout(initPetaAdmin, 300);
        @endif
    }
});
</script>
@endpush
