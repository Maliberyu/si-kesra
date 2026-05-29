<div id="dataPenduduk" class="menu-content hidden">
  <h2 class="text-2xl font-bold mb-6">Data Penduduk</h2>

  <!-- Daftar Penduduk -->
  <div class="bg-white p-6 rounded-xl shadow mb-10">
    <h3 class="text-lg font-semibold mb-4 text-gray-700">Daftar Penduduk</h3>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 text-center">No</th>
            <th class="px-4 py-2">Nama Lengkap</th>
            <th class="px-4 py-2">NIK</th>
            <th class="px-4 py-2">Dusun</th>
            <th class="px-4 py-2 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendudukList as $p)
            <tr class="border-b hover:bg-gray-50">
              <td class="px-4 py-2 text-center">{{ $loop->iteration }}</td>
              <td class="px-4 py-2 font-medium">{{ $p->nama_lengkap }}</td>
              <td class="px-4 py-2">{{ $p->nik }}</td>
              <td class="px-4 py-2">{{ $p->dusun ?? '-' }}</td>
              <td class="px-4 py-2 text-center">
                <a href="{{ route('penduduk.detail', $p->id_penduduk) }}" class="text-blue-600 hover:underline font-medium">Detail</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-4 py-2 text-center text-gray-500 py-8">Belum ada data penduduk</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Anggota Keluarga -->
  <div class="mt-12">
    <h4 class="text-xl font-bold text-gray-800 mb-6 border-b-2 border-orange-600 pb-2 inline-block">
      Anggota Keluarga (No. KK: {{ $penduduk->no_kk ?? '-' }})
    </h4>
    @if(($anggotaKeluarga ?? collect())->count() > 1)
      <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-orange-100">
              <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Nama Lengkap</th>
                <th class="px-4 py-3 text-left">NIK</th>
                <th class="px-4 py-3 text-left">Jenis Kelamin</th>
                <th class="px-4 py-3 text-left">Hubungan dalam KK</th>
                <th class="px-4 py-3 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($anggotaKeluarga as $index => $anggota)
                <tr class="border-b hover:bg-white {{ $anggota->id_penduduk == $penduduk->id_penduduk ? 'bg-yellow-100 font-bold' : '' }}">
                  <td class="px-4 py-3">{{ $loop->iteration }}</td>
                  <td class="px-4 py-3">{{ $anggota->nama_lengkap }}</td>
                  <td class="px-4 py-3">{{ $anggota->nik }}</td>
                  <td class="px-4 py-3">{{ $anggota->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                  <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                      {{ ($anggota->status_dalam_keluarga == 'Kepala Keluarga' ? 'bg-blue-200 text-blue-800' :
                         ($anggota->status_dalam_keluarga == 'Istri' ? 'bg-pink-200 text-pink-800' :
                         ($anggota->status_dalam_keluarga == 'Anak' ? 'bg-green-200 text-green-800' :
                         'bg-gray-200 text-gray-800'))) }}">
                      {{ $anggota->status_dalam_keluarga ?? $anggota->hubungan_dengan_kk ?? '-' }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-center">
                    @if($anggota->id_penduduk != $penduduk->id_penduduk)
                      <a href="{{ route('penduduk.detail', $anggota->id_penduduk) }}" class="text-blue-600 hover:underline text-sm">Lihat Detail</a>
                    @else
                      <span class="text-gray-500 text-sm">(Sedang dilihat)</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @else
      <p class="text-gray-600 italic">Tidak ada anggota keluarga lain dengan No. KK ini.</p>
    @endif
  </div>

  <!-- Detail Penduduk -->
  @if($penduduk ?? false)
    <div class="bg-white p-6 rounded-xl shadow">
      <div class="flex justify-between items-start mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Detail Penduduk: {{ $penduduk->nama_lengkap }}</h3>
        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-800 underline text-sm">← Kembali ke atas</a>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="space-y-4">
          <h4 class="font-semibold text-lg text-gray-700 border-b pb-2">Identitas</h4>
          <p><strong>NIK:</strong> {{ $penduduk->nik }}</p>
          <p><strong>No. KK:</strong> {{ $penduduk->no_kk ?? '-' }}</p>
          <p><strong>Jenis Kelamin:</strong> {{ $penduduk->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
          <p><strong>Tempat Lahir:</strong> {{ $penduduk->tempat_lahir ?? '-' }}</p>
          <p><strong>Tanggal Lahir:</strong> {{ $penduduk->tanggal_lahir ? \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d F Y') : '-' }}</p>
          <p><strong>Agama:</strong> {{ $penduduk->agama ?? '-' }}</p>
          <p><strong>Golongan Darah:</strong> {{ $penduduk->golongan_darah ?? '-' }}</p>
          <p><strong>Status Hidup:</strong> {{ $penduduk->status_hidup ?? '-' }}</p>
          <p><strong>Status Perkawinan:</strong> {{ $penduduk->status_perkawinan ?? '-' }}</p>
        </div>
        <div class="space-y-4">
          <h4 class="font-semibold text-lg text-gray-700 border-b pb-2">Alamat</h4>
          <p><strong>Alamat Lengkap:</strong> {{ $penduduk->alamat_lengkap ?? '-' }}</p>
          <p><strong>Dusun:</strong> {{ $penduduk->dusun ?? '-' }}</p>
          <p><strong>RT / RW:</strong> {{ $penduduk->rt ?? '-' }} / {{ $penduduk->rw ?? '-' }}</p>
          <p><strong>Desa/Kelurahan:</strong> {{ $penduduk->desa_kelurahan ?? '-' }}</p>
          <p><strong>Kecamatan:</strong> {{ $penduduk->kecamatan ?? '-' }}</p>
          <p><strong>Kabupaten/Kota:</strong> {{ $penduduk->kabupaten_kota ?? '-' }}</p>
          <p><strong>Provinsi:</strong> {{ $penduduk->provinsi ?? '-' }}</p>
          <p><strong>Kode Pos:</strong> {{ $penduduk->kode_pos ?? '-' }}</p>
        </div>
        <div class="space-y-4">
          <h4 class="font-semibold text-lg text-gray-700 border-b pb-2">Lainnya</h4>
          <p><strong>Pendidikan Terakhir:</strong> {{ $penduduk->pendidikan_terakhir ?? '-' }}</p>
          <p><strong>Pekerjaan:</strong> {{ $penduduk->pekerjaan ?? '-' }}</p>
          <p><strong>Penghasilan/Bulan:</strong> {{ $penduduk->penghasilan_per_bulan ? 'Rp ' . number_format($penduduk->penghasilan_per_bulan, 0, ',', '.') : '-' }}</p>
          <p><strong>Disabilitas:</strong> {{ $penduduk->disabilitas == 'Ya' ? 'Ya (' . ($penduduk->jenis_disabilitas ?? '-') . ')' : 'Tidak' }}</p>
          <p><strong>Status Rumah:</strong> {{ $penduduk->status_rumah ?? '-' }}</p>
          <p><strong>Bansos </strong> {{ $penduduk->daftar_bansos ?? '-' }}</p>
          <p><strong>Kategori Usia:</strong> {{ $penduduk->kategori_usia ?? '-' }}</p>
        </div>
        <div class="space-y-4">
          <h4 class="font-semibold text-lg text-gray-700 border-b pb-2">Lainnya</h4>
          <p><strong>MCK:</strong> {{ $penduduk->kepemilikan_wc ?? '-' }}</p>
          <p><strong>jenis Lantai:</strong> {{ $penduduk->jenis_lantai ?? '-' }}</p>
          <p><strong>jenis Dinding:</strong> {{ $penduduk->jenis_dinding ?? '-' }}</p>
          <p><strong>Sumber Air:</strong> {{ $penduduk->sumber_air ?? '-' }}</p>
          <p><strong>Sumber Listrik:</strong> {{ $penduduk->sumber_listrik ?? '-' }}</p>
          <p><strong>Jumlah Penghuni Rumah:</strong> {{ $penduduk->jumlah_penghuni_rumah ?? '-' }}</p>
          <p><strong>Luas Lantai:</strong> {{ $penduduk->luas_lantai  ?? '-' }}</p>
          <p><strong>Tempat Pembuangan Akhir Tinja (TPAT) :</strong> {{ $penduduk->tempat_pembuangan_akhir_tinja  ?? '-' }}</p>
        </div>
      </div>
    </div>
  @endif
</div>