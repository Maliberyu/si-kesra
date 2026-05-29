{{-- Surat Menyurat - Permendagri No. 1 Tahun 2023 --}}
<div id="suratMenu" class="menu-content hidden">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Surat Menyurat</h2>
      <p class="text-sm text-slate-500 mt-0.5">Tata naskah dinas sesuai Permendagri No. 1 Tahun 2023</p>
    </div>
    <button onclick="showSuratTab('buat')"
            class="sk-btn sk-btn-primary">
      <i class="fas fa-pen-nib"></i> Buat Surat Baru
    </button>
  </div>

  {{-- Flash messages --}}
  @if(session('success'))
  <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700 flex items-center gap-2">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
  </div>
  @endif
  @if(session('error'))
  <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700 flex items-center gap-2">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
  </div>
  @endif

  {{-- Tab Pills --}}
  <div class="flex gap-2 mb-5 bg-slate-100 p-1 rounded-xl w-fit">
    <button id="tabBtnDaftar" onclick="showSuratTab('daftar')"
            class="surat-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-list mr-1.5"></i> Daftar Surat
    </button>
    <button id="tabBtnBuat" onclick="showSuratTab('buat')"
            class="surat-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-plus mr-1.5"></i> Buat Surat
    </button>
    <button id="tabBtnArsip" onclick="showSuratTab('arsip')"
            class="surat-tab-btn px-4 py-2 text-sm font-medium rounded-lg transition">
      <i class="fas fa-archive mr-1.5"></i> Arsip
    </button>
  </div>

  {{-- ── TAB: DAFTAR ── --}}
  <div id="tabSuratDaftar" class="surat-tab-content hidden">
    {{-- Stat mini --}}
    @php
      $suratDraft     = collect($suratList ?? [])->where('status', 'draft')->count();
      $suratTandatangan = collect($suratList ?? [])->where('status', 'ditandatangani')->count();
    @endphp
    <div class="grid grid-cols-3 gap-4 mb-5">
      <div class="sk-card p-4 text-center border-t-4 border-slate-300">
        <div class="text-xl font-bold text-slate-700">{{ collect($suratList ?? [])->count() }}</div>
        <div class="text-xs text-slate-500 mt-0.5">Total Surat</div>
      </div>
      <div class="sk-card p-4 text-center border-t-4 border-amber-400">
        <div class="text-xl font-bold text-amber-600">{{ $suratDraft }}</div>
        <div class="text-xs text-slate-500 mt-0.5">Draft</div>
      </div>
      <div class="sk-card p-4 text-center border-t-4 border-green-400">
        <div class="text-xl font-bold text-green-600">{{ $suratTandatangan }}</div>
        <div class="text-xs text-slate-500 mt-0.5">Ditandatangani</div>
      </div>
    </div>

    <div class="sk-card">
      <div class="flex items-center gap-3 p-5 border-b border-slate-100">
        <input type="text" id="searchSurat" oninput="filterSurat()"
               placeholder="Cari nomor surat atau perihal..." class="sk-input flex-1">
        <select id="filterStatusSurat" onchange="filterSurat()" class="sk-input w-36">
          <option value="">Semua Status</option>
          <option value="draft">Draft</option>
          <option value="ditandatangani">Ditandatangani</option>
        </select>
      </div>
      <div class="overflow-x-auto">
        <table class="sk-table w-full" id="tableSurat">
          <thead>
            <tr>
              <th>No. Surat</th>
              <th>Jenis Naskah</th>
              <th>Perihal</th>
              <th>Tanggal</th>
              <th>Klasifikasi</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($suratList ?? [] as $s)
            <tr data-perihal="{{ strtolower($s->perihal) }}"
                data-nomor="{{ strtolower($s->nomor_surat ?? '') }}"
                data-status="{{ $s->status }}">
              <td>
                <div class="font-mono text-xs font-semibold text-slate-700">{{ $s->nomor_surat ?? '-' }}</div>
              </td>
              <td class="text-sm">{{ $s->jenisNaskah?->nama ?? '-' }}</td>
              <td>
                <div class="text-sm text-slate-800 max-w-xs truncate">{{ $s->perihal }}</div>
                @if($s->kepada_eksternal)
                  <div class="text-xs text-slate-400">Kepada: {{ $s->kepada_eksternal }}</div>
                @endif
              </td>
              <td class="text-sm text-slate-600 whitespace-nowrap">
                {{ \Carbon\Carbon::parse($s->tanggal_surat)->isoFormat('D MMM Y') }}
              </td>
              <td>
                @php
                  $klas = $s->klasifikasi_keamanan ?? 'biasa';
                  $klasBadge = match($klas) {
                    'rahasia'       => 'badge-red',
                    'sangat_rahasia'=> 'badge-red',
                    'terbatas'      => 'badge-yellow',
                    default         => 'badge-gray',
                  };
                  $klasLabel = match($klas) {
                    'rahasia'       => 'R',
                    'sangat_rahasia'=> 'SR',
                    'terbatas'      => 'T',
                    default         => 'B',
                  };
                @endphp
                <span class="badge {{ $klasBadge }}">{{ $klasLabel }}</span>
              </td>
              <td>
                @if($s->status === 'draft')
                  <span class="badge badge-yellow"><i class="fas fa-pen mr-1"></i> Draft</span>
                @elseif($s->status === 'ditandatangani')
                  <span class="badge badge-green"><i class="fas fa-check mr-1"></i> Ditandatangani</span>
                @else
                  <span class="badge badge-gray">{{ $s->status }}</span>
                @endif
              </td>
              <td>
                <div class="flex items-center gap-1">
                  <a href="{{ route('surat.pdf', $s->id) }}" target="_blank"
                     class="sk-btn sk-btn-secondary text-xs px-2 py-1" title="Cetak PDF">
                    <i class="fas fa-file-pdf text-red-500"></i>
                  </a>
                  @if($s->status === 'draft')
                  <form action="{{ route('surat.tandatangan', $s->id) }}" method="POST" class="inline"
                        onsubmit="return confirm('Tanda tangani surat ini?')">
                    @csrf
                    <button type="submit" class="sk-btn sk-btn-success text-xs px-2 py-1" title="Tanda Tangan">
                      <i class="fas fa-signature"></i>
                    </button>
                  </form>
                  <form action="{{ route('surat.destroy', $s->id) }}" method="POST" class="inline"
                        onsubmit="return confirm('Hapus draft surat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="sk-btn sk-btn-danger text-xs px-2 py-1" title="Hapus Draft">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center py-12 text-slate-400">
                <i class="fas fa-envelope text-3xl mb-3 block text-slate-300"></i>
                Belum ada surat dibuat
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ── TAB: BUAT SURAT ── --}}
  <div id="tabSuratBuat" class="surat-tab-content hidden">
    <div class="sk-card">
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 rounded-t-xl">
        <h3 class="font-semibold text-slate-800">Form Pembuatan Naskah Dinas</h3>
        <p class="text-xs text-slate-500 mt-0.5">Berdasarkan Permendagri No. 1 Tahun 2023 tentang Tata Naskah Dinas di Lingkungan Pemerintah Daerah</p>
      </div>
      {{-- Validation errors --}}
      @if($errors->any())
      <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
        <i class="fas fa-exclamation-circle mr-1"></i>
        <strong>Gagal menyimpan:</strong>
        <ul class="mt-1 list-disc list-inside">
          @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
      @endif

      <form action="{{ route('surat.store') }}" method="POST" class="p-6" id="formBuatSurat">
        @csrf

        {{-- ── PANDUAN JENIS SURAT (muncul setelah pilih) ── --}}
        <div id="surat-guide" class="hidden mb-5 p-4 bg-blue-50 border border-blue-200 rounded-xl">
          <div class="flex items-start gap-3">
            <i class="fas fa-lightbulb text-blue-500 mt-0.5 flex-shrink-0"></i>
            <div>
              <div id="guide-title" class="font-semibold text-blue-800 text-sm mb-1"></div>
              <div id="guide-desc" class="text-xs text-blue-700 leading-relaxed"></div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

          {{-- Jenis Naskah --}}
          <div>
            <label class="sk-label">Jenis Naskah Dinas <span class="text-red-500">*</span></label>
            <select name="jenis_naskah_id" id="sel-jenis" required
                    onchange="onJenisChange(this)"
                    class="sk-input @error('jenis_naskah_id') border-red-400 @enderror">
              <option value="">— Pilih Jenis —</option>
              @php
                $labelKategori = [
                  'arahan'                 => 'Naskah Dinas Arahan',
                  'penugasan'              => 'Naskah Dinas Penugasan',
                  'korespondensi_internal' => 'Korespondensi Internal',
                  'korespondensi_eksternal'=> 'Korespondensi Eksternal',
                  'korespondensi'          => 'Korespondensi',
                  'khusus'                 => 'Naskah Dinas Khusus',
                ];
                $grouped = ($jenisNaskahList ?? collect())->groupBy('kategori');
              @endphp
              @foreach($labelKategori as $kat => $label)
                @if($grouped->has($kat))
                <optgroup label="{{ $label }}">
                  @foreach($grouped[$kat] as $j)
                    <option value="{{ $j->id }}"
                            data-kode="{{ $j->kode }}"
                            data-kategori="{{ $j->kategori }}"
                            {{ old('jenis_naskah_id') == $j->id ? 'selected' : '' }}>
                      [{{ $j->kode }}] {{ $j->nama }}
                    </option>
                  @endforeach
                </optgroup>
                @endif
              @endforeach
            </select>
            @error('jenis_naskah_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          </div>

          {{-- Tanggal --}}
          <div>
            <label class="sk-label">Tanggal Surat <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_surat"
                   value="{{ old('tanggal_surat', now()->format('Y-m-d')) }}"
                   required class="sk-input @error('tanggal_surat') border-red-400 @enderror">
            @error('tanggal_surat')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          </div>

          {{-- Perihal --}}
          <div class="md:col-span-2">
            <label class="sk-label" id="label-perihal">Perihal / Hal <span class="text-red-500">*</span></label>
            <input type="text" name="perihal" id="inp-perihal" required
                   value="{{ old('perihal') }}"
                   placeholder="Singkat, padat, dan jelas"
                   class="sk-input @error('perihal') border-red-400 @enderror">
            @error('perihal')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          </div>

          {{-- Kepada — label & placeholder berubah per jenis --}}
          <div id="wrap-kepada">
            <label class="sk-label" id="label-kepada">Kepada (Yth.)</label>
            <input type="text" name="kepada_eksternal" id="inp-kepada"
                   value="{{ old('kepada_eksternal') }}"
                   placeholder="Nama jabatan/instansi penerima" class="sk-input">
            <p class="text-xs text-slate-400 mt-1" id="hint-kepada">Nama jabatan atau instansi tujuan surat</p>
          </div>

          {{-- Alamat Tujuan — disembunyikan untuk surat internal --}}
          <div id="wrap-alamat">
            <label class="sk-label">Alamat / Kota Tujuan</label>
            <input type="text" name="alamat_tujuan"
                   value="{{ old('alamat_tujuan') }}"
                   placeholder="Malang / Tempat" class="sk-input">
            <p class="text-xs text-slate-400 mt-1">Baris "di ..." setelah Yth.</p>
          </div>

          {{-- Klasifikasi & Sifat --}}
          <div>
            <label class="sk-label">Klasifikasi Keamanan</label>
            <select name="klasifikasi_keamanan" class="sk-input">
              <option value="biasa"          {{ old('klasifikasi_keamanan','biasa')=='biasa'          ? 'selected':'' }}>Biasa (B)</option>
              <option value="terbatas"       {{ old('klasifikasi_keamanan')=='terbatas'       ? 'selected':'' }}>Terbatas (T)</option>
              <option value="rahasia"        {{ old('klasifikasi_keamanan')=='rahasia'        ? 'selected':'' }}>Rahasia (R)</option>
              <option value="sangat_rahasia" {{ old('klasifikasi_keamanan')=='sangat_rahasia' ? 'selected':'' }}>Sangat Rahasia (SR)</option>
            </select>
          </div>
          <div>
            <label class="sk-label">Sifat Kecepatan</label>
            <select name="sifat_kecepatan" class="sk-input">
              <option value="biasa"         {{ old('sifat_kecepatan','biasa')=='biasa'         ? 'selected':'' }}>Biasa</option>
              <option value="segera"        {{ old('sifat_kecepatan')=='segera'        ? 'selected':'' }}>Segera</option>
              <option value="sangat_segera" {{ old('sifat_kecepatan')=='sangat_segera' ? 'selected':'' }}>Sangat Segera</option>
              <option value="kilat"         {{ old('sifat_kecepatan')=='kilat'         ? 'selected':'' }}>Kilat</option>
            </select>
          </div>

          <div id="wrap-lampiran">
            <label class="sk-label">Lampiran</label>
            <input type="text" name="lampiran" value="{{ old('lampiran') }}"
                   placeholder="1 (satu) berkas" class="sk-input">
          </div>

          {{-- ISI SURAT — berubah sesuai jenis --}}
          <div class="md:col-span-2">
            <div class="flex items-center justify-between mb-1">
              <label class="sk-label mb-0" id="label-isi">Isi Surat <span class="text-red-500">*</span></label>
              <button type="button" id="btn-template"
                      onclick="insertTemplate()"
                      class="hidden text-xs text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-magic mr-1"></i> Isi Template
              </button>
            </div>
            <textarea name="isi_ringkas" id="inp-isi" rows="8" required
                      placeholder="Tuliskan isi surat..."
                      class="sk-input resize-y font-mono text-sm @error('isi_ringkas') border-red-400 @enderror">{{ old('isi_ringkas') }}</textarea>
            <p class="text-xs text-slate-400 mt-1" id="hint-isi"></p>
            @error('isi_ringkas')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          </div>

          {{-- TTD — default dari profil_desa, override hanya jika beda --}}
          @php $profil = $profilDesa ?? null; @endphp
          <div class="md:col-span-2 border-t pt-4">
            {{-- Tampilkan penandatangan default --}}
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                  Pejabat Penandatangan
                </p>
                <p class="text-sm text-slate-600 mt-1">
                  <i class="fas fa-user-tie text-slate-400 mr-1"></i>
                  <span class="font-medium">{{ $profil?->kepala_desa ?: '(belum diisi di Profil Desa)' }}</span>
                  @if($profil?->jabatan_kepala_desa)
                    <span class="text-slate-400 mx-1">—</span>
                    <span class="text-slate-500">{{ $profil->jabatan_kepala_desa }}</span>
                  @endif
                </p>
              </div>
              <label class="flex items-center gap-2 cursor-pointer select-none">
                <input type="checkbox" id="chk-beda-ttd" onchange="toggleBedaTtd(this)"
                       {{ old('nama_penandatangan') ? 'checked' : '' }}
                       class="w-4 h-4 rounded accent-indigo-600">
                <span class="text-xs text-slate-500 font-medium">Penandatangan lain</span>
              </label>
            </div>
          </div>

          {{-- Override fields — hanya muncul jika beda --}}
          <div id="wrap-ttd-override" class="{{ old('nama_penandatangan') ? '' : 'hidden' }} md:col-span-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
              <p class="md:col-span-2 text-xs text-amber-700 font-medium">
                <i class="fas fa-info-circle mr-1"></i>
                Isi jika penandatangan bukan Kepala Desa (Plt., Sekdes, dll.)
              </p>
              <div>
                <label class="sk-label">Nama Lengkap</label>
                <input type="text" name="nama_penandatangan" value="{{ old('nama_penandatangan') }}"
                       placeholder="Nama pejabat penandatangan" class="sk-input">
              </div>
              <div>
                <label class="sk-label">Jabatan</label>
                <input type="text" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan') }}"
                       placeholder="Plt. Kepala Desa / Sekretaris Desa" class="sk-input">
              </div>
              <div>
                <label class="sk-label">Pangkat / Golongan</label>
                <input type="text" name="pangkat_penandatangan" value="{{ old('pangkat_penandatangan') }}"
                       placeholder="Penata Muda, III/a" class="sk-input">
              </div>
              <div>
                <label class="sk-label">NIP</label>
                <input type="text" name="nip_penandatangan" value="{{ old('nip_penandatangan') }}"
                       placeholder="19xxxxxx xxxxxx x xxx" class="sk-input">
              </div>
            </div>
          </div>

          {{-- Tembusan --}}
          <div class="md:col-span-2" id="wrap-tembusan">
            <label class="sk-label">Tembusan <span class="text-xs text-slate-400">— satu baris per penerima</span></label>
            <textarea name="tembusan" rows="3"
                      placeholder="Camat Lawang&#10;Arsip"
                      class="sk-input resize-none">{{ old('tembusan') }}</textarea>
          </div>

        </div>

        <div class="flex justify-end gap-2 mt-6 pt-4 border-t border-slate-100">
          <button type="button" onclick="showSuratTab('daftar')" class="sk-btn sk-btn-secondary">Batal</button>
          <button type="submit" class="sk-btn sk-btn-primary">
            <i class="fas fa-save mr-1"></i> Simpan sebagai Draft
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- ── TAB: ARSIP ── --}}
  <div id="tabSuratArsip" class="surat-tab-content hidden">
    <div class="sk-card p-6">
      <div class="text-center py-12">
        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-archive text-2xl text-slate-400"></i>
        </div>
        <h3 class="font-semibold text-slate-700 mb-2">Arsip Surat</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto">
          Surat yang sudah diarsipkan akan ditampilkan di sini berdasarkan Jadwal Retensi Arsip (JRA) sesuai ketentuan berlaku.
        </p>
        <div class="mt-5 p-4 bg-blue-50 border border-blue-100 rounded-xl text-xs text-blue-700 text-left max-w-sm mx-auto">
          <div class="font-semibold mb-2"><i class="fas fa-info-circle mr-1"></i> Ketentuan JRA (Permendagri 1/2023)</div>
          <ul class="space-y-1 list-disc list-inside">
            <li>Surat Dinas: Retensi 2 tahun aktif, 3 tahun inaktif</li>
            <li>Keputusan: Retensi 5 tahun aktif, permanen</li>
            <li>Berita Acara: Retensi 3 tahun aktif, 2 tahun inaktif</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
