{{-- Koperasi & BUMDes --}}
<div id="koperasi" class="menu-content hidden">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Koperasi & BUMDes</h2>
      <p class="text-sm text-slate-500 mt-0.5">Manajemen koperasi desa dan badan usaha milik desa</p>
    </div>
  </div>

  {{-- Tab Pills --}}
  <div class="flex gap-2 mb-5 bg-slate-100 p-1 rounded-xl w-fit flex-wrap">
    <button id="kopBtnRingkasan" onclick="showKopTab('ringkasan')" class="kop-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-tachometer-alt mr-1.5"></i> Ringkasan
    </button>
    <button id="kopBtnAnggota" onclick="showKopTab('anggota')" class="kop-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-users mr-1.5"></i> Anggota
    </button>
    <button id="kopBtnKeuangan" onclick="showKopTab('keuangan')" class="kop-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-wallet mr-1.5"></i> Keuangan
    </button>
    <button id="kopBtnBumdes" onclick="showKopTab('bumdes')" class="kop-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-store mr-1.5"></i> BUMDes
    </button>
    <button id="kopBtnProfil" onclick="showKopTab('profil')" class="kop-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-info-circle mr-1.5"></i> Profil
    </button>
  </div>

  {{-- ════════ TAB: RINGKASAN ════════ --}}
  <div id="kopTabRingkasan" class="kop-tab-content hidden">
    @php
      $totalAnggota = \DB::table('koperasi_anggota')->count();
      $totalSimpanan = \DB::table('koperasi_anggota')->sum('simpanan_pokok') + \DB::table('koperasi_anggota')->sum('simpanan_wajib');
      $totalPinjaman = \DB::table('koperasi_pinjaman')->whereIn('status',['aktif','berjalan'])->sum('jumlah_pinjaman');
      $unitUsaha = \DB::table('bumdes_unit')->count();
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
      <div class="stat-card" style="border-color:#3b82f6">
        <div class="stat-label mb-1"><i class="fas fa-users mr-1 text-blue-400"></i> Anggota</div>
        <div class="stat-value text-blue-600">{{ number_format($totalAnggota) }}</div>
        <div class="text-xs text-slate-400 mt-1">terdaftar</div>
      </div>
      <div class="stat-card" style="border-color:#10b981">
        <div class="stat-label mb-1"><i class="fas fa-piggy-bank mr-1 text-emerald-400"></i> Total Simpanan</div>
        <div class="stat-value text-emerald-600" style="font-size:1.2rem">Rp {{ number_format($totalSimpanan,0,',','.') }}</div>
        <div class="text-xs text-slate-400 mt-1">pokok + wajib</div>
      </div>
      <div class="stat-card" style="border-color:#f97316">
        <div class="stat-label mb-1"><i class="fas fa-hand-holding-usd mr-1 text-orange-400"></i> Pinjaman Aktif</div>
        <div class="stat-value text-orange-600" style="font-size:1.2rem">Rp {{ number_format($totalPinjaman,0,',','.') }}</div>
        <div class="text-xs text-slate-400 mt-1">berjalan</div>
      </div>
      <div class="stat-card" style="border-color:#a855f7">
        <div class="stat-label mb-1"><i class="fas fa-store mr-1 text-purple-400"></i> Unit BUMDes</div>
        <div class="stat-value text-purple-600">{{ $unitUsaha }}</div>
        <div class="text-xs text-slate-400 mt-1">unit usaha</div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      {{-- Profil Singkat Koperasi --}}
      <div class="sk-card p-5">
        <h3 class="font-semibold text-slate-800 mb-4 flex items-center gap-2">
          <i class="fas fa-landmark text-blue-500"></i> Koperasi Desa
        </h3>
        @php $profil = \DB::table('koperasi_profil')->first(); @endphp
        @if($profil)
        <dl class="space-y-2 text-sm">
          <div class="flex justify-between">
            <dt class="text-slate-500">Nama</dt>
            <dd class="font-medium text-slate-800">{{ $profil->nama_koperasi }}</dd>
          </div>
          <div class="flex justify-between">
            <dt class="text-slate-500">Jenis</dt>
            <dd class="font-medium text-slate-800">{{ $profil->jenis_koperasi ?? '-' }}</dd>
          </div>
          <div class="flex justify-between">
            <dt class="text-slate-500">Berdiri</dt>
            <dd class="font-medium text-slate-800">{{ $profil->tahun_berdiri ?? '-' }}</dd>
          </div>
          <div class="flex justify-between">
            <dt class="text-slate-500">Ketua</dt>
            <dd class="font-medium text-slate-800">{{ $profil->nama_ketua ?? '-' }}</dd>
          </div>
          <div class="flex justify-between">
            <dt class="text-slate-500">No. Badan Hukum</dt>
            <dd class="font-medium text-slate-800">{{ $profil->no_badan_hukum ?? '-' }}</dd>
          </div>
        </dl>
        @else
        <div class="text-center py-6 text-slate-400 text-sm">
          <i class="fas fa-info-circle text-xl mb-2 block text-slate-300"></i>
          Profil koperasi belum diisi
          <br><button onclick="showKopTab('profil')" class="sk-btn sk-btn-primary text-xs mt-3">Isi Profil</button>
        </div>
        @endif
      </div>

      {{-- Unit BUMDes --}}
      <div class="sk-card p-5">
        <h3 class="font-semibold text-slate-800 mb-4 flex items-center gap-2">
          <i class="fas fa-store text-purple-500"></i> Unit Usaha BUMDes
        </h3>
        @php $units = \DB::table('bumdes_unit')->orderByDesc('omset_tahunan')->get(); @endphp
        @if($units->count() > 0)
        <div class="space-y-3">
          @foreach($units as $unit)
          <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                <i class="fas fa-store text-purple-500 text-xs"></i>
              </div>
              <div>
                <div class="font-medium text-sm text-slate-800">{{ $unit->nama_unit }}</div>
                <div class="text-xs text-slate-500">{{ $unit->jenis_usaha }}</div>
              </div>
            </div>
            <div class="text-right">
              <div class="text-sm font-semibold text-purple-700">Rp {{ number_format($unit->omset_tahunan??0,0,',','.') }}</div>
              <div class="text-xs text-slate-400">omset/tahun</div>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <div class="text-center py-6 text-slate-400 text-sm">
          <i class="fas fa-store text-xl mb-2 block text-slate-300"></i>
          Belum ada unit usaha
          <br><button onclick="showKopTab('bumdes')" class="sk-btn sk-btn-primary text-xs mt-3">Tambah Unit</button>
        </div>
        @endif
      </div>
    </div>
  </div>

  {{-- ════════ TAB: ANGGOTA ════════ --}}
  <div id="kopTabAnggota" class="kop-tab-content hidden">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-700">Daftar Anggota Koperasi</h3>
      <button onclick="document.getElementById('modalAnggota').classList.remove('hidden')"
              class="sk-btn sk-btn-primary text-sm">
        <i class="fas fa-user-plus mr-1"></i> Tambah Anggota
      </button>
    </div>

    <div class="sk-card">
      <div class="p-4 border-b border-slate-100">
        <input type="text" id="searchAnggota" oninput="filterAnggota()"
               placeholder="Cari nama atau NIK anggota..." class="sk-input">
      </div>
      <div class="overflow-x-auto">
        <table class="sk-table w-full" id="tableAnggota">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Anggota</th>
              <th>NIK</th>
              <th class="text-right">Simpanan Pokok</th>
              <th class="text-right">Simpanan Wajib</th>
              <th class="text-right">Total Simpanan</th>
              <th>Tgl Bergabung</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @php $anggotaList = \DB::table('koperasi_anggota')
              ->leftJoin('penduduk','koperasi_anggota.id_penduduk','=','penduduk.id_penduduk')
              ->select('koperasi_anggota.*','penduduk.nama_lengkap','penduduk.nik')
              ->orderBy('koperasi_anggota.id')
              ->get();
            @endphp
            @forelse($anggotaList as $idx => $a)
            <tr data-nama="{{ strtolower($a->nama_lengkap ?? '') }}" data-nik="{{ $a->nik ?? '' }}">
              <td class="text-center text-slate-400 text-xs">{{ $idx+1 }}</td>
              <td>
                <div class="font-medium">{{ $a->nama_lengkap ?? $a->nama_anggota ?? '-' }}</div>
              </td>
              <td class="font-mono text-xs text-slate-500">{{ $a->nik ?? '-' }}</td>
              <td class="text-right">Rp {{ number_format($a->simpanan_pokok??0,0,',','.') }}</td>
              <td class="text-right">Rp {{ number_format($a->simpanan_wajib??0,0,',','.') }}</td>
              <td class="text-right font-semibold text-emerald-700">Rp {{ number_format(($a->simpanan_pokok??0)+($a->simpanan_wajib??0),0,',','.') }}</td>
              <td class="text-sm">{{ $a->tanggal_bergabung ? \Carbon\Carbon::parse($a->tanggal_bergabung)->isoFormat('D MMM Y') : '-' }}</td>
              <td><span class="badge {{ ($a->status_anggota??'aktif') === 'aktif' ? 'badge-green' : 'badge-gray' }}">{{ ucfirst($a->status_anggota??'aktif') }}</span></td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center py-10 text-slate-400">
                <i class="fas fa-users text-3xl mb-2 block text-slate-300"></i>
                Belum ada anggota koperasi
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ════════ TAB: KEUANGAN ════════ --}}
  <div id="kopTabKeuangan" class="kop-tab-content hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

      {{-- Form Pinjaman --}}
      <div class="sk-card">
        <div class="px-5 py-4 border-b border-slate-100">
          <h3 class="font-semibold text-slate-800">Catat Pinjaman</h3>
        </div>
        <form class="p-5 space-y-3">
          <div>
            <label class="sk-label">Nama Peminjam</label>
            <select class="sk-input">
              <option>— Pilih Anggota —</option>
              @foreach($anggotaList ?? [] as $a)
                <option>{{ $a->nama_lengkap ?? $a->nama_anggota ?? '' }}</option>
              @endforeach
            </select>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="sk-label">Jumlah Pinjaman (Rp)</label>
              <input type="number" class="sk-input" placeholder="0" min="0" step="10000">
            </div>
            <div>
              <label class="sk-label">Tenor (bulan)</label>
              <input type="number" class="sk-input" placeholder="12" min="1">
            </div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="sk-label">Bunga (% / tahun)</label>
              <input type="number" class="sk-input" placeholder="12" min="0" step="0.5">
            </div>
            <div>
              <label class="sk-label">Tanggal Pinjam</label>
              <input type="date" class="sk-input" value="{{ date('Y-m-d') }}">
            </div>
          </div>
          <div>
            <label class="sk-label">Tujuan / Keterangan</label>
            <input type="text" class="sk-input" placeholder="Modal usaha, kebutuhan darurat, dll">
          </div>
          <div class="pt-1">
            <button type="button" class="sk-btn sk-btn-primary w-full justify-center"
                    onclick="alert('Fitur simpan pinjaman — hubungkan ke route controller')">
              <i class="fas fa-save mr-1"></i> Simpan Pinjaman
            </button>
          </div>
        </form>
      </div>

      {{-- Laporan Keuangan Ringkas --}}
      <div class="sk-card p-5">
        <h3 class="font-semibold text-slate-800 mb-4">Laporan Keuangan Ringkas</h3>
        @php
          $tabunganTotal = \DB::table('koperasi_anggota')->sum('simpanan_pokok') + \DB::table('koperasi_anggota')->sum('simpanan_wajib');
          $pinjamanTotal = \DB::table('koperasi_pinjaman')->sum('jumlah_pinjaman');
          $sisaKas       = $tabunganTotal - $pinjamanTotal;
        @endphp
        <div class="space-y-3">
          <div class="flex justify-between items-center p-3 bg-green-50 rounded-xl border border-green-100">
            <span class="text-sm font-medium text-green-800"><i class="fas fa-arrow-up mr-2 text-green-500"></i> Total Simpanan Masuk</span>
            <span class="font-bold text-green-700">Rp {{ number_format($tabunganTotal,0,',','.') }}</span>
          </div>
          <div class="flex justify-between items-center p-3 bg-orange-50 rounded-xl border border-orange-100">
            <span class="text-sm font-medium text-orange-800"><i class="fas fa-arrow-down mr-2 text-orange-500"></i> Total Pinjaman Keluar</span>
            <span class="font-bold text-orange-700">Rp {{ number_format($pinjamanTotal,0,',','.') }}</span>
          </div>
          <div class="flex justify-between items-center p-3 {{ $sisaKas >= 0 ? 'bg-blue-50 border-blue-100' : 'bg-red-50 border-red-100' }} rounded-xl border">
            <span class="text-sm font-medium {{ $sisaKas >= 0 ? 'text-blue-800' : 'text-red-800' }}"><i class="fas fa-balance-scale mr-2"></i> Sisa Kas</span>
            <span class="font-bold {{ $sisaKas >= 0 ? 'text-blue-700' : 'text-red-700' }}">Rp {{ number_format(abs($sisaKas),0,',','.') }}</span>
          </div>
        </div>

        {{-- Daftar Pinjaman Aktif --}}
        <h4 class="font-semibold text-slate-700 mt-5 mb-3 text-sm">Pinjaman Aktif</h4>
        @php $pinjamanAktif = \DB::table('koperasi_pinjaman')->whereIn('status',['aktif','berjalan'])->orderByDesc('id')->limit(5)->get(); @endphp
        @if($pinjamanAktif->count() > 0)
        <div class="space-y-2">
          @foreach($pinjamanAktif as $p)
          <div class="flex justify-between items-center text-sm py-2 border-b border-slate-100">
            <span class="font-medium">{{ $p->nama_peminjam ?? '-' }}</span>
            <span class="font-semibold text-orange-700">Rp {{ number_format($p->jumlah_pinjaman??0,0,',','.') }}</span>
          </div>
          @endforeach
        </div>
        @else
        <div class="text-center py-4 text-slate-400 text-sm">Tidak ada pinjaman aktif</div>
        @endif
      </div>
    </div>
  </div>

  {{-- ════════ TAB: BUMDES ════════ --}}
  <div id="kopTabBumdes" class="kop-tab-content hidden">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-700">Unit Usaha BUMDes</h3>
      <button onclick="document.getElementById('modalBumdes').classList.remove('hidden')"
              class="sk-btn sk-btn-primary text-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Unit Usaha
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      @php $unitList = \DB::table('bumdes_unit')->orderByDesc('omset_tahunan')->get(); @endphp
      @forelse($unitList as $unit)
      <div class="sk-card p-5">
        <div class="flex items-start justify-between mb-3">
          <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-store text-purple-500"></i>
          </div>
          <span class="badge {{ ($unit->status_usaha??'aktif') === 'aktif' ? 'badge-green' : 'badge-gray' }}">
            {{ ucfirst($unit->status_usaha ?? 'aktif') }}
          </span>
        </div>
        <h4 class="font-bold text-slate-800 mb-0.5">{{ $unit->nama_unit }}</h4>
        <p class="text-xs text-slate-500 mb-3">{{ $unit->jenis_usaha }}</p>
        <div class="space-y-1.5 text-sm">
          <div class="flex justify-between">
            <span class="text-slate-500">Modal</span>
            <span class="font-medium">Rp {{ number_format($unit->modal??0,0,',','.') }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-500">Omset/Tahun</span>
            <span class="font-semibold text-purple-700">Rp {{ number_format($unit->omset_tahunan??0,0,',','.') }}</span>
          </div>
          @if($unit->laba_rugi ?? null)
          <div class="flex justify-between">
            <span class="text-slate-500">Laba/Rugi</span>
            <span class="font-semibold {{ ($unit->laba_rugi??0) >= 0 ? 'text-green-700' : 'text-red-600' }}">
              {{ ($unit->laba_rugi??0) >= 0 ? '+' : '' }}Rp {{ number_format(abs($unit->laba_rugi??0),0,',','.') }}
            </span>
          </div>
          @endif
        </div>
        @if($unit->deskripsi)
        <p class="text-xs text-slate-400 mt-3 leading-relaxed">{{ $unit->deskripsi }}</p>
        @endif
      </div>
      @empty
      <div class="col-span-3 sk-card p-12 text-center text-slate-400">
        <i class="fas fa-store text-4xl mb-3 block text-slate-300"></i>
        <div class="font-medium mb-1">Belum ada unit usaha BUMDes</div>
        <p class="text-sm">Tambahkan unit usaha untuk mulai melacak kinerja BUMDes</p>
      </div>
      @endforelse
    </div>
  </div>

  {{-- ════════ TAB: PROFIL ════════ --}}
  <div id="kopTabProfil" class="kop-tab-content hidden">
    <div class="sk-card max-w-2xl">
      <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-semibold text-slate-800">Profil Koperasi</h3>
        <p class="text-xs text-slate-500 mt-0.5">Data identitas dan legalitas koperasi desa</p>
      </div>
      <form class="p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="sm:col-span-2">
            <label class="sk-label">Nama Koperasi <span class="text-red-500">*</span></label>
            <input type="text" name="nama_koperasi" value="{{ $profil->nama_koperasi ?? '' }}"
                   placeholder="KUD Desa ..." class="sk-input">
          </div>
          <div>
            <label class="sk-label">Jenis Koperasi</label>
            <select name="jenis_koperasi" class="sk-input">
              <option value="">— Pilih —</option>
              <option>Koperasi Simpan Pinjam (KSP)</option>
              <option>Koperasi Serba Usaha (KSU)</option>
              <option>Koperasi Unit Desa (KUD)</option>
              <option>Koperasi Pertanian</option>
              <option>Koperasi Produksi</option>
            </select>
          </div>
          <div>
            <label class="sk-label">Tahun Berdiri</label>
            <input type="number" name="tahun_berdiri" value="{{ $profil->tahun_berdiri ?? '' }}"
                   min="1900" max="{{ date('Y') }}" placeholder="{{ date('Y') }}" class="sk-input">
          </div>
          <div>
            <label class="sk-label">Nama Ketua</label>
            <input type="text" name="nama_ketua" value="{{ $profil->nama_ketua ?? '' }}" class="sk-input">
          </div>
          <div>
            <label class="sk-label">No. Badan Hukum</label>
            <input type="text" name="no_badan_hukum" value="{{ $profil->no_badan_hukum ?? '' }}"
                   placeholder="No./BH/..." class="sk-input">
          </div>
          <div>
            <label class="sk-label">Tanggal RAT Terakhir</label>
            <input type="date" name="tanggal_rat" value="{{ $profil->tanggal_rat ?? '' }}" class="sk-input">
          </div>
          <div>
            <label class="sk-label">Alamat Kantor</label>
            <input type="text" name="alamat" value="{{ $profil->alamat ?? '' }}" class="sk-input">
          </div>
          <div class="sm:col-span-2">
            <label class="sk-label">Bidang Usaha</label>
            <textarea name="bidang_usaha" rows="2" class="sk-input resize-none"
                      placeholder="Simpan pinjam, perdagangan, dll">{{ $profil->bidang_usaha ?? '' }}</textarea>
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" class="sk-btn sk-btn-primary"
                  onclick="alert('Simpan profil — hubungkan ke route controller')">
            <i class="fas fa-save mr-1"></i> Simpan Profil
          </button>
        </div>
      </form>
    </div>
  </div>

</div>

{{-- Modal Tambah Anggota --}}
<div id="modalAnggota" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-black/50" onclick="document.getElementById('modalAnggota').classList.add('hidden')"></div>
  <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md">
    <div class="flex items-center justify-between px-6 py-4 border-b">
      <h3 class="font-bold text-slate-800">Tambah Anggota Koperasi</h3>
      <button onclick="document.getElementById('modalAnggota').classList.add('hidden')"
              class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center hover:bg-slate-200">
        <i class="fas fa-times text-slate-500 text-sm"></i>
      </button>
    </div>
    <form class="p-6 space-y-4">
      <div>
        <label class="sk-label">Pilih dari Data Penduduk</label>
        <select name="id_penduduk" class="sk-input">
          <option>— Pilih Penduduk —</option>
          @foreach(\DB::table('penduduk')->where('status_data','Aktif')->orderBy('nama_lengkap')->get() as $p)
            <option value="{{ $p->id_penduduk }}">{{ $p->nama_lengkap }} — {{ $p->nik }}</option>
          @endforeach
        </select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="sk-label">Simpanan Pokok (Rp)</label>
          <input type="number" name="simpanan_pokok" min="0" step="1000" class="sk-input" placeholder="0">
        </div>
        <div>
          <label class="sk-label">Simpanan Wajib/Bln (Rp)</label>
          <input type="number" name="simpanan_wajib" min="0" step="1000" class="sk-input" placeholder="0">
        </div>
      </div>
      <div>
        <label class="sk-label">Tanggal Bergabung</label>
        <input type="date" name="tanggal_bergabung" value="{{ date('Y-m-d') }}" class="sk-input">
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="document.getElementById('modalAnggota').classList.add('hidden')"
                class="sk-btn sk-btn-secondary">Batal</button>
        <button type="button" class="sk-btn sk-btn-primary"
                onclick="alert('Hubungkan ke route controller untuk simpan anggota')">
          <i class="fas fa-save mr-1"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Tambah BUMDes --}}
