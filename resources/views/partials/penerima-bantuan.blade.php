{{-- Penerima Bantuan --}}
<div id="bantuan" class="menu-content hidden">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Penerima Bantuan Sosial</h2>
      <p class="text-sm text-slate-500 mt-0.5">PKH · BPNT · BPJS · KIP dan bantuan lainnya</p>
    </div>
    <button onclick="document.getElementById('modalTambahBansos').classList.remove('hidden')"
            class="sk-btn sk-btn-primary">
      <i class="fas fa-plus"></i> Tambah Penerima
    </button>
  </div>

  {{-- ── STAT CARDS ── --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
      $bansosStats = [
        ['label'=>'PKH',  'color'=>'orange', 'count'=>$pkhCount??0,  'desc'=>'Keluarga Harapan'],
        ['label'=>'BPNT', 'color'=>'blue',   'count'=>$bpntCount??0, 'desc'=>'Bantuan Pangan'],
        ['label'=>'BPJS', 'color'=>'green',  'count'=>$bpjsCount??0, 'desc'=>'Jaminan Kesehatan'],
        ['label'=>'KIP',  'color'=>'purple', 'count'=>$kipCount??0,  'desc'=>'Indonesia Pintar'],
      ];
      $colorMap = [
        'orange' => ['border'=>'border-orange-400','text'=>'text-orange-600','bg'=>'bg-orange-50'],
        'blue'   => ['border'=>'border-blue-400',  'text'=>'text-blue-600',  'bg'=>'bg-blue-50'],
        'green'  => ['border'=>'border-emerald-400','text'=>'text-emerald-600','bg'=>'bg-emerald-50'],
        'purple' => ['border'=>'border-purple-400', 'text'=>'text-purple-600', 'bg'=>'bg-purple-50'],
      ];
    @endphp
    @foreach($bansosStats as $s)
    @php $c = $colorMap[$s['color']]; @endphp
    <div class="sk-card p-4 border-t-4 {{ $c['border'] }}">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold {{ $c['text'] }} counter" data-target="{{ $s['count'] }}">0</div>
          <div class="text-xs font-semibold text-slate-600 mt-0.5">{{ $s['label'] }}</div>
          <div class="text-xs text-slate-400">{{ $s['desc'] }}</div>
        </div>
        <div class="w-10 h-10 rounded-full {{ $c['bg'] }} flex items-center justify-center">
          <i class="fas fa-hand-holding-heart {{ $c['text'] }} text-sm"></i>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- ── FILTER & TABEL ── --}}
  <div class="sk-card">
    {{-- Filter Bar --}}
    <div class="flex flex-col sm:flex-row gap-3 p-5 border-b border-slate-100">
      <div class="flex-1">
        <input type="text" id="searchBansos" oninput="filterBansos()"
               placeholder="Cari nama atau NIK..."
               class="sk-input">
      </div>
      <select id="filterJenis" onchange="filterBansos()" class="sk-input sm:w-44">
        <option value="">Semua Program</option>
        <option value="PKH">PKH</option>
        <option value="BPNT">BPNT</option>
        <option value="BPJS">BPJS</option>
        <option value="KIP">KIP</option>
      </select>
      <select id="filterTahun" onchange="filterBansos()" class="sk-input sm:w-32">
        <option value="">Semua Tahun</option>
        @for($y = date('Y'); $y >= date('Y') - 4; $y--)
        <option value="{{ $y }}">{{ $y }}</option>
        @endfor
      </select>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
      <table class="sk-table w-full" id="tableBansos">
        <thead>
          <tr>
            <th style="width:3rem">No</th>
            <th>Nama Penerima</th>
            <th>NIK</th>
            <th>Program</th>
            <th>Nominal / Barang</th>
            <th>Tahun</th>
            <th>Frekuensi / Tahun</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @php
            $penerima = \DB::table('bansos_penduduk')
              ->join('penduduk', 'bansos_penduduk.id_penduduk', '=', 'penduduk.id_penduduk')
              ->select(
                'bansos_penduduk.*',
                'penduduk.nik',
                'penduduk.nama_lengkap as nama'
              )
              ->orderBy('bansos_penduduk.tahun_bansos', 'desc')
              ->orderBy('bansos_penduduk.id_bansos', 'desc')
              ->get();

            // Hitung frekuensi: berapa kali 1 orang menerima program yang sama dalam setahun
            $frekuensiMap = [];
            foreach ($penerima as $p) {
              $key = $p->id_penduduk . '_' . strtoupper($p->jenis_bansos) . '_' . $p->tahun_bansos;
              $frekuensiMap[$key] = ($frekuensiMap[$key] ?? 0) + 1;
            }
          @endphp

          @forelse($penerima as $idx => $p)
          @php
            $jenis = strtoupper($p->jenis_bansos);
            $badgeClass = match($jenis) {
              'PKH'  => 'badge-orange',
              'BPNT' => 'badge-blue',
              'BPJS' => 'badge-green',
              'KIP'  => 'badge-purple',
              default => 'badge-gray',
            };
            $tahun = $p->tahun_bansos ?? date('Y');
            $frekKey = $p->id_penduduk . '_' . $jenis . '_' . $tahun;
            $frekuensi = $frekuensiMap[$frekKey] ?? 1;
          @endphp
          <tr data-nama="{{ strtolower($p->nama) }}"
              data-nik="{{ $p->nik }}"
              data-jenis="{{ $jenis }}"
              data-tahun="{{ $tahun }}">
            <td class="text-center text-slate-400 text-xs">{{ $idx + 1 }}</td>
            <td>
              <div class="font-semibold text-slate-800">{{ $p->nama }}</div>
              <div class="text-xs text-slate-400">NIK: {{ $p->nik }}</div>
            </td>
            <td class="text-xs text-slate-500 font-mono">{{ $p->nik }}</td>
            <td><span class="badge {{ $badgeClass }}">{{ $jenis }}</span></td>
            <td>
              @if(!empty($p->nominal))
                <div class="font-semibold text-slate-700">Rp {{ number_format($p->nominal, 0, ',', '.') }}</div>
              @elseif(!empty($p->jenis_barang))
                <div class="text-slate-600">{{ $p->jenis_barang }}</div>
              @else
                <span class="text-slate-400">-</span>
              @endif
            </td>
            <td class="text-sm">{{ $tahun }}</td>
            <td>
              <div class="flex items-center gap-1.5">
                <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center">{{ $frekuensi }}x</span>
                <span class="text-xs text-slate-500">per tahun</span>
              </div>
            </td>
            <td>
              @php $aktif = ($p->status_bansos ?? 'Aktif') === 'Aktif'; @endphp
              <span class="badge {{ $aktif ? 'badge-green' : 'badge-gray' }}">
                {{ $aktif ? 'Aktif' : 'Tidak Aktif' }}
              </span>
            </td>
            <td>
              <div class="flex items-center gap-1">
                <button onclick="lihatRiwayat('{{ $p->id_penduduk }}', '{{ $p->nama }}')"
                        class="sk-btn sk-btn-secondary text-xs px-2 py-1">
                  <i class="fas fa-history"></i>
                </button>
                <form action="{{ route('bansos.destroy', $p->id_bansos) }}" method="POST" class="inline"
                      onsubmit="return confirm('Hapus data bantuan {{ $p->nama }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="sk-btn sk-btn-danger text-xs px-2 py-1">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-12 text-slate-400">
              <i class="fas fa-hand-holding-heart text-3xl mb-3 block text-slate-300"></i>
              Belum ada data penerima bantuan
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

