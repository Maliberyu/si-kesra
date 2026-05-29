<div id="petaWilayah" class="menu-content hidden">
  <h2 class="text-2xl font-bold mb-6 text-gray-800">Peta Wilayah Desa</h2>

  @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
      <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <!-- Form tambah wilayah -->
<div class="bg-white p-6 rounded-xl shadow-lg mb-6">
  <h3 class="text-lg font-semibold mb-4 text-gray-700">Tambah Lokasi Wilayah</h3>
  <form action="{{ route('peta.wilayah.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    <input type="text" name="nama_wilayah" required placeholder="Nama Wilayah (contoh: Dusun Gagak 1)" value="{{ old('nama_wilayah') }}" class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    
    <select name="jenis_wilayah" required class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <option value="" disabled selected>Pilih Jenis Wilayah</option>
      <option value="DUSUN" {{ old('jenis_wilayah') == 'DUSUN' ? 'selected' : '' }}>Dusun</option>
      <option value="POSYANDU" {{ old('jenis_wilayah') == 'POSYANDU' ? 'selected' : '' }}>Posyandu</option>
      <option value="RW" {{ old('jenis_wilayah') == 'RW' ? 'selected' : '' }}>RW</option>
      <option value="RT" {{ old('jenis_wilayah') == 'RT' ? 'selected' : '' }}>RT</option>
      <option value="LAINNYA" {{ old('jenis_wilayah') == 'LAINNYA' ? 'selected' : '' }}>Lainnya</option>
    </select>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700 mb-2">Foto Wilayah (Opsional)</label>
      <input type="file" name="poto" accept="image/*" class="border border-gray-300 px-4 py-2 rounded-lg w-full">
      <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks: 2MB</p>
    </div>
    <input type="number" step="0.00000001" name="latitude" id="input-latitude" required placeholder="Latitude" value="{{ old('latitude') }}" class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    <input type="number" step="0.00000001" name="longitude" id="input-longitude" required placeholder="Longitude" value="{{ old('longitude') }}" class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    <!-- ✅ TOMBOL LOKASI SAAT INI -->
        <div class="md:col-span-2 flex items-center gap-2">
        <button type="button" 
                onclick="getCurrentLocation()"
                class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-medium transition shadow">
             Ambil Lokasi Saat Ini
        </button>
        <span id="location-status" class="text-xs text-gray-500"></span>
        </div>
    <!-- <input type="number" step="0.00000001" name="latitude" required placeholder="Latitude" value="{{ old('latitude') }}" class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    <input type="number" step="0.00000001" name="longitude" required placeholder="Longitude" value="{{ old('longitude') }}" class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
     -->
    <textarea name="deskripsi" placeholder="Deskripsi" rows="3" class="md:col-span-2 border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi') }}</textarea>
    
    <input type="number" name="jumlah_penduduk" placeholder="Jumlah Penduduk/KK" class="border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    
    <div class="md:col-span-2 flex justify-end space-x-3">
      <button type="reset" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Reset</button>
      <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Simpan Wilayah</button>
    </div>
  </form>
</div>

  <!-- Tabel wilayah -->
  @if($petaWilayah->count() > 0)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-700">Daftar Wilayah Tercatat ({{ $petaWilayah->count() }})</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100 text-gray-700">
            <tr>
              <th class="px-4 py-3 text-left font-semibold">Nama Wilayah</th>
              <th class="px-4 py-3 text-left font-semibold">Jenis</th>
              <th class="px-4 py-3 text-center font-semibold">Koordinat</th>
              <th class="px-4 py-3 text-left font-semibold">Jumlah Penduduk</th>
              <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
              <th class="px-4 py-3 text-center font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @foreach($petaWilayah as $wilayah)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3 font-medium">{{ $wilayah->nama_wilayah }}</td>
                <td class="px-4 py-3"><span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">{{ $wilayah->jenis_wilayah ?? 'Tidak Diketahui' }}</span></td>
                <td class="px-4 py-3 text-center text-xs">{{ $wilayah->latitude ?? '-' }}, {{ $wilayah->longitude ?? '-' }}</td>
                <td class="px-4 py-3">{{ $wilayah->jumlah_penduduk ?? '-' }}</td>
                <td class="px-4 py-3 text-gray-600 max-w-xs truncate" title="{{ $wilayah->deskripsi }}">{{ Str::limit($wilayah->deskripsi ?? '-', 50) }}</td>
                <td class="px-4 py-3 text-center space-x-2">
                  <button onclick="editWilayah({{ $wilayah->id }})" class="text-blue-600 hover:text-blue-800 text-xs font-medium transition">Edit</button>
                  <form action="{{ route('peta.wilayah.destroy', $wilayah->id) }}" method="POST" class="inline">@csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus {{ $wilayah->nama_wilayah }}?')" class="text-red-600 hover:text-red-800 text-xs font-medium transition">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @else
    <div class="text-center py-12 bg-gray-50 rounded-xl">
      <p class="text-gray-500 text-lg">Belum ada data wilayah tercatat.</p>
      <p class="text-gray-400 text-sm mt-2">Tambahkan wilayah pertama menggunakan form di atas!</p>
    </div>
  @endif

  <!-- Peta interaktif -->
  <div class="mt-6 p-6 bg-white rounded-xl shadow-lg">
    <h3 class="text-lg font-semibold mb-4 text-gray-700">Peta Interaktif Wilayah Desa</h3>
    <div id="mapPeta" class="h-[600px] w-full rounded-lg shadow-inner"></div>
  </div>
</div>