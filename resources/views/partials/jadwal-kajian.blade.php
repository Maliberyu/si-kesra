<div id="kajian" class="menu-content hidden">
  <h2 class="text-2xl font-bold mb-6 text-gray-800">Dokumentasi Kajian Bulanan</h2>

  <!-- Form Input -->
  <div class="bg-white p-5 rounded-lg shadow mb-6">
    <h3 class="text-lg font-semibold mb-3 text-purple-700">Tambah Data Kajian</h3>
    <form action="{{ route('kajian.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
       
        
        <!-- Di dalam form kajian -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
  <input type="text" name="tema" placeholder="Tema/Judul Kajian" class="border px-3 py-2 rounded" required>
  <input type="date" name="tanggal" class="border px-3 py-2 rounded" required>
  <input type="text" name="pemateri" placeholder="Nama Pemateri" class="border px-3 py-2 rounded">
  <textarea name="alamat_pemateri" placeholder="Alamat Pemateri" class="border px-3 py-2 rounded" rows="2"></textarea>

  <!-- Dropdown Alamat Pemateri -->
 

  <input type="text" name="lokasi" placeholder="Tempat Pengajian" class="border px-3 py-2 rounded">

  <!-- Dropdown Alamat Lokasi -->
  <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Tempat Pengajian</label>
    <select name="id_alamat_lokasi" class="w-full border px-3 py-2 rounded">
      <option value="">-- Pilih Alamat --</option>
      @foreach($daftarAlamat as $alamat)
        <option value="{{ $alamat->id_alamat }}">
          {{ $alamat->alamat_lengkap }}, 
          RT{{ $alamat->rt }}/RW{{ $alamat->rw }}, {{ $alamat->dusun }}
        </option>
      @endforeach
    </select>
  </div>
</div>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Daftar Hadir (pisahkan dengan koma)</label>
        <textarea name="daftar_hadir_input" placeholder="Ahmad, Budi, Siti" class="w-full border px-3 py-2 rounded" rows="2"></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Poto Dokumentasi</label>
        <input type="file" name="dokumentasi" accept="image/*" class="w-full border px-3 py-2 rounded">
      </div>

      <button type="submit" class="bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-800 transition">
        Simpan Kajian
      </button>
    </form>
  </div>

  <!-- Daftar Kajian -->
  <div class="bg-white p-5 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4 text-purple-700">Daftar Kajian Terdokumentasi</h3>

    @if(isset($kajianList) && $kajianList->count() > 0)
      <div class="space-y-5">
        @foreach($kajianList as $kajian)
          <div class="border-l-4 border-purple-500 pl-4 pb-3">
            <div class="flex flex-wrap justify-between items-start gap-2 mb-2">
              <strong class="text-gray-800">{{ $kajian->tema }}</strong>
              <span class="text-sm bg-purple-100 text-purple-800 px-2 py-1 rounded">
                {{ \Carbon\Carbon::parse($kajian->tanggal)->format('d M Y') }}
              </span>
            </div>

            <p><small>Pemateri:</small> {{ $kajian->pemateri ?: '-' }}</p>
            @if($kajian->alamat_pemateri)
              <p class="text-xs text-gray-600">📍 {{ $kajian->alamat_pemateri }}</p>
            @endif

            <p class="mt-1"><small>Lokasi:</small> {{ $kajian->lokasi ?: '-' }}</p>
            @if($kajian->alamat_lokasi)
              <p class="text-xs text-gray-600">📍 {{ $kajian->alamat_lokasi }}</p>
            @endif

            @if($kajian->daftar_hadir)
              <div class="mt-2">
                <small class="font-medium">Daftar Hadir:</small>
                <ul class="list-disc list-inside text-sm mt-1">
                  @foreach(json_decode($kajian->daftar_hadir, true) as $nama)
                    <li>{{ $nama }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            @if($kajian->dokumentasi_path)
              <div class="mt-2">
                <small class="font-medium">Poto:</small><br>
                <img src="{{ asset($kajian->dokumentasi_path) }}" 
                     alt="Poto kajian" 
                     class="mt-1 max-w-[200px] rounded border shadow-sm">
              </div>
            @endif
          </div>
        @endforeach
      </div>
    @else
      <p class="text-gray-500 italic">Belum ada data kajian.</p>
    @endif
  </div>
</div>