{{-- ═══════════ MODAL TAMBAH ═══════════ --}}
<div id="modalTambahBansos" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-black/50" onclick="document.getElementById('modalTambahBansos').classList.add('hidden')"></div>
  <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
      <h3 class="font-bold text-slate-800 text-base">Tambah Penerima Bantuan</h3>
      <button onclick="document.getElementById('modalTambahBansos').classList.add('hidden')"
              class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center hover:bg-slate-200 transition">
        <i class="fas fa-times text-slate-500 text-sm"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('bansos.penduduk.store') }}" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2">
          <label class="sk-label">NIK Penduduk <span class="text-red-500">*</span></label>
          <input type="text" name="nik" maxlength="16" required
                 placeholder="16 digit NIK" class="sk-input">
          <p class="text-xs text-slate-400 mt-1">Pastikan NIK terdaftar di data penduduk</p>
        </div>
        <div>
          <label class="sk-label">Program Bantuan <span class="text-red-500">*</span></label>
          <select name="jenis_bansos" required class="sk-input">
            <option value="">Pilih Program</option>
            <option value="PKH">PKH - Program Keluarga Harapan</option>
            <option value="BPNT">BPNT - Bantuan Pangan Non-Tunai</option>
            <option value="BPJS">BPJS - Jaminan Kesehatan</option>
            <option value="KIP">KIP - Kartu Indonesia Pintar</option>
            <option value="BST">BST - Bantuan Sosial Tunai</option>
            <option value="BLT">BLT - Bantuan Langsung Tunai</option>
          </select>
        </div>
        <div>
          <label class="sk-label">Tahun <span class="text-red-500">*</span></label>
          <input type="number" name="tahun_bansos" value="{{ date('Y') }}"
                 min="2000" max="{{ date('Y') + 1 }}" required class="sk-input">
        </div>
        <div>
          <label class="sk-label">Nominal (Rp)</label>
          <input type="number" name="nominal" min="0" step="1000"
                 placeholder="Kosongkan jika berupa barang" class="sk-input">
        </div>
        <div>
          <label class="sk-label">Jenis Barang</label>
          <input type="text" name="jenis_barang"
                 placeholder="Misal: Beras 10kg, Minyak 2L" class="sk-input">
        </div>
        <div class="col-span-2">
          <label class="sk-label">Status</label>
          <select name="status_bansos" class="sk-input">
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
          </select>
        </div>
        <div class="col-span-2">
          <label class="sk-label">Keterangan</label>
          <textarea name="keterangan_bansos" rows="2"
                    placeholder="Catatan tambahan..." class="sk-input"></textarea>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button"
                onclick="document.getElementById('modalTambahBansos').classList.add('hidden')"
                class="sk-btn sk-btn-secondary">Batal</button>
        <button type="submit" class="sk-btn sk-btn-primary">
          <i class="fas fa-save mr-1"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ═══════════ MODAL RIWAYAT ═══════════ --}}
