{{-- Statistik Desa --}}
<div id="statistik" class="menu-content hidden">

  {{-- Header --}}
  <div class="flex items-center justify-between mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Statistik Desa</h2>
      <p class="text-sm text-slate-500 mt-0.5">Data kependudukan, bantuan sosial & layanan desa</p>
    </div>
    <span class="text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-full">
      <i class="fas fa-sync-alt mr-1"></i> Update: {{ now()->isoFormat('D MMM Y') }}
    </span>
  </div>

  {{-- ── STAT CARDS ROW ── --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="stat-card" style="border-color:#f97316">
      <div class="stat-label mb-2"><i class="fas fa-users mr-1 text-orange-400"></i> Total Penduduk</div>
      <div class="stat-value text-orange-600 counter" data-target="{{ $pendudukPerDusun->sum('total') }}">0</div>
      <div class="text-xs text-slate-400 mt-1">seluruh dusun</div>
    </div>
    <div class="stat-card" style="border-color:#3b82f6">
      <div class="stat-label mb-2"><i class="fas fa-home mr-1 text-blue-400"></i> Total KK</div>
      <div class="stat-value text-blue-600 counter" data-target="{{ $totalKK }}">0</div>
      <div class="text-xs text-slate-400 mt-1">kartu keluarga</div>
    </div>
    <div class="stat-card" style="border-color:#10b981">
      <div class="stat-label mb-2"><i class="fas fa-map mr-1 text-emerald-400"></i> Jumlah Dusun</div>
      <div class="stat-value text-emerald-600 counter" data-target="{{ $totalDusun }}">0</div>
      <div class="text-xs text-slate-400 mt-1">wilayah aktif</div>
    </div>
    <div class="stat-card" style="border-color:#a855f7">
      <div class="stat-label mb-2"><i class="fas fa-hand-holding-heart mr-1 text-purple-400"></i> Penerima BANSOS</div>
      <div class="stat-value text-purple-600 counter" data-target="{{ $totalPenerima }}">0</div>
      <div class="text-xs text-slate-400 mt-1">penerima aktif</div>
    </div>
  </div>

  {{-- ── CHARTS ROW 1 ── --}}
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

    {{-- Penduduk per Dusun (Bar) --}}
    <div class="sk-card p-5 lg:col-span-2">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold text-slate-800">Penduduk per Dusun</h3>
          <p class="text-xs text-slate-500">Distribusi jumlah jiwa</p>
        </div>
        <span class="badge badge-orange"><i class="fas fa-chart-bar mr-1"></i> Bar</span>
      </div>
      <div style="height:240px; position:relative">
        <canvas id="chartPendudukDusun"></canvas>
      </div>
    </div>

    {{-- Komposisi Jenis Kelamin (Donut) --}}
    <div class="sk-card p-5">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold text-slate-800">Jenis Kelamin</h3>
          <p class="text-xs text-slate-500">Komposisi penduduk</p>
        </div>
        <span class="badge badge-blue"><i class="fas fa-chart-pie mr-1"></i> Donut</span>
      </div>
      <div style="height:200px; position:relative">
        <canvas id="chartJenisKelamin"></canvas>
      </div>
      <div class="flex justify-center gap-4 mt-3">
        <div class="flex items-center gap-1.5 text-xs text-slate-600">
          <span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Laki-laki
        </div>
        <div class="flex items-center gap-1.5 text-xs text-slate-600">
          <span class="w-3 h-3 rounded-full bg-pink-400 inline-block"></span> Perempuan
        </div>
      </div>
    </div>
  </div>

  {{-- ── CHARTS ROW 2 ── --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">

    {{-- BANSOS per Program (Bar Horizontal) --}}
    <div class="sk-card p-5">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold text-slate-800">Penerima BANSOS</h3>
          <p class="text-xs text-slate-500">Per program bantuan</p>
        </div>
        <span class="badge badge-purple"><i class="fas fa-chart-bar mr-1"></i> Horizontal</span>
      </div>
      <div style="height:200px; position:relative">
        <canvas id="chartBansos"></canvas>
      </div>
    </div>

    {{-- Posyandu - Kegiatan per Bulan (Line) --}}
    <div class="sk-card p-5">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold text-slate-800">Kegiatan Posyandu</h3>
          <p class="text-xs text-slate-500">Per bulan tahun {{ now()->year }}</p>
        </div>
        <span class="badge badge-green"><i class="fas fa-chart-line mr-1"></i> Line</span>
      </div>
      <div style="height:200px; position:relative">
        <canvas id="chartPosyandu"></canvas>
      </div>
    </div>
  </div>

  {{-- ── DETAIL TABEL DUSUN ── --}}
  <div class="sk-card p-5">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800">Ringkasan per Dusun</h3>
      <span class="text-xs text-slate-400">{{ $pendudukPerDusun->count() }} dusun</span>
    </div>
    <div class="overflow-x-auto">
      <table class="sk-table w-full">
        <thead>
          <tr>
            <th>Dusun</th>
            <th>Jiwa</th>
            <th>Porsi (%)</th>
            <th>Visualisasi</th>
          </tr>
        </thead>
        <tbody>
          @php $maxPenduduk = $pendudukPerDusun->max('total') ?: 1; @endphp
          @foreach($pendudukPerDusun as $d)
          @php $persen = round(($d->total / $pendudukPerDusun->sum('total')) * 100, 1); @endphp
          <tr>
            <td class="font-medium">{{ $d->dusun }}</td>
            <td>{{ number_format($d->total) }} jiwa</td>
            <td>{{ $persen }}%</td>
            <td>
              <div class="flex items-center gap-2">
                <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                  <div class="h-full bg-orange-400 rounded-full"
                       style="width: {{ ($d->total / $maxPenduduk) * 100 }}%"></div>
                </div>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- ── BANSOS DETAIL ── --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
    <div class="sk-card p-4 text-center border-t-4 border-orange-400">
      <div class="text-2xl font-bold text-orange-600 counter" data-target="{{ $pkhCount }}">0</div>
      <div class="text-xs text-slate-500 mt-1 font-medium">PKH</div>
      <div class="text-xs text-slate-400">Program Keluarga Harapan</div>
    </div>
    <div class="sk-card p-4 text-center border-t-4 border-blue-400">
      <div class="text-2xl font-bold text-blue-600 counter" data-target="{{ $bpntCount }}">0</div>
      <div class="text-xs text-slate-500 mt-1 font-medium">BPNT</div>
      <div class="text-xs text-slate-400">Bantuan Pangan Non-Tunai</div>
    </div>
    <div class="sk-card p-4 text-center border-t-4 border-green-400">
      <div class="text-2xl font-bold text-green-600 counter" data-target="{{ $bpjsCount }}">0</div>
      <div class="text-xs text-slate-500 mt-1 font-medium">BPJS</div>
      <div class="text-xs text-slate-400">Jaminan Kesehatan</div>
    </div>
    <div class="sk-card p-4 text-center border-t-4 border-purple-400">
      <div class="text-2xl font-bold text-purple-600 counter" data-target="{{ $kipCount }}">0</div>
      <div class="text-xs text-slate-500 mt-1 font-medium">KIP</div>
      <div class="text-xs text-slate-400">Kartu Indonesia Pintar</div>
    </div>
  </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const chartDefaults = {
    font: { family: 'Plus Jakarta Sans, sans-serif', size: 12 }
  };
  Chart.defaults.font = chartDefaults.font;

  // ── Chart Jenis Kelamin (Donut) ──
  const ctxJK = document.getElementById('chartJenisKelamin');
  if (ctxJK) {
    // Data dari controller (perlu ditambah di controller nanti, fallback statis)
    const laki = @json($totalLaki ?? 0);
    const perempuan = @json($totalPerempuan ?? 0);
    new Chart(ctxJK, {
      type: 'doughnut',
      data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
          data: [laki, perempuan],
          backgroundColor: ['#3b82f6','#f472b6'],
          borderWidth: 0,
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => ctx.label + ': ' + ctx.raw.toLocaleString('id-ID') + ' jiwa'
            }
          }
        }
      }
    });
  }

  // ── Chart BANSOS Horizontal ──
  const ctxBansos = document.getElementById('chartBansos');
  if (ctxBansos) {
    new Chart(ctxBansos, {
      type: 'bar',
      data: {
        labels: ['PKH','BPNT','BPJS','KIP'],
        datasets: [{
          label: 'Penerima',
          data: [@json($pkhCount??0), @json($bpntCount??0), @json($bpjsCount??0), @json($kipCount??0)],
          backgroundColor: ['#f97316','#3b82f6','#10b981','#a855f7'],
          borderRadius: 5,
          borderSkipped: false
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => ctx.raw.toLocaleString('id-ID') + ' orang' } }
        },
        scales: {
          x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
          y: { grid: { display: false } }
        }
      }
    });
  }

  // ── Chart Posyandu per Bulan (Line) ──
  const ctxPosyandu = document.getElementById('chartPosyandu');
  if (ctxPosyandu) {
    const bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const dataPosyandu = @json($posyanduPerBulan ?? array_fill(0, 12, 0));
    new Chart(ctxPosyandu, {
      type: 'line',
      data: {
        labels: bulan,
        datasets: [{
          label: 'Kegiatan',
          data: dataPosyandu,
          borderColor: '#10b981',
          backgroundColor: 'rgba(16,185,129,0.1)',
          borderWidth: 2.5,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#10b981',
          pointRadius: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => ctx.raw + ' kegiatan' } }
        },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
        }
      }
    });
  }
});
</script>
@endpush
