{{--
    Master layout surat — dompdf compatible
    Permendagri No. 1 Tahun 2023
    Fix: logo proporsional, alamat 2 baris, tanggal format manual (tanpa intl)
--}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $surat->nomor_surat ?? 'Surat' }}</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12pt;
    color: #000;
}
/* Ukuran A4: 210mm × 297mm
   Margin: atas 20mm, kanan 20mm, bawah 25mm, kiri 30mm (Permendagri Psl.34)
   Content width: 210 - 30 - 20 = 160mm */
.halaman {
    width: 160mm;
    margin: 0 auto;
    padding: 20mm 0 25mm 0;
}

/* ── KOP ──────────────────────────────────────── */
.kop-table { width: 100%; border-collapse: collapse; }
.kop-logo-td {
    width: 72px;
    vertical-align: middle;
    text-align: center;
    padding-right: 8px;
}
.kop-logo-td img {
    width: 68px;       /* lebar tetap */
    height: auto;      /* tinggi menyesuaikan → tidak gepeng */
    max-height: 80px;
}
.kop-logo-placeholder {
    width: 68px; height: 68px;
    border: 2px solid #333; border-radius: 34px;
    font-size: 7pt; text-align: center;
    color: #555; padding-top: 18px;
    display: block; line-height: 1.4;
}
.kop-teks-td { vertical-align: middle; text-align: center; }
.kop-pemda  { font-size: 11pt; text-transform: uppercase; letter-spacing: 0.3px; }
.kop-unit   { font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 3px 0; }
.kop-alamat1 { font-size: 8.5pt; color: #222; margin-top: 1px; }
.kop-alamat2 { font-size: 8pt;   color: #222; }

.kop-garis-atas  { border-top: 3px solid #000; margin-top: 6px; }
.kop-garis-bawah { border-top: 1px solid #000; margin-bottom: 14px; }

/* ── KLASIFIKASI KEAMANAN ─────────────────────── */
.kode-klas {
    font-size: 11pt; font-weight: bold;
    border: 1.5px solid #000;
    padding: 1px 8px;
    display: inline-block; margin-bottom: 8px;
}
.kode-klas-rahasia { color: #cc0000; border-color: #cc0000; }

/* ── HEADER SURAT DINAS (Format A) ───────────── */
.header-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
.header-kiri  { width: 58%; vertical-align: top; }
.header-kanan {
    width: 42%; vertical-align: top;
    text-align: right; font-size: 12pt;
    white-space: nowrap;   /* cegah wrap tanggal */
}

/* baris Nomor/Sifat/Lampiran/Hal */
.baris-table { width: 100%; border-collapse: collapse; margin-bottom: 3px; }
.b-label { width: 88px;  vertical-align: top; font-size: 12pt; }
.b-titik { width: 12px;  vertical-align: top; font-size: 12pt; }
.b-nilai  { vertical-align: top; font-size: 12pt; }

/* ── ALAMAT TUJUAN ─────────────────────────────── */
.alamat-tujuan { margin: 14px 0; line-height: 1.8; font-size: 12pt; }

/* ── JUDUL NASKAH (Format B — terpusat) ────────── */
.judul-naskah {
    text-align: center; margin: 18px 0 4px;
    font-size: 13pt; font-weight: bold;
    text-transform: uppercase; text-decoration: underline;
}
.nomor-naskah { text-align: center; margin-bottom: 18px; font-size: 12pt; }

/* ── ISI SURAT ─────────────────────────────────── */
.isi-surat {
    margin: 14px 0; line-height: 1.8;
    text-align: justify; font-size: 12pt;
}
.isi-surat p { margin-bottom: 6px; }

/* ── TANDA TANGAN ──────────────────────────────── */
.ttd-table    { width: 100%; border-collapse: collapse; margin-top: 30px; }
.ttd-kiri     { width: 50%; vertical-align: bottom; }
.ttd-kanan    { width: 50%; text-align: center; vertical-align: top; }
.ttd-jabatan  { margin-bottom: 56px; font-size: 12pt; }
.ttd-nama     { font-weight: bold; text-decoration: underline; font-size: 12pt; }
.ttd-info     { font-size: 12pt; }

/* ── TEMBUSAN ──────────────────────────────────── */
.tembusan     { margin-top: 28px; font-size: 12pt; }
.tembusan ol  { margin-left: 18px; line-height: 1.8; }

/* ── TABEL DATA (isi khusus) ───────────────────── */
.tabel-data   { border-collapse: collapse; margin: 6px 0 6px 1cm; line-height: 1.8; }
.tabel-data td { vertical-align: top; padding: 1px 6px 1px 0; font-size: 12pt; }
.td-label     { width: 130px; }
.td-titik     { width: 14px; }
</style>
</head>
<body>
<div class="halaman">

{{-- ══════════ KOP SURAT ══════════
     Permendagri Psl. 22-24, Lampiran hal. 53
     Logo + Nama Pemda + Nama Unit + Alamat (2 baris)
     ════════════════════════════ --}}
@php
    $logoRelPath = $desa->logo_path ?? 'images/logo-desa.png';
    $logoAbsPath = public_path($logoRelPath);
    $namaDesa    = $desa->nama_desa ?? $desa->nama ?? 'Bangunrejo';

    // Baris alamat 1: jalan + kecamatan + kabupaten
    $alamatBaris1 = trim(implode(', ', array_filter([
        $desa->alamat   ?? null,
        !empty($desa->kecamatan) ? 'Kec. '.$desa->kecamatan : null,
        !empty($desa->kabupaten) ? 'Kab. '.$desa->kabupaten : null,
    ])));
    // Baris alamat 2: provinsi + kode pos + telp + email
    $alamatBaris2 = trim(implode(' | ', array_filter([
        !empty($desa->provinsi) ? $desa->provinsi : null,
        !empty($desa->kode_pos) ? 'Kode Pos '.$desa->kode_pos : null,
        !empty($desa->telepon)  ? 'Telp. '.$desa->telepon : null,
        !empty($desa->email)    ? $desa->email : null,
        !empty($desa->website)  ? $desa->website : null,
    ])));

    // Format tanggal manual (tidak butuh intl)
    $bulanId = ['','Januari','Februari','Maret','April','Mei','Juni',
                'Juli','Agustus','September','Oktober','November','Desember'];
    $tgl = \Carbon\Carbon::parse($surat->tanggal_surat);
    $tglSurat = $tgl->day . ' ' . $bulanId[$tgl->month] . ' ' . $tgl->year;

    // TTD vars
    $jabatanTtd = $surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
    $namaTtd    = $surat->nama_penandatangan    ?: ($desa->kepala_desa         ?? '');
    $pangkatTtd = $surat->pangkat_penandatangan ?? '';
    $nipTtd     = $surat->nip_penandatangan     ?: ($desa->nip_kepala_desa     ?? '');
@endphp

<table class="kop-table">
<tr>
    <td class="kop-logo-td">
        @if(file_exists($logoAbsPath))
            <img src="{{ $logoAbsPath }}" alt="Logo">
        @else
            <span class="kop-logo-placeholder">LOGO<br>KAB.</span>
        @endif
    </td>
    <td class="kop-teks-td">
        <div class="kop-pemda">Pemerintah Desa {{ $namaDesa }}</div>
        <div class="kop-unit">{{ $namaDesa }}</div>
        @if($alamatBaris1)
        <div class="kop-alamat1">{{ $alamatBaris1 }}</div>
        @endif
        @if($alamatBaris2)
        <div class="kop-alamat2">{{ $alamatBaris2 }}</div>
        @endif
    </td>
</tr>
</table>
<div class="kop-garis-atas"></div>
<div class="kop-garis-bawah"></div>

{{-- Kode Klasifikasi (Permendagri Psl. 61) --}}
@php
    $klas     = $surat->klasifikasi_keamanan ?? 'biasa';
    $kodeKlas = ['sangat_rahasia'=>'SR','rahasia'=>'R','terbatas'=>'T','biasa'=>'B'][$klas] ?? 'B';
    $isRahasia = in_array($klas, ['rahasia','sangat_rahasia']);
@endphp
@if($kodeKlas !== 'B')
<div class="kode-klas {{ $isRahasia ? 'kode-klas-rahasia' : '' }}">{{ $kodeKlas }}</div>
@endif

{{-- ════════════════════════════════════════════════
     FORMAT A — Surat Dinas / Korespondensi Eksternal
     (Permendagri Lampiran hal. 27-28)
     Aktif jika TIDAK ada @section('judul-naskah')
     ════════════════════════════════════════════════ --}}
@hasSection('judul-naskah')

    {{-- FORMAT B — Judul terpusat (Surat Keterangan, Surat Tugas, dll) --}}
    <div class="judul-naskah">@yield('judul-naskah')</div>
    <div class="nomor-naskah">@yield('nomor-naskah')</div>

    <div class="isi-surat">@yield('isi')</div>

    <table class="ttd-table">
    <tr>
        <td class="ttd-kiri"></td>
        <td class="ttd-kanan">
            <div class="ttd-info">{{ $namaDesa }}, {{ $tglSurat }}</div>
            <div class="ttd-jabatan">{{ $jabatanTtd }},</div>
            <div class="ttd-nama">{{ $namaTtd ?: '..............................' }}</div>
            @if($pangkatTtd)<div class="ttd-info">{{ $pangkatTtd }}</div>@endif
            @if($nipTtd)<div class="ttd-info">NIP. {{ $nipTtd }}</div>@endif
        </td>
    </tr>
    </table>

@else

    {{-- FORMAT A: header Nomor/Sifat/Lampiran/Hal (kiri) + Tempat, Tanggal (kanan) --}}
    <table class="header-table">
    <tr>
        <td class="header-kiri">
            <table class="baris-table">
                <tr><td class="b-label">Nomor</td><td class="b-titik">:</td>
                    <td class="b-nilai">{{ $surat->nomor_surat }}</td></tr>
            </table>
            <table class="baris-table">
                <tr><td class="b-label">Sifat</td><td class="b-titik">:</td>
                    <td class="b-nilai">{{ ucfirst(str_replace('_',' ',$surat->sifat_kecepatan ?? 'biasa')) }}</td></tr>
            </table>
            <table class="baris-table">
                <tr><td class="b-label">Lampiran</td><td class="b-titik">:</td>
                    <td class="b-nilai">{{ $surat->lampiran ?: '-' }}</td></tr>
            </table>
            <table class="baris-table">
                <tr><td class="b-label">Hal</td><td class="b-titik">:</td>
                    <td class="b-nilai"><strong>{{ $surat->perihal }}</strong></td></tr>
            </table>
        </td>
        <td class="header-kanan">{{ $namaDesa }}, {{ $tglSurat }}</td>
    </tr>
    </table>

    @if($surat->kepada_eksternal || $surat->alamat_tujuan)
    <div class="alamat-tujuan">
        Yth. {{ $surat->kepada_eksternal ?? '' }}<br>
        di<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $surat->alamat_tujuan ?? '.............' }}
    </div>
    @endif

    <div class="isi-surat">
        {!! nl2br(e($surat->isi_ringkas)) !!}
    </div>

    <table class="ttd-table">
    <tr>
        <td class="ttd-kiri"></td>
        <td class="ttd-kanan">
            <div class="ttd-jabatan">{{ $jabatanTtd }},</div>
            <div class="ttd-nama">{{ $namaTtd ?: '..............................' }}</div>
            @if($pangkatTtd)<div class="ttd-info">{{ $pangkatTtd }}</div>@endif
            @if($nipTtd)<div class="ttd-info">NIP. {{ $nipTtd }}</div>@endif
        </td>
    </tr>
    </table>

@endif

{{-- TEMBUSAN (Permendagri Psl. 36) --}}
@if($surat->tembusan)
@php $lines = array_filter(explode("\n", $surat->tembusan)); @endphp
<div class="tembusan">
    <strong>Tembusan:</strong>
    <ol>@foreach($lines as $l)<li>{{ trim($l) }}</li>@endforeach</ol>
</div>
@endif

</div>
</body>
</html>