.surat-tab-btn { color: #64748b; }
.surat-tab-btn.tab-active { background: #fff; color: #0f172a; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
</style>

@push('scripts')
<script>
function showSuratTab(tab) {
  // Sembunyikan semua
  document.querySelectorAll('.surat-tab-content').forEach(el => el.classList.add('hidden'));
  document.querySelectorAll('.surat-tab-btn').forEach(btn => btn.classList.remove('tab-active'));
  // Tampilkan yang dipilih
  const content = document.getElementById('tabSurat' + tab.charAt(0).toUpperCase() + tab.slice(1));
  const btn = document.getElementById('tabBtn' + tab.charAt(0).toUpperCase() + tab.slice(1));
  if (content) content.classList.remove('hidden');
  if (btn) btn.classList.add('tab-active');
}

function filterSurat() {
  const q = document.getElementById('searchSurat').value.toLowerCase();
  const status = document.getElementById('filterStatusSurat').value;
  document.querySelectorAll('#tableSurat tbody tr[data-perihal]').forEach(row => {
    const matchQ = !q || row.dataset.perihal.includes(q) || row.dataset.nomor.includes(q);
    const matchS = !status || row.dataset.status === status;
    row.style.display = (matchQ && matchS) ? '' : 'none';
  });
}

// ── Konfigurasi form per kode jenis naskah ───────────────────────────────
const SURAT_CONFIG = {
  // FORMAT A default (Surat Dinas) — tidak ada override khusus
  default: {
    guide: null,
    labelKepada: 'Kepada (Yth.)',
    hintKepada: 'Nama jabatan atau instansi tujuan surat',
    showAlamat: true,
    labelIsi: 'Isi Surat',
    hintIsi: 'Tuliskan isi surat dengan jelas dan sistematis.',
    template: null,
    rows: 8,
  },

  // Peraturan Desa / Keputusan Kepala Desa
  PRD: {
    guide: { title: 'Peraturan Desa', desc: 'Format: Menimbang → Mengingat → Memutuskan → Pasal-pasal. Gunakan tombol "Isi Template" untuk panduan format.' },
    labelKepada: null, showAlamat: false,
    labelIsi: 'Isi Peraturan Desa',
    hintIsi: 'Gunakan format konsiderans. Klik "Isi Template" untuk template.',
    template: 'MENIMBANG: a. bahwa ...\n           b. bahwa ...\nMENGINGAT: 1. Undang-Undang Nomor ...\n           2. Peraturan Pemerintah Nomor ...\nMEMUTUSKAN:\nMENETAPKAN: PERATURAN DESA ... TENTANG ...\nPasal 1:\n...\nPasal 2:\n...\nPasal 3:\nPeraturan Desa ini mulai berlaku pada tanggal ditetapkan.',
    rows: 14,
  },
  KKD: {
    guide: { title: 'Keputusan Kepala Desa', desc: 'Format: Menimbang → Mengingat → Memutuskan → Menetapkan → Pasal-pasal.' },
    labelKepada: null, showAlamat: false,
    labelIsi: 'Isi Keputusan',
    hintIsi: 'Klik "Isi Template" untuk panduan format konsiderans.',
    template: 'MENIMBANG: a. bahwa ...\n           b. bahwa ...\nMENGINGAT: 1. Undang-Undang Nomor ...\n           2. Peraturan ...\nMEMUTUSKAN:\nMENETAPKAN: KEPUTUSAN KEPALA DESA ... TENTANG ...\nPasal 1:\n...\nPasal 2:\n...\nPasal 3:\nKeputusan ini mulai berlaku sejak tanggal ditetapkan.',
    rows: 14,
  },

  // Surat Tugas / Perintah
  STG: {
    guide: { title: 'Surat Tugas', desc: '"Kepada" = nama orang yang ditugaskan. "Perihal" = topik penugasan. Isi = uraian tugas yang harus dilaksanakan.' },
    labelKepada: 'Nama yang Ditugaskan',
    hintKepada: 'Nama lengkap pegawai/pihak yang ditugaskan',
    showAlamat: true,
    labelIsi: 'Uraian Tugas',
    hintIsi: 'Jelaskan tugas yang harus dilaksanakan secara rinci.',
    template: 'Melaksanakan ...\ndi ...\npada tanggal ...',
    rows: 6,
  },
  SPT: {
    guide: { title: 'Surat Perintah', desc: '"Kepada" = nama penerima perintah. Isi = perintah yang harus dilaksanakan.' },
    labelKepada: 'Kepada (Penerima Perintah)',
    hintKepada: 'Nama pejabat/pegawai yang diperintahkan',
    showAlamat: false,
    labelIsi: 'Isi Perintah',
    hintIsi: 'Tuliskan perintah secara jelas.',
    template: null, rows: 6,
  },

  // Surat Perjalanan Dinas
  SPD: {
    guide: { title: 'Surat Perjalanan Dinas', desc: '"Kepada" = nama pegawai yang melaksanakan perjalanan. "Alamat Tujuan" = kota/instansi tujuan. Isi = keperluan/maksud perjalanan.' },
    labelKepada: 'Nama Pegawai (Pelaksana Perjalanan)',
    hintKepada: 'Nama lengkap dan NIP pegawai',
    showAlamat: true,
    labelIsi: 'Maksud Perjalanan Dinas',
    hintIsi: 'Jelaskan keperluan dan maksud perjalanan dinas.',
    template: null, rows: 4,
  },

  // Nota Dinas / Memo
  NTD: {
    guide: { title: 'Nota Dinas', desc: 'Korespondensi INTERNAL antar pejabat di lingkungan desa. "Kepada" = jabatan penerima internal. Tidak perlu alamat tujuan.' },
    labelKepada: 'Kepada (Yth. — Internal)',
    hintKepada: 'Contoh: Kaur Keuangan Desa Bangunrejo',
    showAlamat: false,
    labelIsi: 'Isi Nota Dinas',
    hintIsi: 'Tuliskan informasi, arahan, atau permintaan secara ringkas.',
    template: null, rows: 6,
  },
  MMO: {
    guide: { title: 'Memo', desc: 'Pesan kedinasan singkat dari atasan ke bawahan. Tidak memerlukan alamat tujuan.' },
    labelKepada: 'Kepada (Yth. — Internal)',
    hintKepada: 'Jabatan penerima memo',
    showAlamat: false,
    labelIsi: 'Isi Memo',
    hintIsi: 'Tulis pesan singkat, arahan, atau peringatan.',
    template: null, rows: 4,
  },
  DSP: {
    guide: { title: 'Disposisi', desc: 'Petunjuk singkat dari pimpinan atas surat masuk. "Kepada" = jabatan yang dituju. Isi = instruksi tindak lanjut.' },
    labelKepada: 'Diteruskan Kepada',
    hintKepada: 'Jabatan yang harus menindaklanjuti',
    showAlamat: false,
    labelIsi: 'Instruksi / Petunjuk',
    hintIsi: 'Contoh: Harap ditindaklanjuti / Untuk diketahui / Koordinasikan',
    template: null, rows: 3,
  },

  // Surat Keterangan
  SKT: {
    guide: { title: 'Surat Keterangan', desc: '"Kepada" = nama orang yang diterangkan. Isi = hal yang diterangkan (domisili, usaha, tidak mampu, dll).' },
    labelKepada: 'Nama yang Diterangkan',
    hintKepada: 'Nama warga/pihak yang diberi keterangan',
    showAlamat: false,
    labelIsi: 'Hal yang Diterangkan',
    hintIsi: 'Contoh: nama, NIK, pekerjaan, status, keterangan khusus.',
    template: 'Nama           : ...\nNIK            : ...\nTempat/Tgl Lahir: ...\nAlamat         : ...\n\nYang bersangkutan adalah ...',
    rows: 8,
  },

  // Berita Acara
  BAC: {
    guide: { title: 'Berita Acara', desc: '"Kepada" = pihak kedua yang terlibat. Isi = kegiatan/kejadian yang dilaksanakan.' },
    labelKepada: 'Pihak Kedua',
    hintKepada: 'Nama/jabatan pihak kedua dalam berita acara',
    showAlamat: false,
    labelIsi: 'Kegiatan yang Dilaksanakan',
    hintIsi: 'Deskripsikan kegiatan secara kronologis.',
    template: '1. ...\n2. ...\n3. ...',
    rows: 8,
  },

  // Surat Pernyataan Melaksanakan Tugas
  SPM: {
    guide: { title: 'Surat Pernyataan Melaksanakan Tugas', desc: '"Kepada" = nama pegawai yang dinyatakan. Isi = dasar dan tanggal mulai melaksanakan tugas.' },
    labelKepada: 'Nama Pegawai yang Dinyatakan',
    hintKepada: 'Nama lengkap pegawai',
    showAlamat: false,
    labelIsi: 'Dasar & Keterangan Tugas',
    hintIsi: 'Tuliskan peraturan dasar pengangkatan dan rincian tugas.',
    template: 'Yang diangkat berdasarkan Peraturan ... Nomor ... Tahun ... tentang ...\n... terhitung mulai tanggal ...\ntelah nyata menjalankan tugas sebagai ...\ndi ...',
    rows: 6,
  },

  // Surat Undangan
  SUD: {
    guide: { title: 'Surat Undangan', desc: '"Kepada" = nama/jabatan yang diundang. Isi = hari/tanggal, waktu, tempat, dan acara.' },
    labelKepada: 'Yang Diundang (Yth.)',
    hintKepada: 'Nama jabatan atau instansi yang diundang',
    showAlamat: true,
    labelIsi: 'Keterangan Acara',
    hintIsi: 'Isi dengan hari/tanggal, waktu, tempat, dan agenda acara.',
    template: 'Mengharap kehadiran Bapak/Ibu/Sdr. pada:\nHari/Tanggal  : ...\nWaktu         : Pukul ...\nTempat        : ...\nAcara         : ...\n\nDemikian undangan ini disampaikan, atas kehadiran Bapak/Ibu diucapkan terima kasih.',
    rows: 8,
  },

  // Pengumuman
  PNG: {
    guide: { title: 'Pengumuman', desc: 'Pengumuman untuk masyarakat umum. "Kepada" = sasaran pengumuman. Tidak perlu alamat tujuan.' },
    labelKepada: 'Kepada Yth. (Sasaran)',
    hintKepada: 'Contoh: Seluruh warga Desa Bangunrejo',
    showAlamat: false,
    labelIsi: 'Isi Pengumuman',
    hintIsi: 'Tulis informasi yang ingin disampaikan kepada masyarakat.',
    template: null, rows: 8,
  },

  // Laporan
  LPR: {
    guide: { title: 'Laporan', desc: '"Kepada" = pimpinan/atasan penerima laporan. Isi = laporan kegiatan dengan struktur A. Pendahuluan, B. Isi/Kegiatan, C. Kesimpulan.' },
    labelKepada: 'Ditujukan Kepada (Yth.)',
    hintKepada: 'Jabatan atasan penerima laporan',
    showAlamat: false,
    labelIsi: 'Isi Laporan',
    hintIsi: 'Gunakan struktur: Pendahuluan → Kegiatan → Hasil → Kesimpulan.',
    template: 'A. PENDAHULUAN\n   1. Latar Belakang\n      ...\n   2. Tujuan\n      ...\n\nB. KEGIATAN YANG DILAKSANAKAN\n   ...\n\nC. HASIL YANG DICAPAI\n   ...\n\nD. KESIMPULAN DAN SARAN\n   ...\n\nE. PENUTUP\n   Demikian laporan ini dibuat sebagai bahan pertanggungjawaban.',
    rows: 14,
  },

  // Rekomendasi
  RKM: {
    guide: { title: 'Rekomendasi', desc: '"Kepada" = nama/pihak yang diberi rekomendasi. Isi = dasar dan isi rekomendasi.' },
    labelKepada: 'Nama / Pihak yang Direkomendasikan',
    hintKepada: 'Nama orang atau instansi yang menerima rekomendasi',
    showAlamat: false,
    labelIsi: 'Dasar dan Isi Rekomendasi',
    hintIsi: 'Jelaskan dasar pemberian rekomendasi dan rekomendasinya.',
    template: 'a. Dasar : ...\nb. Menimbang : ...\n\n... memberikan rekomendasi kepada:\nNama/Obyek : ...\n\nUntuk:\n...\n\nDemikian rekomendasi ini dibuat untuk dipergunakan seperlunya.',
    rows: 8,
  },
};

function onJenisChange(sel) {
  const opt  = sel.options[sel.selectedIndex];
  const kode = opt?.dataset?.kode ?? '';
  const cfg  = SURAT_CONFIG[kode] || SURAT_CONFIG.default;

  // Panduan
  const guide = document.getElementById('surat-guide');
  if (cfg.guide && kode) {
    document.getElementById('guide-title').textContent = cfg.guide.title;
    document.getElementById('guide-desc').textContent  = cfg.guide.desc;
    guide.classList.remove('hidden');
  } else {
    guide.classList.add('hidden');
  }

  // Kepada
  const wrapKepada = document.getElementById('wrap-kepada');
  if (cfg.labelKepada === null) {
    wrapKepada.classList.add('hidden');
  } else {
    wrapKepada.classList.remove('hidden');
    document.getElementById('label-kepada').innerHTML = cfg.labelKepada + ' <span class="text-red-500">*</span>';
    document.getElementById('hint-kepada').textContent = cfg.hintKepada ?? '';
  }

  // Alamat Tujuan
  const wrapAlamat = document.getElementById('wrap-alamat');
  cfg.showAlamat ? wrapAlamat.classList.remove('hidden') : wrapAlamat.classList.add('hidden');

  // Isi surat
  const txtIsi = document.getElementById('inp-isi');
  document.getElementById('label-isi').innerHTML = (cfg.labelIsi ?? 'Isi Surat') + ' <span class="text-red-500">*</span>';
  document.getElementById('hint-isi').textContent = cfg.hintIsi ?? '';
  txtIsi.rows = cfg.rows ?? 8;

  // Tombol template
  const btnTmpl = document.getElementById('btn-template');
  if (cfg.template) {
    btnTmpl.classList.remove('hidden');
    btnTmpl.setAttribute('data-tmpl', cfg.template);
  } else {
    btnTmpl.classList.add('hidden');
  }

  // Label perihal
  const perihalLabel = { PRD:'Judul Peraturan', KKD:'Judul Keputusan', LPR:'Judul Laporan' };
  document.getElementById('label-perihal').innerHTML =
    (perihalLabel[kode] ?? 'Perihal / Hal') + ' <span class="text-red-500">*</span>';
}

function toggleBedaTtd(chk) {
  const wrap = document.getElementById('wrap-ttd-override');
  if (chk.checked) {
    wrap.classList.remove('hidden');
    wrap.querySelector('input').focus();
  } else {
    wrap.classList.add('hidden');
    // Kosongkan semua field override agar tidak terkirim
    wrap.querySelectorAll('input').forEach(i => i.value = '');
  }
}

function insertTemplate() {
  const btn = document.getElementById('btn-template');
  const tmpl = btn.getAttribute('data-tmpl');
  const txt = document.getElementById('inp-isi');
  if (txt.value.trim() === '' || confirm('Ganti isi dengan template panduan?')) {
    txt.value = tmpl;
    txt.focus();
  }
}

document.addEventListener('DOMContentLoaded', () => {
  // Buka tab Buat jika ada error validasi
  @if($errors->hasBag('default') || $errors->any())
    showSuratTab('buat');
  @else
    showSuratTab('daftar');
  @endif

  // Trigger change jika ada old value (saat validasi gagal)
  const sel = document.getElementById('sel-jenis');
  if (sel && sel.value) onJenisChange(sel);
});
</script>
@endpush
