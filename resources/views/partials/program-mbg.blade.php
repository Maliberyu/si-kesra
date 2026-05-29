{{-- Program MBG --}}
<div id="serapanMbg" class="menu-content hidden">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Program Makan Bergizi Gratis (MBG)</h2>
      <p class="text-sm text-slate-500 mt-0.5">Serapan, penerima, dan rekonsiliasi pencairan dana</p>
    </div>
    <button onclick="showMbgTab('input')" class="sk-btn sk-btn-primary">
      <i class="fas fa-plus"></i> Input Data Harian
    </button>
  </div>

  {{-- Tab Pills --}}
  <div class="flex gap-2 mb-5 bg-slate-100 p-1 rounded-xl w-fit flex-wrap">
    <button id="mbgBtnRekap" onclick="showMbgTab('rekap')" class="mbg-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-chart-bar mr-1.5"></i> Rekapitulasi
    </button>
    <button id="mbgBtnRiwayat" onclick="showMbgTab('riwayat')" class="mbg-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-table mr-1.5"></i> Riwayat Harian
    </button>
    <button id="mbgBtnInput" onclick="showMbgTab('input')" class="mbg-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-edit mr-1.5"></i> Input Data
    </button>
    <button id="mbgBtnPencairan" onclick="showMbgTab('pencairan')" class="mbg-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-money-bill-wave mr-1.5"></i> Pencairan
    </button>
  </div>

  {{-- ════════ TAB: REKAPITULASI ════════ --}}
  <div id="mbgTabRekap" class="mbg-tab-content hidden">
    @php
      $totalAnggaran  = collect($serapanMbgList ?? [])->sum('jumlah_anggaran');
      $totalRealisasi = collect($serapanMbgList ?? [])->sum('realisasi');
      $totalPorsi     = collect($serapanMbgList ?? [])->sum(fn($r) =>
        ($r->sd??0)+($r->smp??0)+($r->sma??0)+($r->bayi??0)+($r->balita??0)+($r->ibu_hamil??0)+($r->lansia??0)
      );
      $totalPenerima  = collect($serapanMbgList ?? [])->sum(fn($r) =>
        ($r->sd_penerima??0)+($r->smp_penerima??0)+($r->sma_penerima??0)+($r->bayi_penerima??0)+($r->balita_penerima??0)+($r->ibu_hamil_penerima??0)+($r->lansia_penerima??0)
      );
      $persenSerapan  = $totalAnggaran > 0 ? round(($totalRealisasi / $totalAnggaran) * 100, 1) : 0;
      $selisih        = $totalAnggaran - $totalRealisasi;
    @endphp

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
      <div class="stat-card" style="border-color:#3b82f6">
        <div class="stat-label mb-1"><i class="fas fa-calculator mr-1 text-blue-400"></i> Total Anggaran</div>
        <div class="stat-value text-blue-600" style="font-size:1.3rem">Rp {{ number_format($totalAnggaran,0,',','.') }}</div>
        <div class="text-xs text-slate-400 mt-1">akumulasi</div>
      </div>
      <div class="stat-card" style="border-color:#10b981">
        <div class="stat-label mb-1"><i class="fas fa-check-circle mr-1 text-emerald-400"></i> Total Realisasi</div>
        <div class="stat-value text-emerald-600" style="font-size:1.3rem">Rp {{ number_format($totalRealisasi,0,',','.') }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $persenSerapan }}% terserap</div>
      </div>
      <div class="stat-card" style="border-color:#f97316">
        <div class="stat-label mb-1"><i class="fas fa-users mr-1 text-orange-400"></i> Total Penerima</div>
        <div class="stat-value text-orange-600">{{ number_format($totalPenerima) }}</div>
        <div class="text-xs text-slate-400 mt-1">dari {{ number_format($totalPorsi) }} porsi</div>
      </div>
      <div class="stat-card" style="border-color:{{ $selisih > 0 ? '#f59e0b' : '#dc2626' }}">
        <div class="stat-label mb-1"><i class="fas fa-balance-scale mr-1 {{ $selisih > 0 ? 'text-amber-400' : 'text-red-400' }}"></i> Selisih</div>
        <div class="stat-value {{ $selisih > 0 ? 'text-amber-600' : 'text-red-600' }}" style="font-size:1.3rem">
          {{ $selisih >= 0 ? '+' : '' }}Rp {{ number_format(abs($selisih),0,',','.') }}
        </div>
        <div class="text-xs text-slate-400 mt-1">{{ $selisih >= 0 ? 'sisa anggaran' : 'melebihi anggaran' }}</div>
      </div>
    </div>

    {{-- Progress Serapan --}}
    <div class="sk-card p-5 mb-5">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-slate-800">Persentase Serapan Dana MBG</h3>
        <span class="text-2xl font-bold {{ $persenSerapan >= 80 ? 'text-green-600' : ($persenSerapan >= 50 ? 'text-amber-600' : 'text-red-600') }}">{{ $persenSerapan }}%</span>
      </div>
      <div class="h-4 bg-slate-100 rounded-full overflow-hidden">
        <div class="h-full rounded-full transition-all duration-1000
          {{ $persenSerapan >= 80 ? 'bg-green-500' : ($persenSerapan >= 50 ? 'bg-amber-500' : 'bg-red-500') }}"
             style="width:{{ min($persenSerapan, 100) }}%"></div>
      </div>
      <div class="flex justify-between text-xs text-slate-400 mt-1.5">
        <span>0%</span>
        <span>50%</span>
        <span>100%</span>
      </div>
    </div>

    {{-- Chart Serapan per Kategori --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <div class="sk-card p-5">
        <h3 class="font-semibold text-slate-800 mb-4">Serapan per Kategori</h3>
        <div style="height:240px;position:relative">
          <canvas id="chartMbgKategori"></canvas>
        </div>
      </div>
      <div class="sk-card p-5">
        <h3 class="font-semibold text-slate-800 mb-4">Anggaran vs Realisasi per Hari</h3>
        <div style="height:240px;position:relative">
          <canvas id="chartMbgTrend"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- ════════ TAB: RIWAYAT HARIAN ════════ --}}
  <div id="mbgTabRiwayat" class="mbg-tab-content hidden">
    <div class="sk-card">
      <div class="flex items-center justify-between p-5 border-b border-slate-100">
        <h3 class="font-semibold text-slate-800">Riwayat Data Harian MBG</h3>
        <span class="text-xs text-slate-400">{{ collect($serapanMbgList ?? [])->count() }} entri</span>
      </div>
      <div class="overflow-x-auto">
        <table class="sk-table w-full text-xs">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th class="text-center">SD</th>
              <th class="text-center">SMP</th>
              <th class="text-center">SMA</th>
              <th class="text-center">Bayi</th>
              <th class="text-center">Balita</th>
              <th class="text-center">Ibu Hamil</th>
              <th class="text-center">Lansia</th>
              <th class="text-right">Anggaran</th>
              <th class="text-right">Realisasi</th>
              <th class="text-center">Serapan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($serapanMbgList ?? [] as $item)
            @php
              $angg  = $item->jumlah_anggaran ?? 0;
              $real  = $item->realisasi ?? 0;
              $pct   = $angg > 0 ? round(($real / $angg) * 100, 1) : 0;
              $sel   = $angg - $real;
            @endphp
            <tr>
              <td class="font-medium whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMM Y') }}</td>

              @foreach(['sd','smp','sma','bayi','balita','ibu_hamil','lansia'] as $kat)
              @php
                $total   = $item->{$kat} ?? 0;
                $penerima = $item->{$kat.'_penerima'} ?? 0;
                $pctKat  = $total > 0 ? round(($penerima / $total) * 100) : 0;
              @endphp
              <td class="text-center">
                @if($total > 0)
                  <div class="font-semibold">{{ number_format($penerima) }}<span class="text-slate-400">/{{ number_format($total) }}</span></div>
                  <div class="{{ $pctKat >= 80 ? 'text-green-600' : 'text-amber-600' }} font-bold">{{ $pctKat }}%</div>
                  @if($item->{$kat.'_dokumentasi'} ?? null)
                    <a href="{{ asset('storage/'.$item->{$kat.'_dokumentasi'}) }}" target="_blank"
                       class="text-purple-500 hover:underline"><i class="fas fa-image"></i></a>
                  @endif
                @else
                  <span class="text-slate-300">—</span>
                @endif
              </td>
              @endforeach

              <td class="text-right font-mono">Rp {{ number_format($angg,0,',','.') }}</td>
              <td class="text-right font-mono">Rp {{ number_format($real,0,',','.') }}</td>
              <td class="text-center">
                <span class="badge {{ $pct >= 80 ? 'badge-green' : ($pct >= 50 ? 'badge-yellow' : 'badge-red') }}">{{ $pct }}%</span>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="11" class="text-center py-12 text-slate-400">
                <i class="fas fa-utensils text-3xl mb-3 block text-slate-300"></i>
                Belum ada data MBG
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ════════ TAB: INPUT DATA ════════ --}}
  <div id="mbgTabInput" class="mbg-tab-content hidden">
    <div class="sk-card">
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 rounded-t-xl">
        <h3 class="font-semibold text-slate-800">Input Data Harian MBG</h3>
        <p class="text-xs text-slate-500 mt-0.5">Harga per porsi: <strong>Rp 15.000</strong> · Anggaran & realisasi dihitung otomatis</p>
      </div>
      <form action="{{ route('serapan.mbg.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf

        {{-- Tanggal --}}
        <div class="mb-5">
          <label class="sk-label">Tanggal <span class="text-red-500">*</span></label>
          <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="sk-input w-48">
        </div>

        {{-- Grid Kategori --}}
        @php
          $daftarAsalSppg = ['Cigalontang 01','Cigalontang 02','Cigalontang 03','Cigalontang 04','Cigalontang 05'];
          $kategoriMbg = [
            ['key'=>'sd',        'label'=>'SD',         'color'=>'blue'],
            ['key'=>'smp',       'label'=>'SMP',        'color'=>'purple'],
            ['key'=>'sma',       'label'=>'SMA',        'color'=>'green'],
            ['key'=>'bayi',      'label'=>'Bayi',       'color'=>'pink'],
            ['key'=>'balita',    'label'=>'Balita',     'color'=>'amber'],
            ['key'=>'ibu_hamil', 'label'=>'Ibu Hamil',  'color'=>'red'],
            ['key'=>'lansia',    'label'=>'Lansia',     'color'=>'indigo'],
          ];
          $borderColor = [
            'blue'=>'border-blue-400','purple'=>'border-purple-400','green'=>'border-green-400',
            'pink'=>'border-pink-400','amber'=>'border-amber-400','red'=>'border-red-400','indigo'=>'border-indigo-400',
          ];
          $textColor = [
            'blue'=>'text-blue-700','purple'=>'text-purple-700','green'=>'text-green-700',
            'pink'=>'text-pink-700','amber'=>'text-amber-700','red'=>'text-red-700','indigo'=>'text-indigo-700',
          ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
          @foreach($kategoriMbg as $kat)
          <div class="border-l-4 {{ $borderColor[$kat['color']] }} bg-slate-50 rounded-r-xl p-4">
            <h4 class="font-bold {{ $textColor[$kat['color']] }} mb-3 flex items-center gap-2">
              <i class="fas fa-graduation-cap text-sm"></i> {{ $kat['label'] }}
            </h4>
            <div class="grid grid-cols-2 gap-2 mb-2">
              <div>
                <label class="sk-label text-xs">Total Porsi</label>
                <input type="number" name="{{ $kat['key'] }}" min="0"
                       class="sk-input mbg-total text-sm" data-kat="{{ $kat['key'] }}"
                       placeholder="0">
              </div>
              <div>
                <label class="sk-label text-xs">Penerima</label>
                <input type="number" name="{{ $kat['key'] }}_penerima" min="0"
                       class="sk-input mbg-penerima text-sm" data-kat="{{ $kat['key'] }}"
                       placeholder="0">
              </div>
            </div>
            <div class="mb-2">
              <label class="sk-label text-xs">Asal SPPG</label>
              <select name="{{ $kat['key'] }}_asal_sppg" class="sk-input text-sm">
                <option value="">— Pilih —</option>
                @foreach($daftarAsalSppg as $sppg)
                  <option value="{{ $sppg }}">{{ $sppg }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-2">
              <label class="sk-label text-xs">Tempat Pembagian</label>
              <select name="{{ $kat['key'] }}_tempat_pembagian" class="sk-input text-sm">
                <option value="">— Pilih —</option>
                @foreach($daftarWilayah ?? [] as $id => $nama)
                  <option value="{{ $id }}">{{ $nama }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="sk-label text-xs">Dokumentasi Foto</label>
              <input type="file" name="{{ $kat['key'] }}_dokumentasi" accept="image/*"
                     class="text-xs text-slate-500 w-full">
            </div>
          </div>
          @endforeach
        </div>

        {{-- Auto-calculated totals --}}
        <div class="bg-slate-50 rounded-xl p-4 mb-5 border border-slate-200">
          <h4 class="text-sm font-semibold text-slate-700 mb-3">Kalkulasi Otomatis (Rp 15.000/porsi)</h4>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="sk-label">Jumlah Anggaran (Total × Rp 15.000)</label>
              <div class="sk-input bg-slate-100 cursor-not-allowed font-semibold" id="displayAnggaran">Rp 0</div>
              <input type="hidden" name="jumlah_anggaran" id="inputAnggaran">
            </div>
            <div>
              <label class="sk-label">Realisasi (Penerima × Rp 15.000)</label>
              <div class="sk-input bg-slate-100 cursor-not-allowed font-semibold text-green-700" id="displayRealisasi">Rp 0</div>
              <input type="hidden" name="realisasi" id="inputRealisasi">
            </div>
          </div>
          <div id="displaySelisih" class="mt-3 text-sm font-medium text-slate-500 hidden">
            Selisih: <span id="selisihNilai"></span>
          </div>
        </div>

        <div class="flex justify-end gap-2">
          <button type="button" onclick="showMbgTab('riwayat')" class="sk-btn sk-btn-secondary">Batal</button>
          <button type="submit" class="sk-btn sk-btn-primary">
            <i class="fas fa-save mr-1"></i> Simpan Data Harian
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- ════════ TAB: PENCAIRAN ════════ --}}
  <div id="mbgTabPencairan" class="mbg-tab-content hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

      {{-- Form Pencairan --}}
      <div class="sk-card">
        <div class="px-6 py-4 border-b border-slate-100">
          <h3 class="font-semibold text-slate-800">Catat Pencairan Dana</h3>
          <p class="text-xs text-slate-500 mt-0.5">Rekam kapan dan berapa dana yang benar-benar dicairkan</p>
        </div>
        <form action="{{ route('serapan.mbg.store') }}" method="POST" class="p-6 space-y-4">
          @csrf
          <input type="hidden" name="jenis_input" value="pencairan">
          <div>
            <label class="sk-label">Tanggal Pencairan <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_pencairan" value="{{ date('Y-m-d') }}" required class="sk-input">
          </div>
          <div>
            <label class="sk-label">Jumlah Dicairkan (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="jumlah_dicairkan" min="0" step="1000" required
                   class="sk-input" placeholder="0">
          </div>
          <div>
            <label class="sk-label">Periode (Bulan/Minggu)</label>
            <input type="text" name="periode_pencairan"
                   placeholder="Contoh: Mei 2025 Minggu 1" class="sk-input">
          </div>
          <div>
            <label class="sk-label">No. Rekening / Referensi</label>
            <input type="text" name="no_referensi"
                   placeholder="No. SP2D / No. Kuitansi" class="sk-input">
          </div>
          <div>
            <label class="sk-label">Keterangan</label>
            <textarea name="keterangan_pencairan" rows="2" class="sk-input resize-none"
                      placeholder="Catatan pencairan..."></textarea>
          </div>
          <button type="submit" class="sk-btn sk-btn-primary w-full justify-center">
            <i class="fas fa-money-bill-wave mr-1"></i> Catat Pencairan
          </button>
        </form>
      </div>

      {{-- Rekonsiliasi --}}
      <div class="sk-card">
        <div class="px-6 py-4 border-b border-slate-100">
          <h3 class="font-semibold text-slate-800">Rekonsiliasi Anggaran</h3>
          <p class="text-xs text-slate-500 mt-0.5">Perbandingan anggaran vs serapan vs pencairan</p>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            <div class="flex items-center justify-between py-3 border-b border-slate-100">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                <span class="text-sm text-slate-600">Total Anggaran</span>
              </div>
              <span class="font-semibold text-slate-800">Rp {{ number_format($totalAnggaran??0,0,',','.') }}</span>
            </div>
            <div class="flex items-center justify-between py-3 border-b border-slate-100">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                <span class="text-sm text-slate-600">Realisasi Serapan</span>
              </div>
              <span class="font-semibold text-green-700">Rp {{ number_format($totalRealisasi??0,0,',','.') }}</span>
            </div>
            <div class="flex items-center justify-between py-3 border-b border-slate-100">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                <span class="text-sm text-slate-600">Total Dicairkan</span>
              </div>
              @php $totalCair = \DB::table('serapan_mbg')->whereNotNull('jumlah_dicairkan')->sum('jumlah_dicairkan'); @endphp
              <span class="font-semibold text-purple-700">Rp {{ number_format($totalCair,0,',','.') }}</span>
            </div>
            <div class="flex items-center justify-between py-3 bg-amber-50 rounded-xl px-3">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                <span class="text-sm font-semibold text-amber-700">Selisih Cair vs Serap</span>
              </div>
              @php $selisihCair = ($totalCair??0) - ($totalRealisasi??0); @endphp
              <span class="font-bold {{ $selisihCair >= 0 ? 'text-amber-700' : 'text-red-600' }}">
                {{ $selisihCair >= 0 ? '+' : '' }}Rp {{ number_format(abs($selisihCair),0,',','.') }}
              </span>
            </div>
          </div>

          {{-- Doughnut Rekonsiliasi --}}
          <div class="mt-5" style="height:180px;position:relative">
            <canvas id="chartRekon"></canvas>
          </div>
        </div>
      </div>
    </div>

    {{-- Riwayat Pencairan --}}
    <div class="sk-card mt-5">
      <div class="px-5 py-4 border-b border-slate-100">
        <h3 class="font-semibold text-slate-800">Riwayat Pencairan Dana</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="sk-table w-full">
          <thead>
            <tr>
              <th>Tanggal Pencairan</th>
              <th>Periode</th>
              <th>No. Referensi</th>
              <th class="text-right">Jumlah Dicairkan</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @php
              $pencairanList = \DB::table('serapan_mbg')
                ->whereNotNull('tanggal_pencairan')
                ->orderByDesc('tanggal_pencairan')
                ->get();
            @endphp
            @forelse($pencairanList as $pc)
            <tr>
              <td class="font-medium">{{ \Carbon\Carbon::parse($pc->tanggal_pencairan)->isoFormat('D MMM Y') }}</td>
              <td>{{ $pc->periode_pencairan ?? '-' }}</td>
              <td class="font-mono text-xs">{{ $pc->no_referensi ?? '-' }}</td>
              <td class="text-right font-semibold text-green-700">Rp {{ number_format($pc->jumlah_dicairkan,0,',','.') }}</td>
              <td class="text-sm text-slate-500">{{ $pc->keterangan_pencairan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-8 text-slate-400">Belum ada data pencairan</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<style>
.mbg-tab-btn { color: #64748b; }
.mbg-tab-btn.tab-active { background: #fff; color: #0f172a; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
</style>

@push('scripts')
<script>
/* Tab MBG */
function showMbgTab(tab) {
  document.querySelectorAll('.mbg-tab-content').forEach(el => el.classList.add('hidden'));
  document.querySelectorAll('.mbg-tab-btn').forEach(btn => btn.classList.remove('tab-active'));
  const cap = tab.charAt(0).toUpperCase() + tab.slice(1);
  document.getElementById('mbgTab' + cap)?.classList.remove('hidden');
  document.getElementById('mbgBtn' + cap)?.classList.add('tab-active');
}

/* Auto-hitung anggaran & realisasi */
document.addEventListener('DOMContentLoaded', function() {
  const HARGA = 15000;

  function recalc() {
    let totalPorsi = 0, totalPenerima = 0;
    document.querySelectorAll('.mbg-total').forEach(inp => totalPorsi += parseInt(inp.value || 0));
    document.querySelectorAll('.mbg-penerima').forEach(inp => totalPenerima += parseInt(inp.value || 0));
    const angg = totalPorsi * HARGA;
    const real = totalPenerima * HARGA;
    const sel  = angg - real;
    document.getElementById('inputAnggaran').value = angg;
    document.getElementById('inputRealisasi').value = real;
    document.getElementById('displayAnggaran').textContent = 'Rp ' + angg.toLocaleString('id-ID');
    document.getElementById('displayRealisasi').textContent = 'Rp ' + real.toLocaleString('id-ID');
    const selEl = document.getElementById('displaySelisih');
    const selNilai = document.getElementById('selisihNilai');
    if (angg > 0) {
      selEl.classList.remove('hidden');
      selNilai.textContent = (sel >= 0 ? '+' : '') + 'Rp ' + Math.abs(sel).toLocaleString('id-ID') + (sel > 0 ? ' (sisa)' : ' (lebih)');
      selNilai.className = sel >= 0 ? 'text-amber-600' : 'text-red-600';
    } else {
      selEl.classList.add('hidden');
    }
  }

  /* Validasi penerima <= total */
  document.querySelectorAll('.mbg-total').forEach(inp => {
    inp.addEventListener('input', function() {
      const kat = this.dataset.kat;
      const penEl = document.querySelector(`.mbg-penerima[data-kat="${kat}"]`);
      if (penEl && parseInt(penEl.value||0) > parseInt(this.value||0)) {
        penEl.value = this.value;
      }
      recalc();
    });
  });
  document.querySelectorAll('.mbg-penerima').forEach(inp => {
    inp.addEventListener('input', function() {
      const kat = this.dataset.kat;
      const totEl = document.querySelector(`.mbg-total[data-kat="${kat}"]`);
      if (totEl && parseInt(this.value||0) > parseInt(totEl.value||0)) {
        this.value = totEl.value;
      }
      recalc();
    });
  });

  /* Chart MBG Kategori */
  const ctxKat = document.getElementById('chartMbgKategori');
  if (ctxKat) {
    const labels = ['SD','SMP','SMA','Bayi','Balita','Ibu Hamil','Lansia'];
    @php
      $mbgKatTotal    = [];
      $mbgKatPenerima = [];
      foreach(['sd','smp','sma','bayi','balita','ibu_hamil','lansia'] as $kat) {
        $mbgKatTotal[]    = collect($serapanMbgList??[])->sum($kat);
        $mbgKatPenerima[] = collect($serapanMbgList??[])->sum($kat.'_penerima');
      }
    @endphp
    new Chart(ctxKat, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          { label: 'Total Porsi',  data: @json($mbgKatTotal),    backgroundColor: 'rgba(59,130,246,0.3)', borderColor: '#3b82f6', borderWidth: 2, borderRadius: 4 },
          { label: 'Penerima',     data: @json($mbgKatPenerima), backgroundColor: '#10b981', borderColor: '#10b981', borderWidth: 0, borderRadius: 4 }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
        }
      }
    });
  }

  /* Chart Trend Anggaran vs Realisasi */
  const ctxTrend = document.getElementById('chartMbgTrend');
  if (ctxTrend) {
    @php
      $mbgTrendLabels   = collect($serapanMbgList??[])->pluck('tanggal')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->toArray();
      $mbgTrendAngg     = collect($serapanMbgList??[])->pluck('jumlah_anggaran')->toArray();
      $mbgTrendReal     = collect($serapanMbgList??[])->pluck('realisasi')->toArray();
    @endphp
    new Chart(ctxTrend, {
      type: 'line',
      data: {
        labels: @json($mbgTrendLabels),
        datasets: [
          { label: 'Anggaran', data: @json($mbgTrendAngg), borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.05)', borderWidth: 2, fill: true, tension: 0.3, pointRadius: 3 },
          { label: 'Realisasi', data: @json($mbgTrendReal), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', borderWidth: 2, fill: true, tension: 0.3, pointRadius: 3 }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: {
            callback: v => 'Rp ' + (v/1000).toFixed(0) + 'K'
          }}
        }
      }
    });
  }

  /* Chart Rekonsiliasi (Doughnut) */
  const ctxRekon = document.getElementById('chartRekon');
  if (ctxRekon) {
    const angg = {{ $totalAnggaran ?? 0 }};
    const real = {{ $totalRealisasi ?? 0 }};
    const cair = {{ $totalCair ?? 0 }};
    const sisa = Math.max(angg - real, 0);
    new Chart(ctxRekon, {
      type: 'doughnut',
      data: {
        labels: ['Realisasi Serap','Dicairkan','Sisa Anggaran'],
        datasets: [{ data: [real, cair, sisa], backgroundColor: ['#10b981','#a855f7','#e2e8f0'], borderWidth: 0, hoverOffset: 4 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
      }
    });
  }

  showMbgTab('rekap');
});
</script>
@endpush
