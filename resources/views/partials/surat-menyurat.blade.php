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
              <td class="text-sm">{{ $s->jenis_naskah ?? '-' }}</td>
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
      <form action="{{ route('surat.store') }}" method="POST" class="p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

          {{-- Jenis Naskah --}}
          <div>
            <label class="sk-label">Jenis Naskah Dinas <span class="text-red-500">*</span></label>
            <select name="jenis_naskah_id" required class="sk-input">
              <option value="">— Pilih Jenis —</option>
              <optgroup label="Naskah Dinas Arahan">
                <option value="1">Peraturan Desa</option>
                <option value="2">Keputusan Kepala Desa</option>
                <option value="3">Instruksi</option>
              </optgroup>
              <optgroup label="Naskah Dinas Korespondensi Intern">
                <option value="4">Nota Dinas</option>
                <option value="5">Memo</option>
              </optgroup>
              <optgroup label="Naskah Dinas Korespondensi Ekstern">
                <option value="6">Surat Dinas</option>
                <option value="7">Surat Undangan</option>
              </optgroup>
              <optgroup label="Naskah Dinas Khusus">
                <option value="8">Surat Keterangan</option>
                <option value="9">Surat Tugas</option>
                <option value="10">Surat Pengantar</option>
                <option value="11">Surat Pernyataan</option>
                <option value="12">Surat Rekomendasi</option>
              </optgroup>
              <optgroup label="Naskah Dinas Lainnya">
                <option value="13">Berita Acara</option>
                <option value="14">Pengumuman</option>
                <option value="15">Laporan</option>
                <option value="16">Notulen</option>
                <option value="17">Daftar Hadir</option>
              </optgroup>
              @foreach($jenisNaskahList ?? [] as $j)
                <option value="{{ $j->id }}">{{ $j->nama }}</option>
              @endforeach
            </select>
          </div>

          {{-- Tanggal --}}
          <div>
            <label class="sk-label">Tanggal Surat <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_surat" value="{{ now()->format('Y-m-d') }}"
                   required class="sk-input">
          </div>

          {{-- Perihal --}}
          <div class="md:col-span-2">
            <label class="sk-label">Perihal <span class="text-red-500">*</span></label>
            <input type="text" name="perihal" required
                   placeholder="Singkat, padat, dan jelas" class="sk-input">
            <p class="text-xs text-slate-400 mt-1">Contoh: Undangan Rapat Koordinasi Pembangunan Desa Tahun 2025</p>
          </div>

          {{-- Kepada --}}
          <div>
            <label class="sk-label">Kepada (Yth.)</label>
            <input type="text" name="kepada_eksternal"
                   placeholder="Nama jabatan/instansi penerima" class="sk-input">
          </div>

          {{-- Klasifikasi Keamanan --}}
          <div>
            <label class="sk-label">Klasifikasi Keamanan</label>
            <select name="klasifikasi_keamanan" class="sk-input">
              <option value="biasa">Biasa (B) — umum, tidak perlu perlindungan khusus</option>
              <option value="terbatas">Terbatas (T) — terbatas untuk pejabat tertentu</option>
              <option value="rahasia">Rahasia (R) — hanya untuk pejabat berwenang</option>
              <option value="sangat_rahasia">Sangat Rahasia (SR) — keamanan negara/desa</option>
            </select>
          </div>

          {{-- Sifat Kecepatan --}}
          <div>
            <label class="sk-label">Sifat Kecepatan</label>
            <select name="sifat_kecepatan" class="sk-input">
              <option value="biasa">Biasa</option>
              <option value="segera">Segera</option>
              <option value="sangat_segera">Sangat Segera</option>
              <option value="kilat">Kilat</option>
            </select>
          </div>

          {{-- Lampiran --}}
          <div>
            <label class="sk-label">Lampiran</label>
            <input type="text" name="lampiran"
                   placeholder="Contoh: 1 (satu) berkas" class="sk-input">
          </div>

          {{-- Isi Ringkas --}}
          <div class="md:col-span-2">
            <label class="sk-label">Isi Surat / Ringkasan <span class="text-red-500">*</span></label>
            <textarea name="isi_ringkas" rows="6" required
                      placeholder="Tuliskan isi surat dengan jelas dan sistematis..."
                      class="sk-input resize-none"></textarea>
          </div>

          {{-- Pejabat Penandatangan --}}
          <div>
            <label class="sk-label">Pejabat Penandatangan</label>
            <input type="text" name="nama_penandatangan"
                   placeholder="Nama Kepala Desa" class="sk-input">
          </div>

          {{-- Jabatan Penandatangan --}}
          <div>
            <label class="sk-label">Jabatan Penandatangan</label>
            <input type="text" name="jabatan_penandatangan"
                   placeholder="Kepala Desa [Nama Desa]" class="sk-input">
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

document.addEventListener('DOMContentLoaded', () => showSuratTab('daftar'));
</script>
@endpush
