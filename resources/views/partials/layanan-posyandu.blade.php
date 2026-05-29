{{-- resources/views/partials/layanan-posyandu.blade.php --}}
<div id="posyandu" class="menu-content hidden">
  <h2 class="text-2xl font-bold mb-6">Layanan Posyandu</h2>

  @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
      <ul class="list-disc pl-5">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
    <h3 class="text-lg font-semibold mb-5 text-gray-800">Tambah Kegiatan Posyandu</h3>
    <form action="{{ route('posyandu.store') }}" method="POST">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Posyandu</label>
          <select name="nama_posyandu" required class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-green-600">
            <option value="">Pilih Posyandu</option>
            @php
              $daftarPosyandu = ['GAGAK 1','GAGAK 2','GAGAK 3','GAGAK 4','GAGAK 5'];
            @endphp
            @foreach($daftarPosyandu as $p)
              <option value="{{ $p }}" {{ old('nama_posyandu') == $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kegiatan</label>
          <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" required placeholder="Imunisasi, Timbang Balita, dll"
            class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-green-600">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kegiatan</label>
          <input type="date" name="tanggal" value="{{ old('tanggal') }}" required
            class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-green-600">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Target Kehadiran</label>
          <input type="number" name="target_kehadiran" value="{{ old('target_kehadiran', 0) }}" min="0"
            class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-green-600">
        </div>
        <div class="lg:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi (Opsional)</label>
          <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Balai Desa, Rumah Kader, dll"
            class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-green-600">
        </div>
      </div>
      <div class="mt-6 text-right">
        <button type="submit" class="bg-green-900 hover:bg-green-800 text-white font-medium py-3 px-8 rounded-lg transition">
          Simpan Kegiatan
        </button>
      </div>
    </form>
  </div>

  <div class="space-y-10">
    @forelse($kegiatanList as $keg)
      <div class="mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
          Kegiatan: {{ $keg->nama_kegiatan }} ({{ \Carbon\Carbon::parse($keg->tanggal)->format('d M Y') }})
        </h3>

        <div class="bg-white p-6 rounded-lg shadow mb-6">
          <h4 class="text-lg font-semibold mb-4">Tambah Ibu Peserta</h4>
          <form method="POST" action="{{ route('peserta.posyandu.store') }}">
            @csrf
            <input type="hidden" name="posyandu_id" value="{{ $keg->id }}">
            <div class="mb-4">
              <label>Ibu</label>
              <select name="id_ibu" class="w-full p-2 border rounded" required>
                <option value="">Pilih Ibu</option>
                @foreach($pendudukIbu as $ibu)
                  <option value="{{ $ibu->id_penduduk }}">
                    {{ $ibu->nama_lengkap }} (NIK: {{ $ibu->nik }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="mb-4">
              <label>
                <input type="checkbox" name="hadir" value="1"> Hadir
              </label>
            </div>
            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded">
              Simpan Ibu
            </button>
          </form>
        </div>

        @php
          $pesertaList = \DB::table('peserta_posyandu')
            ->where('posyandu_id', $keg->id)
            ->get();
        @endphp

        @if($pesertaList->isEmpty())
          <p class="text-center text-gray-500 py-8 italic">
            Belum ada peserta terdaftar untuk kegiatan ini. Gunakan form di atas untuk tambah ibu pertama.
          </p>
        @else
          @foreach($pesertaList as $peserta)
            @php
              $anakList = \DB::table('anak_posyandu')
                ->where('peserta_id', $peserta->id)
                ->get();
            @endphp

            <div class="border rounded-lg p-6 mb-6 bg-gradient-to-r from-indigo-50 to-purple-50">
              <div class="flex justify-between items-center mb-4">
                <div>
                  <p class="text-xl font-bold">{{ $peserta->nama_ibu }}</p>
                  <span class="px-4 py-1 rounded-full text-sm font-medium {{ $peserta->hadir ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $peserta->hadir ? 'Hadir' : 'Tidak Hadir' }}
                  </span>
                </div>
                <form action="{{ route('peserta.posyandu.destroy', $peserta->id) }}" method="POST" class="inline">
                  @csrf @method('DELETE')
                  <button type="submit" onclick="return confirm('Hapus {{ $peserta->nama_ibu }} dan semua anaknya?')" class="text-red-600 hover:text-red-800 text-sm">
                    Hapus Ibu
                  </button>
                </form>
              </div>

              <div class="mt-4">
                <button type="button"
                  class="text-sm bg-purple-100 text-purple-700 px-3 py-1 rounded hover:bg-purple-200"
                  onclick="toggleAnakForm({{ $peserta->id }})">
                  + Tambah Anak
                </button>
                <div id="anak-form-{{ $peserta->id }}" class="hidden mt-3 p-4 border border-purple-200 rounded-lg bg-white">
                  <form method="POST" action="{{ route('anak.posyandu.store') }}">
                    @csrf
                    <input type="hidden" name="peserta_id" value="{{ $peserta->id }}">
                    @php
                      $ibuData = \DB::table('penduduk')->where('id_penduduk', $peserta->id_ibu)->first();
                      $no_kk_ibu = $ibuData?->no_kk;
                      $daftarAnak = ($no_kk_ibu && isset($anakPerKK[$no_kk_ibu]))
                        ? $anakPerKK[$no_kk_ibu]
                        : collect();
                    @endphp
                    <div class="mb-3">
                      <label class="block text-sm font-medium mb-1">Pilih Anak dari KK yang Sama</label>
                      <select name="id_anak" class="w-full p-2 border rounded" required>
                        <option value="">-- Pilih Anak --</option>
                        @foreach($daftarAnak as $anak)
                          <option value="{{ $anak->id_penduduk }}">
                            {{ $anak->nama_lengkap }} (NIK: {{ $anak->nik }})
                          </option>
                        @endforeach
                      </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                      <input type="number" name="usia_bulan" placeholder="Usia (bulan)" min="0" max="60" required class="p-2 border rounded">
                      <input type="number" step="0.1" name="tinggi_badan" placeholder="Tinggi (cm)" class="p-2 border rounded">
                      <input type="number" step="0.1" name="berat_badan" placeholder="Berat (kg)" class="p-2 border rounded">
                    </div>
                    <div class="flex gap-2">
                      <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                        Simpan Anak
                      </button>
                      <button type="button"
                        class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm"
                        onclick="toggleAnakForm({{ $peserta->id }})">
                        Batal
                      </button>
                    </div>
                  </form>
                </div>
              </div>

              @if($anakList->isNotEmpty())
                <div class="overflow-x-auto rounded-lg shadow-md">
                  <table class="w-full text-sm border border-gray-200">
                    <thead class="bg-purple-100 text-purple-800">
                      <tr>
                        <th class="px-4 py-3 text-left font-semibold">No</th>
                        <th class="px-4 py-3 text-left font-semibold">Nama Anak</th>
                        <th class="px-4 py-3 text-center font-semibold">JK</th>
                        <th class="px-4 py-3 text-left font-semibold">Usia</th>
                        <th class="px-4 py-3 text-left font-semibold">BB</th>
                        <th class="px-4 py-3 text-left font-semibold">TB</th>
                        <th class="px-4 py-3 text-center font-semibold">Status Gizi</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                      </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                      @foreach($anakList as $idx => $anak)
                        <tr class="hover:bg-gray-50 transition">
                          <td class="px-4 py-3">{{ $idx + 1 }}</td>
                          <td class="px-4 py-3 font-medium">{{ $anak->nama_anak }}</td>
                          <td class="px-4 py-3 text-center">
                            @if($anak->jenis_kelamin == 'L')
                              <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-700 rounded-full font-bold text-xs">♂</span>
                            @elseif($anak->jenis_kelamin == 'P')
                              <span class="inline-flex items-center justify-center w-8 h-8 bg-pink-100 text-pink-700 rounded-full font-bold text-xs">♀</span>
                            @else
                              <span class="text-gray-400 text-xs">-</span>
                            @endif
                          </td>
                          <td class="px-4 py-3">{{ $anak->usia_bulan }} bln</td>
                          <td class="px-4 py-3">{{ $anak->berat_badan ? number_format($anak->berat_badan, 1) . ' kg' : '-' }}</td>
                          <td class="px-4 py-3">{{ $anak->tinggi_badan ? number_format($anak->tinggi_badan, 1) . ' cm' : '-' }}</td>
                          <td class="px-4 py-3 text-center">
                            @php
                              $statusData = [
                                'NORMAL'   => ['text' => 'Normal',          'class' => 'bg-green-100 text-green-800'],
                                'RESIKO'   => ['text' => 'Risiko Stunting', 'class' => 'bg-yellow-100 text-yellow-800'],
                                'STUNTING' => ['text' => 'Stunting',        'class' => 'bg-orange-100 text-orange-800'],
                                'BERAT'    => ['text' => 'Stunting Berat',  'class' => 'bg-red-100 text-red-900'],
                              ];
                              $current = $statusData[$anak->status_gizi] ?? ['text' => 'Tidak Diketahui', 'class' => 'bg-gray-100 text-gray-700'];
                            @endphp
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold {{ $current['class'] }}">
                              {{ $current['text'] }}
                            </span>
                          </td>
                          <td class="px-4 py-3 text-center">
                            <form action="{{ route('anak.posyandu.destroy', $anak->id) }}" method="POST" class="inline">
                              @csrf @method('DELETE')
                              <button type="submit" onclick="return confirm('Yakin hapus data anak {{ $anak->nama_anak }}?')" class="text-red-600 hover:text-red-800 font-medium text-xs transition">
                                Hapus
                              </button>
                            </form>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="text-center py-10 bg-gray-50 rounded-lg">
                  <p class="text-gray-500 italic">Belum ada data anak untuk ibu ini.</p>
                  <p class="text-gray-400 text-sm mt-2">Tambahkan data anak pertama menggunakan form di atas.</p>
                </div>
              @endif
            </div>
          @endforeach
        @endif
      </div>
    @empty
      <div class="text-center py-12 text-gray-500">
        <p class="text-xl">Belum ada kegiatan posyandu tercatat.</p>
        <p class="mt-2">Tambahkan kegiatan pertama di form atas!</p>
      </div>
    @endforelse
  </div>
</div>