<div id="modalBumdes" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-black/50" onclick="document.getElementById('modalBumdes').classList.add('hidden')"></div>
  <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md">
    <div class="flex items-center justify-between px-6 py-4 border-b">
      <h3 class="font-bold text-slate-800">Tambah Unit Usaha BUMDes</h3>
      <button onclick="document.getElementById('modalBumdes').classList.add('hidden')"
              class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center hover:bg-slate-200">
        <i class="fas fa-times text-slate-500 text-sm"></i>
      </button>
    </div>
    <form class="p-6 space-y-4">
      <div>
        <label class="sk-label">Nama Unit Usaha <span class="text-red-500">*</span></label>
        <input type="text" name="nama_unit" required class="sk-input" placeholder="Warung Desa, Penggilingan, dll">
      </div>
      <div>
        <label class="sk-label">Jenis Usaha</label>
        <select name="jenis_usaha" class="sk-input">
          <option>Perdagangan</option>
          <option>Pertanian</option>
          <option>Jasa</option>
          <option>Kerajinan</option>
          <option>Wisata Desa</option>
          <option>Air Bersih</option>
          <option>Lainnya</option>
        </select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="sk-label">Modal (Rp)</label>
          <input type="number" name="modal" min="0" step="100000" class="sk-input" placeholder="0">
        </div>
        <div>
          <label class="sk-label">Omset/Tahun (Rp)</label>
          <input type="number" name="omset_tahunan" min="0" step="100000" class="sk-input" placeholder="0">
        </div>
      </div>
      <div>
        <label class="sk-label">Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="2" class="sk-input resize-none" placeholder="Kegiatan usaha..."></textarea>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="document.getElementById('modalBumdes').classList.add('hidden')"
                class="sk-btn sk-btn-secondary">Batal</button>
        <button type="button" class="sk-btn sk-btn-primary"
                onclick="alert('Hubungkan ke route controller untuk simpan unit BUMDes')">
          <i class="fas fa-save mr-1"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<style>
.kop-tab-btn { color: #64748b; }
.kop-tab-btn.tab-active { background: #fff; color: #0f172a; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
</style>

@push('scripts')
<script>
function showKopTab(tab) {
  document.querySelectorAll('.kop-tab-content').forEach(el => el.classList.add('hidden'));
  document.querySelectorAll('.kop-tab-btn').forEach(btn => btn.classList.remove('tab-active'));
  const cap = tab.charAt(0).toUpperCase() + tab.slice(1);
  document.getElementById('kopTab' + cap)?.classList.remove('hidden');
  document.getElementById('kopBtn' + cap)?.classList.add('tab-active');
}
function filterAnggota() {
  const q = document.getElementById('searchAnggota').value.toLowerCase();
  document.querySelectorAll('#tableAnggota tbody tr[data-nama]').forEach(row => {
    row.style.display = (!q || row.dataset.nama.includes(q) || row.dataset.nik.includes(q)) ? '' : 'none';
  });
}
document.addEventListener('DOMContentLoaded', () => showKopTab('ringkasan'));
</script>
@endpush
