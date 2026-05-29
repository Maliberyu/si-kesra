<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Dusun;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\JenisNaskah;
use Illuminate\Support\Str;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Halaman dashboard utama
     */
    public function index()
    {
        // === DATA DUSUN ===
        $totalDusun = DB::table('alamat_penduduk')
            ->whereNotNull('dusun')
            ->where('dusun', '!=', '')
            ->distinct('dusun')
            ->count('dusun');

        $totalKK = DB::table('penduduk')
            ->whereNotNull('no_kk')
            ->where('no_kk', '!=', '')
            ->distinct('no_kk')
            ->count('no_kk');

        $rataKK = $totalDusun > 0 ? round($totalKK / $totalDusun, 2) : 0;

        // === DATA PENERIMA BANTUAN ===
        $totalPenerima = DB::table('bansos_penduduk')->where('status_bansos', 'Aktif')->count();
        $pkhCount = DB::table('bansos_penduduk')->where('status_bansos', 'Aktif')->whereRaw('LOWER(jenis_bansos) = ?', ['pkh'])->count();
        $bpntCount = DB::table('bansos_penduduk')->where('status_bansos', 'Aktif')->whereRaw('LOWER(jenis_bansos) = ?', ['bpnt'])->count();
        $bpjsCount = DB::table('bansos_penduduk')->where('status_bansos', 'Aktif')->whereRaw('LOWER(jenis_bansos) = ?', ['bpjs'])->count();
        $kipCount = DB::table('bansos_penduduk')->where('status_bansos', 'Aktif')->whereRaw('LOWER(jenis_bansos) = ?', ['kip'])->count();

        // === DROPDOWN IBU & ANAK ===
        $pendudukIbu = DB::table('penduduk')
            ->where('jenis_kelamin', 'P')
            ->where('status_hidup', 'Hidup')
            ->where('status_data', 'Aktif')
            ->select('id_penduduk', 'nama_lengkap', 'nik', 'no_kk')
            ->orderBy('nama_lengkap')
            ->get();

        $pendudukAnak = DB::table('penduduk')
            ->where('status_hidup', 'Hidup')
            ->where('status_data', 'Aktif')
            ->whereDate('tanggal_lahir', '>=', now()->subYears(5))
            ->orderBy('nama_lengkap')
            ->get();

        // === TABEL PENERIMA BANTUAN ===
        $penerimaBantuan = DB::table('bansos_penduduk')
            ->join('penduduk', 'bansos_penduduk.id_penduduk', '=', 'penduduk.id_penduduk')
            ->select(
                'bansos_penduduk.id_bansos',
                'penduduk.nik',
                'penduduk.nama_lengkap as nama',
                'bansos_penduduk.jenis_bansos as jenis'
            )
            ->orderBy('bansos_penduduk.id_bansos', 'desc')
            ->get();

        // === DATA POSYANDU ===
        $totalKegiatanPosyandu = DB::table('posyandu')->count();
        $kegiatanBulanIni = DB::table('posyandu')
            ->whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->count();
        $kegiatanTahunIni = DB::table('posyandu')
            ->whereYear('tanggal', Carbon::now()->year)
            ->count();

        $posyanduAktif = DB::table('posyandu')
            ->select('nama_posyandu', DB::raw('count(*) as jumlah'))
            ->groupBy('nama_posyandu')
            ->orderByDesc('jumlah')
            ->first();
        $namaPosyanduAktif = $posyanduAktif?->nama_posyandu ?? '-';
        $jumlahPosyanduAktif = $posyanduAktif?->jumlah ?? 0;
        $kegiatanList = DB::table('posyandu')->orderByDesc('tanggal')->orderByDesc('id')->get();

        // === PENDUDUK PER DUSUN ===
        $pendudukPerDusun = DB::table('alamat_penduduk')
            ->join('penduduk', 'alamat_penduduk.id_penduduk', '=', 'penduduk.id_penduduk')
            ->whereIn('alamat_penduduk.dusun', ['Dusun 01', 'Dusun 02', 'Dusun 03', 'Dusun 04'])
            ->select('alamat_penduduk.dusun', DB::raw('COUNT(*) as total'))
            ->groupBy('alamat_penduduk.dusun')
            ->orderByRaw("FIELD(alamat_penduduk.dusun, 'Dusun 01', 'Dusun 02', 'Dusun 03', 'Dusun 04')")
            ->get();

        $dusunLabels = ['Dusun 01', 'Dusun 02', 'Dusun 03', 'Dusun 04'];
        $dusunData = [];
        foreach ($dusunLabels as $dusun) {
            $found = $pendudukPerDusun->firstWhere('dusun', $dusun);
            $dusunData[] = $found ? (int) $found->total : 0;
        }

        // === STATISTIK ANAK POSYANDU ===
        $totalAnak = DB::table('anak_posyandu')->count();
        $anakHadir = DB::table('anak_posyandu')
            ->join('peserta_posyandu', 'anak_posyandu.peserta_id', '=', 'peserta_posyandu.id')
            ->where('peserta_posyandu.hadir', 1)
            ->count();
        $anakStunting = DB::table('anak_posyandu')
            ->whereIn('status_gizi', ['STUNTING', 'BERAT'])
            ->count();

        $stat = [
            'normal'   => DB::table('anak_posyandu')->where('status_gizi', 'NORMAL')->count(),
            'resiko'   => DB::table('anak_posyandu')->where('status_gizi', 'RESIKO')->count(),
            'stunting' => DB::table('anak_posyandu')->where('status_gizi', 'STUNTING')->count(),
            'berat'    => DB::table('anak_posyandu')->where('status_gizi', 'BERAT')->count(),
        ];

        // === ANAK PER KK ===
        $allKK = DB::table('penduduk')->whereNotNull('no_kk')->pluck('no_kk')->unique();
        $anakPerKK = [];
        foreach ($allKK as $no_kk) {
            $anakPerKK[$no_kk] = DB::table('penduduk as anak')
                ->join('status_kependudukan as sk', 'anak.id_penduduk', '=', 'sk.id_penduduk')
                ->where('anak.no_kk', $no_kk)
                ->where('sk.hubungan_dengan_kk', 'Anak')
                ->where('anak.status_hidup', 'Hidup')
                ->select('anak.id_penduduk', 'anak.nama_lengkap', 'anak.nik', 'anak.tanggal_lahir')
                ->orderBy('anak.nama_lengkap')
                ->get();
        }

        // === PETA WILAYAH ===
        $petaWilayah = DB::table('peta_wilayah')
            ->select('id', 'nama_wilayah', 'jenis_wilayah', 'latitude', 'longitude', 'deskripsi', 'jumlah_penduduk', 'poto')
            ->get();

        // === LIST PENDUDUK ===
        $pendudukList = Penduduk::query()
            ->leftJoin('alamat_penduduk', 'penduduk.id_penduduk', '=', 'alamat_penduduk.id_penduduk')
            ->select([
                'penduduk.id_penduduk',
                'penduduk.nama_lengkap',
                'penduduk.nik',
                'alamat_penduduk.dusun'
            ])
            ->orderBy('penduduk.nama_lengkap')
            ->get();
     // === DATA SERAPAN MBG + JOIN NAMA WILAYAH ===
        $serapanMbgList = DB::table('serapan_mbg')
            ->leftJoin('peta_wilayah as sd_wil', 'serapan_mbg.sd_tempat_pembagian', '=', 'sd_wil.id')
            ->leftJoin('peta_wilayah as smp_wil', 'serapan_mbg.smp_tempat_pembagian', '=', 'smp_wil.id')
            ->leftJoin('peta_wilayah as sma_wil', 'serapan_mbg.sma_tempat_pembagian', '=', 'sma_wil.id')
            ->leftJoin('peta_wilayah as bayi_wil', 'serapan_mbg.bayi_tempat_pembagian', '=', 'bayi_wil.id')
            ->leftJoin('peta_wilayah as balita_wil', 'serapan_mbg.balita_tempat_pembagian', '=', 'balita_wil.id')
            ->leftJoin('peta_wilayah as ibu_hamil_wil', 'serapan_mbg.ibu_hamil_tempat_pembagian', '=', 'ibu_hamil_wil.id')
            ->leftJoin('peta_wilayah as lansia_wil', 'serapan_mbg.lansia_tempat_pembagian', '=', 'lansia_wil.id')
            ->select(
                'serapan_mbg.*',
                'sd_wil.nama_wilayah as sd_nama_tempat',
                'smp_wil.nama_wilayah as smp_nama_tempat',
                'sma_wil.nama_wilayah as sma_nama_tempat',
                'bayi_wil.nama_wilayah as bayi_nama_tempat',
                'balita_wil.nama_wilayah as balita_nama_tempat',
                'ibu_hamil_wil.nama_wilayah as ibu_hamil_nama_tempat',
                'lansia_wil.nama_wilayah as lansia_nama_tempat'
            )
            ->orderBy('serapan_mbg.tanggal', 'desc')
            ->get();

        
    // === DROPDOWN TEMPAT PEMBAGIAN MBG (tanpa model) ===
        $daftarWilayah = DB::table('peta_wilayah')
            ->orderBy('nama_wilayah')
            ->pluck('nama_wilayah', 'id');

        // === DAFTAR ALAMAT UNTUK DROPDOWN ===
        $daftarAlamat = DB::table('alamat_penduduk')
            ->join('penduduk', 'alamat_penduduk.id_penduduk', '=', 'penduduk.id_penduduk')
            ->select(
                'alamat_penduduk.id_alamat',
                'alamat_penduduk.alamat_lengkap',
                'alamat_penduduk.rt',
                'alamat_penduduk.rw',
                'alamat_penduduk.dusun',
                'alamat_penduduk.desa_kelurahan',
                'alamat_penduduk.kecamatan',
                'alamat_penduduk.kabupaten_kota',
                'alamat_penduduk.provinsi',
                'alamat_penduduk.kode_pos',
                'penduduk.nama_lengkap as nama_pemilik'
            )
            ->where('alamat_penduduk.status_alamat', 'Aktif')
            ->orderBy('alamat_penduduk.dusun')
            ->get();
        
        
            
        // === DATA UNTUK SURAT ===
        $suratList = Surat::with('jenisNaskah')->latest()->get();
        $jenisNaskahList = JenisNaskah::orderBy('kategori')->orderBy('nama')->get();

        // === PROFIL DESA ===
        $profilDesa = DB::table('profil_desa')->first();

        // === DATA KAJIAN BULANAN ===
        $kajianList = DB::table('kajian_bulanan')
            ->orderBy('tanggal', 'desc')
            ->get();

        // === DEMOGRAFI: JENIS KELAMIN ===
        $totalLaki = DB::table('penduduk')
            ->where('jenis_kelamin', 'L')
            ->where('status_hidup', 'Hidup')
            ->count();
        $totalPerempuan = DB::table('penduduk')
            ->where('jenis_kelamin', 'P')
            ->where('status_hidup', 'Hidup')
            ->count();

        // === POSYANDU PER BULAN (12 bulan tahun ini) ===
        $posyanduPerBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $posyanduPerBulan[] = DB::table('posyandu')
                ->whereMonth('tanggal', $m)
                ->whereYear('tanggal', Carbon::now()->year)
                ->count();
        }

        $penduduk = null;

        return view('dashboard', compact(
            'totalDusun',
            'totalKK',
            'rataKK',
            'totalPenerima',
            'pkhCount',
            'bpntCount',
            'bpjsCount',
            'kipCount',
            'totalKegiatanPosyandu',
            'kegiatanBulanIni',
            'kegiatanTahunIni',
            'namaPosyanduAktif',
            'jumlahPosyanduAktif',
            'kegiatanList',
            'totalAnak',
            'anakHadir',
            'anakStunting',
            'stat',
            'petaWilayah',
            'pendudukList',
            'penduduk',
            'pendudukIbu',
            'pendudukAnak',
            'penerimaBantuan',
            'anakPerKK',
            'dusunLabels',
            'dusunData',
            'pendudukPerDusun',
            'kajianList',
            'daftarAlamat',
            'serapanMbgList',
            'suratList',
            'jenisNaskahList',
            'daftarWilayah',
            'totalLaki',
            'totalPerempuan',
            'posyanduPerBulan',
            'profilDesa'
        ));
    }

    // ========================
    // PENGAJIAN - DOKUMENTASI KAJIAN
    // ========================
    public function simpanKajian(Request $request)
    {
        $request->validate([
            'tema' => 'required|string|max:200',
            'tanggal' => 'required|date',
            'pemateri' => 'nullable|string|max:150',
            'lokasi' => 'nullable|string|max:150',
            'alamat_pemateri' => 'nullable|string',
            'alamat_lokasi' => 'nullable|string',
            'daftar_hadir_input' => 'nullable|string',
            'dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $daftarHadirJson = null;
        if ($request->filled('daftar_hadir_input')) {
            $items = preg_split('/[\n,]+/', $request->daftar_hadir_input);
            $daftar = array_values(array_filter(array_map('trim', $items)));
            if (!empty($daftar)) {
                $daftarHadirJson = json_encode($daftar, JSON_UNESCAPED_UNICODE);
            }
        }

        $dokumentasiPath = null;
        if ($request->hasFile('dokumentasi')) {
            // Tentukan folder tujuan di public
            $folder = public_path('uploads/kajian');
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true); // buat folder jika belum ada
            }

            $ext = $request->file('dokumentasi')->getClientOriginalExtension();
            $filename = 'kajian_' . now()->format('Y-m-d_His') . '_' . Str::random(6) . '.' . $ext;
            
            // Simpan langsung ke public/uploads/kajian
            $request->file('dokumentasi')->move($folder, $filename);
            
            // Path untuk disimpan di database & ditampilkan
            $dokumentasiPath = 'uploads/kajian/' . $filename;
        }

        DB::table('kajian_bulanan')->insert([
            'tema' => $request->tema,
            'tanggal' => $request->tanggal,
            'pemateri' => $request->pemateri,
            'alamat_pemateri' => $request->alamat_pemateri,
            'lokasi' => $request->lokasi,
            'alamat_lokasi' => $request->alamat_lokasi,
            'daftar_hadir' => $daftarHadirJson,
            'dokumentasi_path' => $dokumentasiPath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

            return redirect()->route('dashboard', ['tab' => 'kajian'])
                ->with('success', 'Dokumentasi kajian berhasil disimpan!');
    }
    // ========================
// SERAPAN MBG - CRUD
// ========================
public function storeSerapanMbg(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'sd' => 'nullable|integer|min:0',
        'smp' => 'nullable|integer|min:0',
        'sma' => 'nullable|integer|min:0',
        'bayi' => 'nullable|integer|min:0',
        'balita' => 'nullable|integer|min:0',
        'ibu_hamil' => 'nullable|integer|min:0',
        'lansia' => 'nullable|integer|min:0',
        'sd_penerima' => 'nullable|integer|min:0|max:' . ($request->sd ?? PHP_INT_MAX),
        'smp_penerima' => 'nullable|integer|min:0|max:' . ($request->smp ?? PHP_INT_MAX),
        'sma_penerima' => 'nullable|integer|min:0|max:' . ($request->sma ?? PHP_INT_MAX),
        'bayi_penerima' => 'nullable|integer|min:0|max:' . ($request->bayi ?? PHP_INT_MAX),
        'balita_penerima' => 'nullable|integer|min:0|max:' . ($request->balita ?? PHP_INT_MAX),
        'ibu_hamil_penerima' => 'nullable|integer|min:0|max:' . ($request->ibu_hamil ?? PHP_INT_MAX),
        'lansia_penerima' => 'nullable|integer|min:0|max:' . ($request->lansia ?? PHP_INT_MAX),
        'jumlah_anggaran' => 'nullable|numeric|min:0',
        'realisasi' => 'nullable|numeric|min:0',
    ]);

    DB::table('serapan_mbg')->insert([
        'tanggal' => $request->tanggal,
        'sd' => $request->sd ?? 0,
        'smp' => $request->smp ?? 0,
        'sma' => $request->sma ?? 0,
        'bayi' => $request->bayi ?? 0,
        'balita' => $request->balita ?? 0,
        'ibu_hamil' => $request->ibu_hamil ?? 0,
        'lansia' => $request->lansia ?? 0,
        'sd_penerima' => $request->sd_penerima ?? 0,
        'smp_penerima' => $request->smp_penerima ?? 0,
        'sma_penerima' => $request->sma_penerima ?? 0,
        'bayi_penerima' => $request->bayi_penerima ?? 0,
        'balita_penerima' => $request->balita_penerima ?? 0,
        'ibu_hamil_penerima' => $request->ibu_hamil_penerima ?? 0,
        'lansia_penerima' => $request->lansia_penerima ?? 0,
        'jumlah_anggaran' => $request->jumlah_anggaran,
        'realisasi' => $request->realisasi,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('dashboard', ['tab' => 'serapanMbg'])
        ->with('success', 'Data serapan MBG berhasil disimpan!');

}
    public function jadwalKajian()
    {
        return redirect()->route('dashboard', ['tab' => 'kajian']);
    }

    public function serapanMbgList()
    {
        return redirect()->route('dashboard', ['tab' => 'serapanMbg']);
    }

    // ========================
    // CRUD LAINNYA (BANSOS, POSYANDU, DLL)
    // ========================

    public function storeBansosPenduduk(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16|exists:penduduk,nik,status_hidup,Hidup,status_data,Aktif',
            'jenis_bansos' => 'required|string|max:100',
            'tahun_bansos' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'status_bansos' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $penduduk = DB::table('penduduk')->where('nik', $request->nik)->first();
        DB::table('bansos_penduduk')->insert([
            'id_penduduk' => $penduduk->id_penduduk,
            'jenis_bansos' => $request->jenis_bansos,
            'tahun_bansos' => $request->tahun_bansos,
            'status_bansos' => $request->status_bansos,
            'keterangan_bansos' => $request->keterangan_bansos ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Penerima bantuan berhasil ditambahkan!');
    }

    public function destroyBansos($id_bansos)
    {
        DB::table('bansos_penduduk')->where('id_bansos', $id_bansos)->delete();
        return redirect()->back()->with('success', 'Data penerima bantuan berhasil dihapus.');
    }

    public function storeDusun(Request $request)
    {
        $request->validate([
            'nama_dusun' => 'required|string|max:100|unique:dusun,nama_dusun',
            'jumlah_kk'  => 'required|integer|min:0',
        ]);
        Dusun::create($request->only(['nama_dusun', 'jumlah_kk']));
        return redirect()->route('dashboard', ['tab' => 'statistik'])
            ->with('success', 'Dusun berhasil ditambahkan!');
    }

    public function destroyDusun($id)
    {
        Dusun::findOrFail($id)->delete();
        return redirect()->route('dashboard', ['tab' => 'statistik'])
            ->with('success', 'Dusun berhasil dihapus!');
    }

    public function storePenerima(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:150',
            'nik'      => 'required|digits:16|unique:penerima_bantuan,nik',
            'jenis'    => 'required|in:BPNT,PKH',
            'dusun_id' => 'required|exists:dusun,id',
        ]);
        DB::table('penerima_bantuan')->insert([
            'nama'       => $request->nama,
            'nik'        => $request->nik,
            'jenis'      => $request->jenis,
            'dusun_id'   => $request->dusun_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('dashboard', ['tab' => 'bantuan'])
            ->with('success', 'Penerima bantuan berhasil ditambahkan!');
    }

    public function destroyPenerima($id)
    {
        DB::table('penerima_bantuan')->where('id', $id)->delete();
        return redirect()->route('dashboard', ['tab' => 'bantuan'])
            ->with('success', 'Penerima bantuan berhasil dihapus!');
    }

    public function storePosyandu(Request $request)
    {
        $request->validate([
            'nama_posyandu'    => 'required|in:GAGAK 1,GAGAK 2,GAGAK 3,GAGAK 4,GAGAK 5',
            'nama_kegiatan'    => 'required|string|max:150',
            'tanggal'          => 'required|date',
            'lokasi'           => 'nullable|string|max:150',
            'target_kehadiran' => 'nullable|integer|min:0',
        ]);
        DB::table('posyandu')->insert([
            'nama_posyandu'    => $request->nama_posyandu,
            'nama_kegiatan'    => $request->nama_kegiatan,
            'tanggal'          => $request->tanggal,
            'lokasi'           => $request->lokasi,
            'target_kehadiran' => $request->target_kehadiran ?? 0,
            'jumlah_hadir'     => 0,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
        return redirect()->route('dashboard', ['tab' => 'posyandu'])
            ->with('success', 'Kegiatan Posyandu berhasil ditambahkan!');
    }

    public function destroyPosyandu($id)
    {
        DB::table('posyandu')->where('id', $id)->delete();
        return redirect()->route('dashboard', ['tab' => 'posyandu'])
            ->with('success', 'Kegiatan Posyandu berhasil dihapus!');
    }

    public function storePesertaPosyandu(Request $request)
    {
        $request->validate([
            'posyandu_id' => 'required|exists:posyandu,id',
            'id_ibu'      => 'required|exists:penduduk,id_penduduk',
            'hadir'       => 'required|in:0,1',
        ]);
        $ibu = DB::table('penduduk')->where('id_penduduk', $request->id_ibu)->first();
        if (!$ibu) {
            return back()->withErrors(['id_ibu' => 'Ibu tidak ditemukan.']);
        }
        $pesertaId = DB::table('peserta_posyandu')->insertGetId([
            'posyandu_id' => $request->posyandu_id,
            'id_ibu'      => $request->id_ibu,
            'nama_ibu'    => $ibu->nama_lengkap,
            'hadir'       => $request->hadir,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        $this->updateJumlahHadirPosyandu($request->posyandu_id);
        session([
            'peserta_id_for_anak' => $pesertaId,
            'ibu_no_kk' => $ibu->no_kk
        ]);
        return redirect()->route('dashboard', ['tab' => 'posyandu'])
            ->with('success', 'Ibu berhasil disimpan. Silakan tambahkan anaknya di bawah.');
    }

    public function destroyPesertaPosyandu($id)
    {
        $peserta = DB::table('peserta_posyandu')->find($id);
        if (!$peserta) {
            return redirect()->back()->with('error', 'Peserta tidak ditemukan.');
        }
        $posyanduId = $peserta->posyandu_id;
        DB::table('peserta_posyandu')->where('id', $id)->delete();
        $this->updateJumlahHadirPosyandu($posyanduId);
        return redirect()->back()->with('success', 'Peserta berhasil dihapus!');
    }

    public function storeAnakPosyandu(Request $request)
    {
        $request->validate([
            'peserta_id'   => 'required|exists:peserta_posyandu,id',
            'id_anak'      => 'required|exists:penduduk,id_penduduk',
            'usia_bulan'   => 'required|integer|min:0|max:60',
            'berat_badan'  => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'imunisasi'    => 'nullable|string|max:100',
            'vitamin_a'    => 'nullable|string|max:100',
            'sdidtk'       => 'nullable|in:Normal,Meragukan,Penyimpangan',
        ]);
        $anak = DB::table('penduduk')->where('id_penduduk', $request->id_anak)->first();
        if (!$anak) {
            return redirect()->back()->withErrors(['id_anak' => 'Anak tidak ditemukan di data penduduk.']);
        }
        $statusGizi = 'NORMAL';
        $tinggi = $request->tinggi_badan;
        $usia = $request->usia_bulan;
        if ($tinggi && $usia >= 0 && $usia <= 60) {
            $medianTB = [/* ... data median ... */];
            $median = $medianTB[$usia] ?? null;
            if ($median) {
                $sd = 3.0;
                $zScore = ($tinggi - $median) / $sd;
                if ($zScore < -3) $statusGizi = 'BERAT';
                elseif ($zScore < -2) $statusGizi = 'STUNTING';
                elseif ($zScore < -1) $statusGizi = 'RESIKO';
                else $statusGizi = 'NORMAL';
            }
        }
        DB::table('anak_posyandu')->insert([
            'peserta_id'    => $request->peserta_id,
            'id_anak'       => $request->id_anak,
            'nama_anak'     => $anak->nama_lengkap,
            'jenis_kelamin' => $anak->jenis_kelamin,
            'usia_bulan'    => $request->usia_bulan,
            'berat_badan'   => $request->berat_badan,
            'tinggi_badan'  => $request->tinggi_badan,
            'status_gizi'   => $statusGizi,
            'imunisasi'     => $request->imunisasi,
            'vitamin_a'     => $request->vitamin_a,
            'sdidtk'        => $request->sdidtk,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
        return redirect()->back()->with('success', 'Data anak berhasil ditambahkan!');
    }

    public function destroyAnakPosyandu($id)
    {
        DB::table('anak_posyandu')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data anak berhasil dihapus.');
    }

    public function storePetaWilayah(Request $request)
    {
        $request->validate([
            'nama_wilayah'   => 'required|string|max:150',
            'jenis_wilayah'  => 'required|in:DUSUN,POSYANDU,RW,RT,LAINNYA',
            'latitude'       => 'required|numeric|between:-90,90',
            'longitude'      => 'required|numeric|between:-180,180',
            'deskripsi'      => 'nullable|string',
            'jumlah_penduduk'=> 'nullable|integer|min:0',
            'poto'           => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);
        $potoPath = $request->hasFile('poto') ? $request->file('poto')->store('wilayah', 'public') : null;
        DB::table('peta_wilayah')->insert([
            'nama_wilayah'    => $request->nama_wilayah,
            'jenis_wilayah'   => $request->jenis_wilayah,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'deskripsi'       => $request->deskripsi,
            'jumlah_penduduk' => $request->jumlah_penduduk,
            'poto'            => $potoPath,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
        return redirect()->route('dashboard', ['tab' => 'petaWilayah'])
            ->with('success', 'Lokasi wilayah berhasil ditambahkan ke peta!');
    }

    public function updatePetaWilayah(Request $request, $id)
    {
        $request->validate([
            'nama_wilayah'   => 'required|string|max:150',
            'jenis_wilayah'  => 'required|in:DUSUN,POSYANDU,RW,RT,LAINNYA',
            'latitude'       => 'required|numeric|between:-90,90',
            'longitude'      => 'required|numeric|between:-180,180',
            'deskripsi'      => 'nullable|string',
            'jumlah_penduduk'=> 'nullable|integer|min:0',
            'poto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $existing = DB::table('peta_wilayah')->where('id', $id)->first();
        $updateData = [
            'nama_wilayah'    => $request->nama_wilayah,
            'jenis_wilayah'   => $request->jenis_wilayah,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'deskripsi'       => $request->deskripsi,
            'jumlah_penduduk' => $request->jumlah_penduduk,
            'updated_at'      => now(),
        ];
        if ($request->hasFile('poto')) {
            if ($existing && $existing->poto) {
                $oldPath = public_path('storage/' . $existing->poto);
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $updateData['poto'] = $request->file('poto')->store('wilayah', 'public');
        }
        DB::table('peta_wilayah')->where('id', $id)->update($updateData);
        return redirect()->route('dashboard', ['tab' => 'petaWilayah'])
            ->with('success', 'Lokasi wilayah berhasil diupdate!');
    }

    public function destroyPetaWilayah($id)
    {
        DB::table('peta_wilayah')->where('id', $id)->delete();
        return redirect()->route('dashboard', ['tab' => 'petaWilayah'])
            ->with('success', 'Lokasi wilayah berhasil dihapus dari peta!');
    }

    public function pendudukDetail($id_penduduk)
    {
        // ... (biarkan seperti aslinya, sudah benar) ...
        $penduduk = Penduduk::query()
            ->leftJoin('alamat_penduduk', 'penduduk.id_penduduk', '=', 'alamat_penduduk.id_penduduk')
            ->leftJoin('pendidikan_penduduk', 'penduduk.id_penduduk', '=', 'pendidikan_penduduk.id_penduduk')
            ->leftJoin('pekerjaan_penduduk', 'penduduk.id_penduduk', '=', 'pekerjaan_penduduk.id_penduduk')
            ->leftJoin('kesehatan_penduduk', 'penduduk.id_penduduk', '=', 'kesehatan_penduduk.id_penduduk')
            ->leftJoin('kelompok_usia', 'penduduk.id_penduduk', '=', 'kelompok_usia.id_penduduk')
            ->leftJoin('status_kependudukan', 'penduduk.id_penduduk', '=', 'status_kependudukan.id_penduduk')
            ->leftJoin('rumah_lingkungan', 'penduduk.id_penduduk', '=', 'rumah_lingkungan.id_penduduk')
            ->where('penduduk.id_penduduk', $id_penduduk)
            ->select([
                'penduduk.*',
                'alamat_penduduk.alamat_lengkap',
                'alamat_penduduk.rt',
                'alamat_penduduk.rw',
                'alamat_penduduk.dusun',
                'alamat_penduduk.desa_kelurahan',
                'alamat_penduduk.kecamatan',
                'alamat_penduduk.kabupaten_kota',
                'alamat_penduduk.provinsi',
                'pendidikan_penduduk.pendidikan_terakhir',
                'pekerjaan_penduduk.pekerjaan',
                'pekerjaan_penduduk.penghasilan_per_bulan',
                'kesehatan_penduduk.disabilitas',
                'kesehatan_penduduk.jenis_disabilitas',
                'kelompok_usia.kategori_usia',
                'status_kependudukan.status_perkawinan',
                'rumah_lingkungan.status_rumah',
                'rumah_lingkungan.jenis_lantai',
                'rumah_lingkungan.sumber_air',
                'rumah_lingkungan.kepemilikan_wc',
                'rumah_lingkungan.jumlah_penghuni_rumah',
                'rumah_lingkungan.jenis_dinding',
                'rumah_lingkungan.sumber_listrik',
                'rumah_lingkungan.luas_lantai',
                'rumah_lingkungan.tempat_pembuangan_akhir_tinja'

            ])
            ->first();

        if (!$penduduk) {
            return redirect()->route('dashboard')->with('error', 'Data penduduk tidak ditemukan.');
        }

        $daftarBansos = DB::table('bansos_penduduk')
            ->where('id_penduduk', $id_penduduk)
            ->pluck('jenis_bansos')
            ->implode(', ');
        $penduduk->daftar_bansos = $daftarBansos ?: '-';

        $anggotaKeluarga = collect();
        if (!empty($penduduk->no_kk)) {
            $anggotaKeluarga = Penduduk::query()
                ->leftJoin('status_kependudukan', 'penduduk.id_penduduk', '=', 'status_kependudukan.id_penduduk')
                ->where('penduduk.no_kk', $penduduk->no_kk)
                ->select([
                    'penduduk.id_penduduk',
                    'penduduk.nama_lengkap',
                    'penduduk.nik',
                    'penduduk.jenis_kelamin',
                    'penduduk.tanggal_lahir',
                    'status_kependudukan.status_dalam_keluarga',
                    'status_kependudukan.hubungan_dengan_kk'
                ])
                ->orderByRaw("FIELD(status_kependudukan.status_dalam_keluarga, 'Kepala Keluarga', 'Istri', 'Anak', 'Lainnya')")
                ->get();
        }

        $dashboardData = $this->index()->getData();
        $dashboardData['penduduk'] = $penduduk;
        $dashboardData['anggotaKeluarga'] = $anggotaKeluarga;
        return view('dashboard', $dashboardData);
    }
    //api bantuan
    public function getBantuanData(Request $request)
    {
        $query = DB::table('bansos_penduduk')
            ->join('penduduk', 'bansos_penduduk.id_penduduk', '=', 'penduduk.id_penduduk')
            ->join('alamat_penduduk', 'penduduk.id_penduduk', '=', 'alamat_penduduk.id_penduduk')
            ->whereRaw('LOWER(bansos_penduduk.status_bansos) = ?', ['aktif'])
            ->select(
                'penduduk.nama_lengkap as nama',
                'penduduk.nik',
                'bansos_penduduk.jenis_bansos as jenis',
                'alamat_penduduk.dusun as dusun'
            );

        if ($request->filled('jenis') && $request->jenis !== 'ALL') {
            $query->whereRaw('LOWER(bansos_penduduk.jenis_bansos) = ?', [strtolower($request->jenis)]);
        }

        $data = $query->get();
        $total = $data->count();
        $grafik = $data->filter(fn($item) => !empty($item->dusun))->groupBy('dusun')->map(fn($items) => $items->count());

        return response()->json([
            'penerima' => $data,
            'total' => $total,
            'grafik' => [
                'labels' => $grafik->keys()->all(),
                'data' => $grafik->values()->all(),
            ]
        ]);
    }
    //api statistik dusun
    public function getStatistikDusun(Request $request)
    {
        $dusun = $request->query('dusun', 1);
        $namaDusun = "Dusun " . str_pad($dusun, 2, '0', STR_PAD_LEFT);
        $pendudukIds = DB::table('alamat_penduduk')->where('dusun', $namaDusun)->pluck('id_penduduk');
        if ($pendudukIds->isEmpty()) {
            return response()->json([
                'data' => [0,0,0,0,0,0,0,0],
                'total' => 0,
                'labels' => ['Laki-laki', 'Perempuan', 'Balita', 'Lansia', 'Janda', 'Duda', 'Ibu Hamil', 'Ibu Menyusui']
            ]);
        }
        $jk = DB::table('penduduk')->whereIn('id_penduduk', $pendudukIds)->selectRaw('SUM(jenis_kelamin = "L") as laki, SUM(jenis_kelamin = "P") as perempuan')->first();
        $kawin = DB::table('status_kependudukan')->whereIn('id_penduduk', $pendudukIds)->selectRaw('SUM(status_perkawinan = "Janda") as janda, SUM(status_perkawinan = "Duda") as duda')->first();
        $usia = DB::table('kelompok_usia')->whereIn('id_penduduk', $pendudukIds)->selectRaw('SUM(kategori_usia = "Balita") as balita, SUM(kategori_usia = "Lansia") as lansia')->first();
        $kes = DB::table('kesehatan_penduduk')->whereIn('id_penduduk', $pendudukIds)->selectRaw('SUM(status_kehamilan = "Hamil") as ibu_hamil, SUM(status_menyusui = "Ya") as ibu_menyusui')->first();
        $data = [(int)$jk->laki, (int)$jk->perempuan, (int)$usia->balita, (int)$usia->lansia, (int)$kawin->janda, (int)$kawin->duda, (int)$kes->ibu_hamil, (int)$kes->ibu_menyusui];
        return response()->json([
            'data' => $data,
            'total' => array_sum($data),
            'labels' => ['Laki-laki', 'Perempuan', 'Balita', 'Lansia', 'Janda', 'Duda', 'Ibu Hamil', 'Ibu Menyusui']
        ]);
    }
    //api kajian
    public function getKajianData(Request $request)
    {
        $query = DB::table('kajian_bulanan')
            ->select(
                'tema',
                'tanggal',
                'pemateri',
                'lokasi',
                'dokumentasi_path'
            )
            ->orderBy('tanggal', 'desc');

        // Filter opsional (bisa ditambahkan nanti)
        $filter = $request->query('filter');
        if ($filter === 'bulan_ini') {
            $query->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year);
        } elseif ($filter === 'tahun_ini') {
            $query->whereYear('tanggal', now()->year);
        }

        $data = $query->get();
        $total = $data->count();

        return response()->json([
            'kajian' => $data->map(function ($item) {
                return [
                    'tema' => $item->tema,
                    'tanggal' => \Carbon\Carbon::parse($item->tanggal)->format('d M Y'),
                    'pemateri' => $item->pemateri ?? '-',
                    'lokasi' => $item->lokasi ?? '-',
                    'dokumentasi_path' => $item->dokumentasi_path 
                        ? asset($item->dokumentasi_path) 
                        : null,
                ];
            }),
            'total' => $total,
        ]);
    }
    public function apiPersentaseMbg(Request $request)
{
    $dari = $request->query('dari', now()->subMonths(6)->format('Y-m-d'));
    $sampai = $request->query('sampai', now()->format('Y-m-d'));

    $data = DB::table('serapan_mbg')
        ->whereBetween('tanggal', [$dari, $sampai])
        ->orderBy('tanggal', 'desc')
        ->get();

    // Hitung total agregat
    $total = [
        'sd' => 0, 'sd_penerima' => 0,
        'smp' => 0, 'smp_penerima' => 0,
        'sma' => 0, 'sma_penerima' => 0,
        'bayi' => 0, 'bayi_penerima' => 0,
        'balita' => 0, 'balita_penerima' => 0,
        'ibu_hamil' => 0, 'ibu_hamil_penerima' => 0,
        'lansia' => 0, 'lansia_penerima' => 0,
    ];

    foreach ($data as $row) {
        $total['sd'] += $row->sd;
        $total['sd_penerima'] += $row->sd_penerima;
        $total['smp'] += $row->smp;
        $total['smp_penerima'] += $row->smp_penerima;
        $total['sma'] += $row->sma;
        $total['sma_penerima'] += $row->sma_penerima;
        $total['bayi'] += $row->bayi;
        $total['bayi_penerima'] += $row->bayi_penerima;
        $total['balita'] += $row->balita;
        $total['balita_penerima'] += $row->balita_penerima;
        $total['ibu_hamil'] += $row->ibu_hamil;
        $total['ibu_hamil_penerima'] += $row->ibu_hamil_penerima;
        $total['lansia'] += $row->lansia;
        $total['lansia_penerima'] += $row->lansia_penerima;
    }

    // Hitung persentase per baris
    $hasil = $data->map(function ($item) {
        return [
            'tanggal' => \Carbon\Carbon::parse($item->tanggal)->format('d M Y'),
            'sd' => $item->sd > 0 ? round(($item->sd_penerima / $item->sd) * 100, 1) : 0,
            'smp' => $item->smp > 0 ? round(($item->smp_penerima / $item->smp) * 100, 1) : 0,
            'sma' => $item->sma > 0 ? round(($item->sma_penerima / $item->sma) * 100, 1) : 0,
            'bayi' => $item->bayi > 0 ? round(($item->bayi_penerima / $item->bayi) * 100, 1) : 0,
            'balita' => $item->balita > 0 ? round(($item->balita_penerima / $item->balita) * 100, 1) : 0,
            'ibu_hamil' => $item->ibu_hamil > 0 ? round(($item->ibu_hamil_penerima / $item->ibu_hamil) * 100, 1) : 0,
            'lansia' => $item->lansia > 0 ? round(($item->lansia_penerima / $item->lansia) * 100, 1) : 0,
        ];
    });

    // Hitung persentase agregat
    $agregat = [
        'sd' => $total['sd'] > 0 ? round(($total['sd_penerima'] / $total['sd']) * 100, 1) : 0,
        'smp' => $total['smp'] > 0 ? round(($total['smp_penerima'] / $total['smp']) * 100, 1) : 0,
        'sma' => $total['sma'] > 0 ? round(($total['sma_penerima'] / $total['sma']) * 100, 1) : 0,
        'bayi' => $total['bayi'] > 0 ? round(($total['bayi_penerima'] / $total['bayi']) * 100, 1) : 0,
        'balita' => $total['balita'] > 0 ? round(($total['balita_penerima'] / $total['balita']) * 100, 1) : 0,
        'ibu_hamil' => $total['ibu_hamil'] > 0 ? round(($total['ibu_hamil_penerima'] / $total['ibu_hamil']) * 100, 1) : 0,
        'lansia' => $total['lansia'] > 0 ? round(($total['lansia_penerima'] / $total['lansia']) * 100, 1) : 0,
    ];

    return response()->json([
        'data' => $hasil,
        'agregat' => $agregat,
        'total' => $total,
    ]);
}
//hak akses mbg 




    // ... semua method index(), storeSurat(), pdfSurat(), dll di sini ...

    public function pdfSurat($id)
    {
        $surat = Surat::with('jenisNaskah', 'dariUser')->findOrFail($id);

        // Ambil profil desa dari DB — bukan hardcode
        $desakData = DB::table('profil_desa')->first();
        $desa = $desakData ?? (object)[
            'nama_desa'           => 'Bangunrejo',
            'kecamatan'           => 'Lawang',
            'kabupaten'           => 'Malang',
            'provinsi'            => 'Jawa Timur',
            'kode_pos'            => null,
            'telepon'             => null,
            'email'               => null,
            'kepala_desa'         => '',
            'jabatan_kepala_desa' => 'Kepala Desa',
            'logo_path'           => null,
        ];
        // Alias agar template bisa pakai $desa->nama
        $desa->nama = $desa->nama_desa ?? 'Bangunrejo';

        // Gunakan template_path dari jenis_naskah, fallback ke surat.print
        $templatePath = $surat->jenisNaskah?->template_path;
        $view = ($templatePath && view()->exists($templatePath))
            ? $templatePath
            : 'surat.print';

        $pdf = \PDF::loadView($view, compact('surat', 'desa'))
                   ->setPaper('a4', 'portrait');

        $safeNomor = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '-', $surat->nomor_surat ?? 'surat');
        $filename  = 'surat-' . $safeNomor . '.pdf';

        return $pdf->stream($filename);
    }

    public function storeSurat(Request $request)
    {
        $request->validate([
            'jenis_naskah_id' => 'required|exists:jenis_naskah,id',
            'perihal' => 'required|string|max:255',
            'isi_ringkas' => 'required|string',
            'tanggal_surat' => 'required|date',
        ]);

        $jenis = JenisNaskah::findOrFail($request->jenis_naskah_id);
        $tahun = date('Y', strtotime($request->tanggal_surat));

        // Gunakan kode dari tabel jenis_naskah (sudah di-seed via migration)
        $kodeJenis = strtoupper($jenis->kode ?? preg_replace('/[aeiou\s]/i', '', $jenis->nama));

        // Cari nomor terbesar dengan prefix kode+tahun yang sama
        $existingMax = Surat::where('nomor_surat', 'like', $kodeJenis . '/%/' . $tahun)
            ->get()
            ->map(fn($s) => (int)explode('/', $s->nomor_surat)[1])
            ->max();

        $nomorUrut  = ($existingMax ?? 0) + 1;
        $nomorSurat = sprintf('%s/%03d/DES/%d', $kodeJenis, $nomorUrut, $tahun);

        // Safety: loop jika ada race condition duplikat
        while (Surat::where('nomor_surat', $nomorSurat)->exists()) {
            $nomorUrut++;
            $nomorSurat = sprintf('%s/%03d/DES/%d', $kodeJenis, $nomorUrut, $tahun);
        }

        $surat = Surat::create([
            'nomor_surat'          => $nomorSurat,
            'tanggal_surat'        => $request->tanggal_surat,
            'perihal'              => $request->perihal,
            'isi_ringkas'          => $request->isi_ringkas,
            'jenis_naskah_id'      => $request->jenis_naskah_id,
            'dari_user_id'         => auth()->id(),
            'kepada_eksternal'     => $request->kepada_eksternal,
            'alamat_tujuan'        => $request->alamat_tujuan,
            'lampiran'             => $request->lampiran,
            'tembusan'             => $request->tembusan,
            'klasifikasi_keamanan' => $request->klasifikasi_keamanan ?? 'biasa',
            'sifat_kecepatan'      => $request->sifat_kecepatan ?? 'biasa',
            'nama_penandatangan'   => $request->nama_penandatangan,
            'jabatan_penandatangan'=> $request->jabatan_penandatangan,
            'pangkat_penandatangan'=> $request->pangkat_penandatangan,
            'nip_penandatangan'    => $request->nip_penandatangan,
            'status'               => 'draft',
        ]);

        return back()->with('success', 'Surat berhasil disimpan sebagai draft.');
    }

    public function tandatanganSurat(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);
        if ($surat->status !== 'draft') {
            return back()->with('error', 'Surat ini sudah ditandatangani.');
        }
        $surat->update(['status' => 'ditandatangani']);
        return back()->with('success', 'Surat berhasil ditandatangani.');
    }

    public function destroySurat($id)
    {
        $surat = Surat::findOrFail($id);
        if ($surat->status === 'ditandatangani') {
            return back()->with('error', 'Surat yang sudah ditandatangani tidak dapat dihapus.');
        }
        $surat->delete();
        return back()->with('success', 'Draft surat berhasil dihapus.');
    }

    // ── PROFIL DESA ────────────────────────────────────────────────────────

    public function profilDesa()
    {
        return redirect()->route('dashboard', ['tab' => 'profilDesa']);
    }

    public function updateProfilDesa(Request $request)
    {
        $request->validate([
            'nama_desa'           => 'required|string|max:100',
            'alamat'              => 'nullable|string|max:255',
            'kecamatan'           => 'nullable|string|max:100',
            'kabupaten'           => 'nullable|string|max:100',
            'provinsi'            => 'nullable|string|max:100',
            'kode_pos'            => 'nullable|string|max:10',
            'telepon'             => 'nullable|string|max:30',
            'email'               => 'nullable|email|max:100',
            'website'             => 'nullable|string|max:150',
            'kepala_desa'         => 'nullable|string|max:100',
            'nip_kepala_desa'     => 'nullable|string|max:30',
            'jabatan_kepala_desa' => 'nullable|string|max:100',
            'logo'                => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = $request->only([
            'nama_desa','alamat','kecamatan','kabupaten','provinsi',
            'kode_pos','telepon','email','website',
            'kepala_desa','nip_kepala_desa','jabatan_kepala_desa',
            'visi','misi',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $path = public_path('images/logo-desa.png');
            $file->move(public_path('images'), 'logo-desa.png');
            $data['logo_path'] = 'images/logo-desa.png';
        }

        $data['updated_at'] = now();

        if (DB::table('profil_desa')->count() > 0) {
            DB::table('profil_desa')->update($data);
        } else {
            $data['created_at'] = now();
            DB::table('profil_desa')->insert($data);
        }

        return back()->with('success', 'Profil desa berhasil diperbarui.');
    }

    // ========================
    // HELPER
    // ========================
    private function updateJumlahHadirPosyandu($posyanduId)
    {
        $jumlah = DB::table('peserta_posyandu')
            ->where('posyandu_id', $posyanduId)
            ->where('hadir', 1)
            ->count();
        DB::table('posyandu')->where('id', $posyanduId)->update(['jumlah_hadir' => $jumlah]);
    }

}