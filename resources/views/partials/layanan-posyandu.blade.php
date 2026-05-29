{{-- Layanan Posyandu - Sesuai Standar Kemenkes --}}
<div id="posyandu" class="menu-content hidden">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Layanan Posyandu</h2>
      <p class="text-sm text-slate-500 mt-0.5">Pencatatan tumbuh kembang balita & kesehatan ibu sesuai standar Kemenkes</p>
    </div>
    <button onclick="showPosyanduTab('kegiatan')" class="sk-btn sk-btn-primary">
      <i class="fas fa-plus"></i> Tambah Kegiatan
    </button>
  </div>

  {{-- Stat Mini --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="stat-card" style="border-color:#10b981">
      <div class="stat-label mb-1"><i class="fas fa-calendar-check mr-1 text-emerald-400"></i> Total Kegiatan</div>
      <div class="stat-value text-emerald-600 counter" data-target="{{ $totalKegiatanPosyandu ?? 0 }}">0</div>
      <div class="text-xs text-slate-400 mt-1">semua posyandu</div>
    </div>
    <div class="stat-card" style="border-color:#3b82f6">
      <div class="stat-label mb-1"><i class="fas fa-calendar mr-1 text-blue-400"></i> Bulan Ini</div>
      <div class="stat-value text-blue-600 counter" data-target="{{ $kegiatanBulanIni ?? 0 }}">0</div>
      <div class="text-xs text-slate-400 mt-1">{{ now()->isoFormat('MMMM Y') }}</div>
    </div>
    <div class="stat-card" style="border-color:#f97316">
      <div class="stat-label mb-1"><i class="fas fa-star mr-1 text-orange-400"></i> Paling Aktif</div>
      <div class="text-base font-bold text-orange-600 mt-1">{{ $namaPosyanduAktif ?? '-' }}</div>
      <div class="text-xs text-slate-400 mt-1">{{ $jumlahPosyanduAktif ?? 0 }} kegiatan</div>
    </div>
    <div class="stat-card" style="border-color:#a855f7">
      <div class="stat-label mb-1"><i class="fas fa-chart-line mr-1 text-purple-400"></i> Tahun Ini</div>
      <div class="stat-value text-purple-600 counter" data-target="{{ $kegiatanTahunIni ?? 0 }}">0</div>
      <div class="text-xs text-slate-400 mt-1">{{ now()->year }}</div>
    </div>
  </div>

  {{-- Tab Pills --}}
  <div class="flex gap-2 mb-5 bg-slate-100 p-1 rounded-xl w-fit flex-wrap">
    <button id="posyanduBtnList" onclick="showPosyanduTab('list')" class="posyandu-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-list mr-1.5"></i> Daftar Kegiatan
    </button>
    <button id="posyanduBtnKegiatan" onclick="showPosyanduTab('kegiatan')" class="posyandu-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-plus-circle mr-1.5"></i> Tambah Kegiatan
    </button>
  </div>

  {{-- ════════ TAB: DAFTAR KEGIATAN ════════ --}}
  <div id="posyanduTabList" class="posyandu-tab-content hidden">
    <div class="space-y-5">
      @forelse($kegiatanList as $keg)
      <div class="sk-card overflow-hidden">
        {{-- Header Kegiatan --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-teal-50">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-heartbeat text-white text-sm"></i>
            </div>
            <div>
              <div class="font-bold text-slate-800">{{ $keg->nama_posyandu }}</div>
              <div class="text-sm text-slate-500">
                {{ $keg->nama_kegiatan }} &middot;
                {{ \Carbon\Carbon::parse($keg->tanggal)->isoFormat('dddd, D MMMM Y') }}
                @if($keg->lokasi) &middot; {{ $keg->lokasi }} @endif
              </div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            @php
              $jmlPeserta = \DB::table('peserta_posyandu')->where('posyandu_id', $keg->id)->count();
              $jmlHadir   = \DB::table('peserta_posyandu')->where('posyandu_id', $keg->id)->where('hadir', 1)->count();
              $jmlAnak    = \DB::table('anak_posyandu')
                ->join('peserta_posyandu','anak_posyandu.peserta_id','=','peserta_posyandu.id')
                ->where('peserta_posyandu.posyandu_id', $keg->id)
                ->count();
            @endphp
            <div class="text-center px-3">
              <div class="text-sm font-bold text-emerald-700">{{ $jmlHadir }}/{{ $jmlPeserta }}</div>
              <div class="text-xs text-slate-500">Hadir</div>
            </div>
            <div class="text-center px-3 border-l border-slate-200">
              <div class="text-sm font-bold text-blue-700">{{ $jmlAnak }}</div>
              <div class="text-xs text-slate-500">Balita</div>
            </div>
            <form action="{{ route('posyandu.destroy', $keg->id) }}" method="POST" class="ml-2"
                  onsubmit="return confirm('Hapus seluruh data kegiatan ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="sk-btn sk-btn-danger text-xs px-2 py-1">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </div>
        </div>

        {{-- Form Tambah Ibu --}}
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100">
          <form method="POST" action="{{ route('peserta.posyandu.store') }}" class="flex flex-wrap items-end gap-3">
            @csrf
            <input type="hidden" name="posyandu_id" value="{{ $keg->id }}">
            <div class="flex-1 min-w-48">
              <label class="sk-label">Tambah Ibu Peserta</label>
              <select name="id_ibu" required class="sk-input">
                <option value="">— Pilih Ibu —</option>
                @foreach($pendudukIbu as $ibu)
                  <option value="{{ $ibu->id_penduduk }}">{{ $ibu->nama_lengkap }} ({{ $ibu->nik }})</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="sk-label">Kehadiran</label>
              <select name="hadir" class="sk-input w-32">
                <option value="1">Hadir</option>
                <option value="0">Tidak Hadir</option>
              </select>
            </div>
            <button type="submit" class="sk-btn sk-btn-success">
              <i class="fas fa-user-plus mr-1"></i> Tambah Ibu
            </button>
          </form>
        </div>

        {{-- Daftar Peserta --}}
        @php
          $pesertaList = \DB::table('peserta_posyandu')->where('posyandu_id', $keg->id)->get();
        @endphp

        @if($pesertaList->isEmpty())
          <div class="px-5 py-8 text-center text-slate-400 italic text-sm">
            <i class="fas fa-user-slash text-2xl mb-2 block text-slate-300"></i>
            Belum ada peserta terdaftar
          </div>
        @else
          <div class="divide-y divide-slate-100">
            @foreach($pesertaList as $peserta)
            @php
              $anakList = \DB::table('anak_posyandu')->where('peserta_id', $peserta->id)->get();
              $ibuData  = \DB::table('penduduk')->where('id_penduduk', $peserta->id_ibu)->first();
              $no_kk    = $ibuData?->no_kk;
              $daftarAnak = ($no_kk && isset($anakPerKK[$no_kk])) ? $anakPerKK[$no_kk] : collect();
            @endphp
            <div class="px-5 py-4">
              <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center">
                    <i class="fas fa-female text-pink-500 text-sm"></i>
                  </div>
                  <div>
                    <div class="font-semibold text-slate-800">{{ $peserta->nama_ibu }}</div>
                    <span class="badge {{ $peserta->hadir ? 'badge-green' : 'badge-red' }}">
                      {{ $peserta->hadir ? 'Hadir' : 'Tidak Hadir' }}
                    </span>
                  </div>
                </div>
                <div class="flex items-center gap-2">
                  <button type="button" onclick="toggleAnakForm({{ $peserta->id }})"
                          class="sk-btn sk-btn-secondary text-xs px-3 py-1.5">
                    <i class="fas fa-baby mr-1"></i> + Tambah Balita
                  </button>
                  <form action="{{ route('peserta.posyandu.destroy', $peserta->id) }}" method="POST"
                        onsubmit="return confirm('Hapus ibu ini beserta data balitanya?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="sk-btn sk-btn-danger text-xs px-2 py-1">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                </div>
              </div>

              {{-- Form Tambah Anak --}}
              <div id="anak-form-{{ $peserta->id }}" class="hidden mb-3 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                <form method="POST" action="{{ route('anak.posyandu.store') }}">
                  @csrf
                  <input type="hidden" name="peserta_id" value="{{ $peserta->id }}">
                  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    <div class="sm:col-span-2 md:col-span-3">
                      <label class="sk-label text-xs">Pilih Balita (dari KK yang sama)</label>
                      <select name="id_anak" required class="sk-input text-sm pilih-balita-select">
                        <option value="">— Pilih Balita —</option>
                        @foreach($daftarAnak as $anak)
                          <option value="{{ $anak->id_penduduk }}"
                                  data-tgl="{{ $anak->tanggal_lahir }}">
                            {{ $anak->nama_lengkap }} ({{ $anak->nik }})
                          </option>
                        @endforeach
                      </select>
                    </div>
                    <div>
                      <label class="sk-label text-xs">Usia (bulan) <span class="text-red-500">*</span></label>
                      <input type="number" name="usia_bulan" min="0" max="999" required class="sk-input text-sm usia-bulan-input" placeholder="otomatis / isi manual">
                    </div>
                    <div>
                      <label class="sk-label text-xs">Berat Badan (kg)</label>
                      <input type="number" step="0.1" name="berat_badan" class="sk-input text-sm" placeholder="kg">
                    </div>
                    <div>
                      <label class="sk-label text-xs">Tinggi Badan (cm)</label>
                      <input type="number" step="0.1" name="tinggi_badan" class="sk-input text-sm" placeholder="cm">
                    </div>
                    {{-- Imunisasi & Vitamin (Kemenkes) --}}
                    <div>
                      <label class="sk-label text-xs">Imunisasi</label>
                      <select name="imunisasi" class="sk-input text-sm">
                        <option value="">—</option>
                        <option value="BCG">BCG</option>
                        <option value="DPT-HB-Hib 1">DPT-HB-Hib 1</option>
                        <option value="DPT-HB-Hib 2">DPT-HB-Hib 2</option>
                        <option value="DPT-HB-Hib 3">DPT-HB-Hib 3</option>
                        <option value="Polio 1">Polio 1</option>
                        <option value="Polio 2">Polio 2</option>
                        <option value="Campak/MR">Campak/MR</option>
                        <option value="IPV">IPV</option>
                      </select>
                    </div>
                    <div>
                      <label class="sk-label text-xs">Vitamin A</label>
                      <select name="vitamin_a" class="sk-input text-sm">
                        <option value="">—</option>
                        <option value="Biru (6-11 bln)">Biru (6–11 bln)</option>
                        <option value="Merah (12-59 bln)">Merah (12–59 bln)</option>
                        <option value="Tidak diberikan">Tidak diberikan</option>
                      </select>
                    </div>
                    <div>
                      <label class="sk-label text-xs">SDIDTK</label>
                      <select name="sdidtk" class="sk-input text-sm">
                        <option value="">—</option>
                        <option value="Normal">Normal</option>
                        <option value="Meragukan">Meragukan</option>
                        <option value="Penyimpangan">Penyimpangan</option>
                      </select>
                    </div>
                  </div>
                  <div class="flex justify-end gap-2 mt-3">
                    <button type="button" onclick="toggleAnakForm({{ $peserta->id }})"
                            class="sk-btn sk-btn-secondary text-xs">Batal</button>
                    <button type="submit" class="sk-btn sk-btn-primary text-xs">
                      <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                  </div>
                </form>
              </div>

              {{-- Tabel Balita --}}
              @if($anakList->isNotEmpty())
              <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="sk-table w-full text-xs">
                  <thead>
                    <tr>
                      <th>Nama Balita</th>
                      <th class="text-center">JK</th>
                      <th class="text-center">Usia</th>
                      <th class="text-center">BB (kg)</th>
                      <th class="text-center">TB (cm)</th>
                      <th class="text-center">Status Gizi</th>
                      <th class="text-center">Imunisasi</th>
                      <th class="text-center">Vit A</th>
                      <th class="text-center">SDIDTK</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($anakList as $idx => $anak)
                    @php
                      $giziConfig = [
                        'NORMAL'   => ['label'=>'Normal',         'badge'=>'badge-green'],
                        'RESIKO'   => ['label'=>'Risiko Stunting', 'badge'=>'badge-yellow'],
                        'STUNTING' => ['label'=>'Stunting',        'badge'=>'badge-orange'],
                        'BERAT'    => ['label'=>'Stunting Berat',  'badge'=>'badge-red'],
                      ];
                      $gizi = $giziConfig[$anak->status_gizi ?? ''] ?? ['label'=>'-','badge'=>'badge-gray'];
                    @endphp
                    <tr>
                      <td class="font-medium">{{ $anak->nama_anak }}</td>
                      <td class="text-center">
                        @if($anak->jenis_kelamin === 'L')
                          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 font-bold text-xs">♂</span>
                        @elseif($anak->jenis_kelamin === 'P')
                          <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-pink-100 text-pink-600 font-bold text-xs">♀</span>
                        @else
                          <span class="text-slate-400">—</span>
                        @endif
                      </td>
                      <td class="text-center">{{ $anak->usia_bulan }} bln</td>
                      <td class="text-center font-semibold">{{ $anak->berat_badan ? number_format($anak->berat_badan,1) : '—' }}</td>
                      <td class="text-center font-semibold">{{ $anak->tinggi_badan ? number_format($anak->tinggi_badan,1) : '—' }}</td>
                      <td class="text-center"><span class="badge {{ $gizi['badge'] }}">{{ $gizi['label'] }}</span></td>
                      <td class="text-center">
                        @if($anak->imunisasi ?? null)
                          <span class="badge badge-blue">{{ $anak->imunisasi }}</span>
                        @else
                          <span class="text-slate-300">—</span>
                        @endif
                      </td>
                      <td class="text-center">
                        @if($anak->vitamin_a ?? null)
                          <span class="badge badge-purple text-xs">{{ $anak->vitamin_a }}</span>
                        @else
                          <span class="text-slate-300">—</span>
                        @endif
                      </td>
                      <td class="text-center">
                        @php
                          $sdBadge = match($anak->sdidtk ?? '') {
                            'Normal' => 'badge-green', 'Meragukan' => 'badge-yellow',
                            'Penyimpangan' => 'badge-red', default => 'badge-gray'
                          };
                        @endphp
                        @if($anak->sdidtk ?? null)
                          <span class="badge {{ $sdBadge }}">{{ $anak->sdidtk }}</span>
                        @else
                          <span class="text-slate-300">—</span>
                        @endif
                      </td>
                      <td class="text-center">
                        <form action="{{ route('anak.posyandu.destroy', $anak->id) }}" method="POST"
                              onsubmit="return confirm('Hapus data {{ $anak->nama_anak }}?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="sk-btn sk-btn-danger text-xs px-2 py-1">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              {{-- Mini Grafik Status Gizi --}}
              @php
                $giziCount = $anakList->countBy('status_gizi');
              @endphp
              @if($anakList->count() > 0)
              <div class="flex flex-wrap gap-2 mt-3">
                @foreach(['NORMAL'=>['Normal','badge-green'],'RESIKO'=>['Risiko','badge-yellow'],'STUNTING'=>['Stunting','badge-orange'],'BERAT'=>['Berat','badge-red']] as $k=>[$lbl,$badge])
                  @if($giziCount->get($k,0) > 0)
                  <span class="badge {{ $badge }}">{{ $lbl }}: {{ $giziCount->get($k,0) }}</span>
                  @endif
                @endforeach
              </div>
              @endif
              @else
                <div class="py-5 text-center text-slate-400 text-sm italic">
                  <i class="fas fa-baby text-xl mb-1 block text-slate-300"></i>
                  Belum ada data balita untuk ibu ini
                </div>
              @endif
            </div>
            @endforeach
          </div>
        @endif
      </div>
      @empty
      <div class="sk-card p-12 text-center text-slate-400">
        <i class="fas fa-heartbeat text-4xl mb-3 block text-slate-300"></i>
        <div class="font-medium mb-1">Belum ada kegiatan posyandu</div>
        <div class="text-sm">Tambahkan kegiatan pertama menggunakan tombol di atas</div>
      </div>
      @endforelse
    </div>
  </div>

  {{-- ════════ TAB: TAMBAH KEGIATAN ════════ --}}
  <div id="posyanduTabKegiatan" class="posyandu-tab-content hidden">
    <div class="sk-card max-w-2xl">
      <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-semibold text-slate-800">Tambah Kegiatan Posyandu</h3>
      </div>
      <form action="{{ route('posyandu.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="sk-label">Nama Posyandu <span class="text-red-500">*</span></label>
            <select name="nama_posyandu" required class="sk-input">
              <option value="">— Pilih —</option>
              @foreach(['GAGAK 1','GAGAK 2','GAGAK 3','GAGAK 4','GAGAK 5'] as $p)
                <option value="{{ $p }}">{{ $p }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="sk-label">Tanggal <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="sk-input">
          </div>
          <div>
            <label class="sk-label">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="nama_kegiatan" required
                   placeholder="Timbang, Imunisasi, PMT, dll" class="sk-input">
          </div>
          <div>
            <label class="sk-label">Target Kehadiran</label>
            <input type="number" name="target_kehadiran" min="0" value="0" class="sk-input">
          </div>
          <div class="sm:col-span-2">
            <label class="sk-label">Lokasi</label>
            <input type="text" name="lokasi" placeholder="Balai Desa, Rumah Kader, dll" class="sk-input">
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="showPosyanduTab('list')" class="sk-btn sk-btn-secondary">Batal</button>
          <button type="submit" class="sk-btn sk-btn-primary">
            <i class="fas fa-save mr-1"></i> Simpan Kegiatan
          </button>
        </div>
      </form>
    </div>
  </div>

</div>

<style>
.posyandu-tab-btn { color: #64748b; }
.posyandu-tab-btn.tab-active { background: #fff; color: #0f172a; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
</style>

<script>
function showPosyanduTab(tab) {
  document.querySelectorAll('.posyandu-tab-content').forEach(function(el) { el.classList.add('hidden'); });
  document.querySelectorAll('.posyandu-tab-btn').forEach(function(btn) { btn.classList.remove('tab-active'); });
  var cap = tab.charAt(0).toUpperCase() + tab.slice(1);
  var tabEl = document.getElementById('posyanduTab' + cap);
  var btnEl = document.getElementById('posyanduBtn' + cap);
  if (tabEl) tabEl.classList.remove('hidden');
  if (btnEl) btnEl.classList.add('tab-active');
}

function hitungUsiaBulan(tglLahir) {
  var lahir = new Date(tglLahir);
  var now = new Date();
  var bulan = (now.getFullYear() - lahir.getFullYear()) * 12 + (now.getMonth() - lahir.getMonth());
  if (now.getDate() < lahir.getDate()) bulan--;
  return Math.max(0, bulan);
}

document.addEventListener('DOMContentLoaded', function() {
  showPosyanduTab('list');

  document.querySelectorAll('.pilih-balita-select').forEach(function(sel) {
    sel.addEventListener('change', function() {
      var opt = this.options[this.selectedIndex];
      var tgl = opt.getAttribute('data-tgl');
      var usiaInput = this.closest('form').querySelector('.usia-bulan-input');
      if (tgl && usiaInput) {
        usiaInput.value = hitungUsiaBulan(tgl);
      } else if (usiaInput) {
        usiaInput.value = '';
      }
    });
  });
});
</script>
