{{-- Profil Desa — dirender sebagai partial dalam dashboard --}}
<div id="profilDesa" class="menu-content hidden">

  {{-- Flash --}}
  @if(session('success'))
  <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700 flex items-center gap-2">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
  </div>
  @endif

  <div class="flex items-center justify-between mb-6">
    <div>
      <h2 class="text-xl font-bold text-slate-800">Profil & Identitas Desa</h2>
      <p class="text-sm text-slate-500 mt-0.5">Data digunakan pada kop surat dan dokumen resmi</p>
    </div>
  </div>

  <form action="{{ route('profil.desa.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      {{-- Kolom kiri — Logo --}}
      <div class="lg:col-span-1">
        <div class="sk-card p-5">
          <h3 class="font-semibold text-slate-700 mb-4">Logo / Lambang Daerah</h3>

          {{-- Preview logo saat ini --}}
          <div class="flex justify-center mb-4">
            @if(!empty($profil?->logo_path) && file_exists(public_path($profil->logo_path)))
              <img src="{{ asset($profil->logo_path) }}?v={{ time() }}"
                   alt="Logo Desa" class="w-24 h-24 object-contain border rounded-full p-1 shadow">
            @else
              <div class="w-24 h-24 rounded-full border-2 border-dashed border-slate-300 flex flex-col items-center justify-center text-slate-400 text-xs text-center">
                <i class="fas fa-image text-2xl mb-1"></i>
                Belum ada logo
              </div>
            @endif
          </div>

          <label class="sk-label">Upload Logo / Lambang Kabupaten</label>
          <input type="file" name="logo" accept="image/png,image/jpeg"
                 class="sk-input text-sm" onchange="previewLogo(this)">
          <p class="text-xs text-slate-400 mt-1">PNG/JPG, maks 2MB. Disarankan 200×200px.</p>

          <div class="mt-4 p-3 bg-blue-50 border border-blue-100 rounded-lg text-xs text-blue-700">
            <i class="fas fa-info-circle mr-1"></i>
            Logo ini akan tampil di <strong>kop surat PDF</strong> semua naskah dinas.
            Gunakan <strong>lambang Kabupaten {{ $profil?->kabupaten ?? 'Malang' }}</strong> sesuai ketentuan Permendagri.
          </div>
        </div>
      </div>

      {{-- Kolom kanan — Data Desa --}}
      <div class="lg:col-span-2 space-y-5">

        {{-- Identitas Desa --}}
        <div class="sk-card p-5">
          <h3 class="font-semibold text-slate-700 mb-4">Identitas Desa</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
              <label class="sk-label">Nama Desa <span class="text-red-500">*</span></label>
              <input type="text" name="nama_desa" required
                     value="{{ old('nama_desa', $profil?->nama_desa) }}"
                     placeholder="Bangunrejo" class="sk-input">
            </div>
            <div class="md:col-span-2">
              <label class="sk-label">Alamat Kantor Desa</label>
              <input type="text" name="alamat"
                     value="{{ old('alamat', $profil?->alamat) }}"
                     placeholder="Jl. Raya Bangunrejo No. 1" class="sk-input">
            </div>
            <div>
              <label class="sk-label">Kecamatan</label>
              <input type="text" name="kecamatan"
                     value="{{ old('kecamatan', $profil?->kecamatan) }}"
                     placeholder="Lawang" class="sk-input">
            </div>
            <div>
              <label class="sk-label">Kabupaten / Kota</label>
              <input type="text" name="kabupaten"
                     value="{{ old('kabupaten', $profil?->kabupaten) }}"
                     placeholder="Malang" class="sk-input">
            </div>
            <div>
              <label class="sk-label">Provinsi</label>
              <input type="text" name="provinsi"
                     value="{{ old('provinsi', $profil?->provinsi) }}"
                     placeholder="Jawa Timur" class="sk-input">
            </div>
            <div>
              <label class="sk-label">Kode Pos</label>
              <input type="text" name="kode_pos"
                     value="{{ old('kode_pos', $profil?->kode_pos) }}"
                     placeholder="65215" class="sk-input" maxlength="10">
            </div>
            <div>
              <label class="sk-label">Nomor Telepon</label>
              <input type="text" name="telepon"
                     value="{{ old('telepon', $profil?->telepon) }}"
                     placeholder="(0341) xxxxxx" class="sk-input">
            </div>
            <div>
              <label class="sk-label">Email</label>
              <input type="email" name="email"
                     value="{{ old('email', $profil?->email) }}"
                     placeholder="desa@example.go.id" class="sk-input">
            </div>
            <div class="md:col-span-2">
              <label class="sk-label">Website</label>
              <input type="text" name="website"
                     value="{{ old('website', $profil?->website) }}"
                     placeholder="https://desa-bangunrejo.go.id" class="sk-input">
            </div>
          </div>
        </div>

        {{-- Kepala Desa --}}
        <div class="sk-card p-5">
          <h3 class="font-semibold text-slate-700 mb-4">Kepala Desa / Pejabat Default</h3>
          <p class="text-xs text-slate-400 mb-3">Digunakan sebagai penandatangan default surat jika tidak diisi manual.</p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
              <label class="sk-label">Nama Kepala Desa</label>
              <input type="text" name="kepala_desa"
                     value="{{ old('kepala_desa', $profil?->kepala_desa) }}"
                     placeholder="Nama lengkap" class="sk-input">
            </div>
            <div>
              <label class="sk-label">Jabatan</label>
              <input type="text" name="jabatan_kepala_desa"
                     value="{{ old('jabatan_kepala_desa', $profil?->jabatan_kepala_desa) }}"
                     placeholder="Kepala Desa Bangunrejo" class="sk-input">
            </div>
            <div>
              <label class="sk-label">NIP / NIK (jika ada)</label>
              <input type="text" name="nip_kepala_desa"
                     value="{{ old('nip_kepala_desa', $profil?->nip_kepala_desa) }}"
                     placeholder="19xxxxxx xxxxxx x xxx" class="sk-input">
            </div>
          </div>
        </div>

        {{-- Visi Misi --}}
        <div class="sk-card p-5">
          <h3 class="font-semibold text-slate-700 mb-4">Visi &amp; Misi</h3>
          <div class="space-y-4">
            <div>
              <label class="sk-label">Visi</label>
              <textarea name="visi" rows="2" class="sk-input resize-none"
                        placeholder="Visi Desa Bangunrejo">{{ old('visi', $profil?->visi) }}</textarea>
            </div>
            <div>
              <label class="sk-label">Misi</label>
              <textarea name="misi" rows="4" class="sk-input resize-none"
                        placeholder="Misi Desa Bangunrejo (satu baris per poin)">{{ old('misi', $profil?->misi) }}</textarea>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="flex justify-end mt-6 pt-4 border-t border-slate-100">
      <button type="submit" class="sk-btn sk-btn-primary">
        <i class="fas fa-save mr-1.5"></i> Simpan Perubahan
      </button>
    </div>
  </form>

</div>

@push('scripts')
<script>
function previewLogo(input) {
  if (!input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => {
    const img = input.closest('.sk-card').querySelector('img, .w-24');
    if (img && img.tagName === 'IMG') {
      img.src = e.target.result;
    } else if (img) {
      const newImg = document.createElement('img');
      newImg.src = e.target.result;
      newImg.className = 'w-24 h-24 object-contain border rounded-full p-1 shadow';
      newImg.alt = 'Preview';
      img.replaceWith(newImg);
    }
  };
  reader.readAsDataURL(input.files[0]);
}
</script>
@endpush