<div id="modalRiwayat" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-black/50" onclick="document.getElementById('modalRiwayat').classList.add('hidden')"></div>
  <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
      <div>
        <h3 class="font-bold text-slate-800 text-base">Riwayat Bantuan</h3>
        <p id="riwayatNama" class="text-xs text-slate-500"></p>
      </div>
      <button onclick="document.getElementById('modalRiwayat').classList.add('hidden')"
              class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center hover:bg-slate-200 transition">
        <i class="fas fa-times text-slate-500 text-sm"></i>
      </button>
    </div>
    <div id="riwayatContent" class="p-6 max-h-96 overflow-y-auto">
      <div class="text-center text-slate-400 py-8">Memuat riwayat...</div>
    </div>
  </div>
</div>

@push('scripts')
<script>
function filterBansos() {
  const q = document.getElementById('searchBansos').value.toLowerCase();
  const jenis = document.getElementById('filterJenis').value.toUpperCase();
  const tahun = document.getElementById('filterTahun').value;
  document.querySelectorAll('#tableBansos tbody tr[data-nama]').forEach(row => {
    const matchQ = !q || row.dataset.nama.includes(q) || row.dataset.nik.includes(q);
    const matchJ = !jenis || row.dataset.jenis === jenis;
    const matchT = !tahun || row.dataset.tahun === tahun;
    row.style.display = (matchQ && matchJ && matchT) ? '' : 'none';
  });
}

function lihatRiwayat(idPenduduk, nama) {
  document.getElementById('riwayatNama').textContent = nama;
  document.getElementById('modalRiwayat').classList.remove('hidden');

  // Filter baris yang sama dari tabel utama
  const rows = document.querySelectorAll('#tableBansos tbody tr[data-nama]');
  let html = '<table class="sk-table w-full"><thead><tr><th>Program</th><th>Tahun</th><th>Nominal/Barang</th><th>Status</th></tr></thead><tbody>';
  let found = false;

  rows.forEach(row => {
    // Cari baris dengan id_penduduk (kita pakai nama sebagai proxy)
    const cells = row.querySelectorAll('td');
    if (cells.length < 8) return;
    const namaRow = cells[1].querySelector('.font-semibold')?.textContent.trim();
    if (namaRow !== nama) return;
    found = true;
    const program = cells[3].querySelector('.badge')?.textContent.trim() || '-';
    const tahunRow = cells[5].textContent.trim();
    const nominal = cells[4].textContent.trim() || '-';
    const status = cells[7].querySelector('.badge')?.textContent.trim() || '-';
    html += `<tr><td><span class="badge badge-orange">${program}</span></td><td>${tahunRow}</td><td>${nominal}</td><td>${status}</td></tr>`;
  });

  if (!found) html += '<tr><td colspan="4" class="text-center py-6 text-slate-400">Tidak ada riwayat</td></tr>';
  html += '</tbody></table>';
  document.getElementById('riwayatContent').innerHTML = html;
}
</script>
@endpush
