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

      <form action="{{ route('surat.store') }}" method="POST" class="p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

          {{-- Jenis Naskah — dinamis dari DB, dikelompokkan per kategori --}}
          <div>
            <label class="sk-label">Jenis Naskah Dinas <span class="text-red-500">*</span></label>
            <select name="jenis_naskah_id" required
                    class="sk-input @error('jenis_naskah_id') border-red-400 @enderror">
              <option value="">— Pilih Jenis —</option>
              @php
                $labelKategori = [
                  'arahan'                => 'Naskah Dinas Arahan',
                  'penugasan'             => 'Naskah Dinas Penugasan',
                  'korespondensi_internal'=> 'Korespondensi Internal',
                  'korespondensi_eksternal'=>'Korespondensi Eksternal',
                  'korespondensi'         => 'Korespondensi',
                  'khusus'                => 'Naskah Dinas Khusus',
                ];
                $grouped = ($jenisNaskahList ?? collect())->groupBy('kategori');
              @endphp
              @foreach($labelKategori as $kat => $label)
                @if($grouped->has($kat))
                <optgroup label="{{ $label }}">
                  @foreach($grouped[$kat] as $j)
                    <option value="{{ $j->id }}"
                      {{ old('jenis_naskah_id') == $j->id ? 'selected' : '' }}>
                      [{{ $j->kode }}] {{ $j->nama }}
                    </option>
                  @endforeach
                </optgroup>
                @endif
              @endforeach
            </select>
            @error('jenis_naskah_id')
              <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
          </div>

          {{-- Tanggal --}}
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
            <label class="sk-label">Perihal / Hal <span class="text-red-500">*</span></label>
            <input type="text" name="perihal" required
                   value="{{ old('perihal') }}"
                   placeholder="Singkat, padat, dan jelas"
                   class="sk-input @error('perihal') border-red-400 @enderror">
            @error('perihal')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          </div>

          {{-- Kepada --}}
          <div>
            <label class="sk-label">Kepada (Yth.)</label>
            <input type="text" name="kepada_eksternal"
                   value="{{ old('kepada_eksternal') }}"
                   placeholder="Nama jabatan/instansi penerima" class="sk-input">
            <p class="text-xs text-slate-400 mt-1">Contoh: Kepala Dinas Pemberdayaan Masyarakat</p>
          </div>

          {{-- Alamat Tujuan --}}
          <div>
            <label class="sk-label">Alamat / Kota Tujuan</label>
            <input type="text" name="alamat_tujuan"
                   value="{{ old('alamat_tujuan') }}"
                   placeholder="Contoh: Malang / Tempat" class="sk-input">
            <p class="text-xs text-slate-400 mt-1">Baris "di ..." setelah Yth.</p>
          </div>

          {{-- Klasifikasi Keamanan --}}
          <div>
            <label class="sk-label">Klasifikasi Keamanan</label>
            <select name="klasifikasi_keamanan" class="sk-input">
              <option value="biasa"   {{ old('klasifikasi_keamanan','biasa')=='biasa'   ? 'selected':'' }}>Biasa (B) — umum/terbuka</option>
              <option value="terbatas" {{ old('klasifikasi_keamanan')=='terbatas' ? 'selected':'' }}>Terbatas (T) — pejabat tertentu</option>
              <option value="rahasia"  {{ old('klasifikasi_keamanan')=='rahasia'  ? 'selected':'' }}>Rahasia (R) — berwenang saja</option>
              <option value="sangat_rahasia" {{ old('klasifikasi_keamanan')=='sangat_rahasia' ? 'selected':'' }}>Sangat Rahasia (SR)</option>
            </select>
          </div>

          {{-- Sifat Kecepatan --}}
          <div>
            <label class="sk-label">Sifat Kecepatan</label>
            <select name="sifat_kecepatan" class="sk-input">
              <option value="biasa"         {{ old('sifat_kecepatan','biasa')=='biasa'         ? 'selected':'' }}>Biasa</option>
              <option value="segera"        {{ old('sifat_kecepatan')=='segera'        ? 'selected':'' }}>Segera</option>
              <option value="sangat_segera" {{ old('sifat_kecepatan')=='sangat_segera' ? 'selected':'' }}>Sangat Segera</option>
              <option value="kilat"         {{ old('sifat_kecepatan')=='kilat'         ? 'selected':'' }}>Kilat</option>
            </select>
          </div>

          {{-- Lampiran --}}
          <div>
            <label class="sk-label">Lampiran</label>
            <input type="text" name="lampiran"
                   value="{{ old('lampiran') }}"
                   placeholder="Contoh: 1 (satu) berkas" class="sk-input">
          </div>

          {{-- Isi Surat --}}
          <div class="md:col-span-2">
            <label class="sk-label">Isi Surat <span class="text-red-500">*</span></label>
            <textarea name="isi_ringkas" rows="8" required
                      placeholder="Tuliskan isi surat dengan jelas dan sistematis."
                      class="sk-input resize-y @error('isi_ringkas') border-red-400 @enderror">{{ old('isi_ringkas') }}</textarea>
            @error('isi_ringkas')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
          </div>

          {{-- Separator TTD --}}
          <div class="md:col-span-2">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider border-t pt-3">
              Pejabat Penandatangan — Permendagri Psl. 44
            </p>
          </div>

          <div>
            <label class="sk-label">Nama Lengkap Penandatangan</label>
            <input type="text" name="nama_penandatangan"
                   value="{{ old('nama_penandatangan') }}"
                   placeholder="Nama pejabat" class="sk-input">
          </div>

          <div>
            <label class="sk-label">Jabatan Penandatangan</label>
            <input type="text" name="jabatan_penandatangan"
                   value="{{ old('jabatan_penandatangan') }}"
                   placeholder="Kepala Desa Bangunrejo" class="sk-input">
          </div>

          <div>
            <label class="sk-label">Pangkat / Golongan</label>
            <input type="text" name="pangkat_penandatangan"
                   value="{{ old('pangkat_penandatangan') }}"
                   placeholder="Contoh: Penata Muda, III/a" class="sk-input">
          </div>

          <div>
            <label class="sk-label">NIP (jika ada)</label>
            <input type="text" name="nip_penandatangan"
                   value="{{ old('nip_penandatangan') }}"
                   placeholder="19xxxxxx xxxxxx x xxx" class="sk-input">
          </div>

          {{-- Tembusan --}}
          <div class="md:col-span-2">
            <label class="sk-label">Tembusan <span class="text-xs text-slate-400">— satu baris per penerima</span></label>
            <textarea name="tembusan" rows="3"
                      placeholder="Camat Lawang&#10;Arsip"
                      class="sk-input resize-none">{{ old('tembusan') }}</textarea>
          </div>
        </div>

        <div class="flex justify-end gap-2 mt-6 pt-4 border-t border-slate-100">
          <button type="button" onclick="showSuratTab('daftar')"
                  class="sk-btn sk-btn-secondary">Batal</button>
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

document.addEventListener('DOMContentLoaded', () => {
  // Buka tab Buat jika ada error validasi
  @if($errors->hasBag('default') || $errors->any())
    showSuratTab('buat');
  @else
    showSuratTab('daftar');
  @endif
});
</script>
@endpush
