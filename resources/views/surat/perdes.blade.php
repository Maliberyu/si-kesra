{{--
    Peraturan Desa / Keputusan Kepala Desa — Permendagri No. 1 Tahun 2023
    Naskah Dinas Arahan (Pasal 3-6, Lampiran hal. 20)
    Format: Konsiderans (Menimbang/Mengingat) → MEMUTUSKAN → Pasal-pasal

    Petunjuk pengisian isi_ringkas:
    MENIMBANG: a. bahwa ...; b. bahwa ...
    MENGINGAT: 1. UU No. ...; 2. PP No. ...
    MEMUTUSKAN: MENETAPKAN: [judul]
    Pasal 1: [isi pasal]
    Pasal 2: [isi pasal]
    DITETAPKAN DI: Bangunrejo
--}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $surat->nomor_surat ?? 'Peraturan' }}</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: "Times New Roman", Times, serif; font-size: 12pt; color: #000; }
.halaman { width:160mm; margin:0 auto; padding:20mm 0 25mm 0; }

/* KOP */
.kop-table { width:100%; border-collapse:collapse; }
.kop-logo-td { width:72px; vertical-align:middle; text-align:center; padding-right:8px; }
.kop-logo-td img { width:68px; height:auto; max-height:80px; }
.kop-logo-placeholder { width:68px; height:68px; border:2px solid #333; border-radius:34px; font-size:7pt; text-align:center; color:#555; padding-top:18px; display:block; line-height:1.4; }
.kop-teks-td { vertical-align:middle; text-align:center; }
.kop-pemda { font-size:11pt; text-transform:uppercase; }
.kop-unit  { font-size:14pt; font-weight:bold; text-transform:uppercase; margin:3px 0; }
.kop-alamat1 { font-size:8.5pt; color:#222; }
.kop-alamat2 { font-size:8pt;   color:#222; }
.kop-garis-atas  { border-top:3px solid #000; margin-top:6px; }
.kop-garis-bawah { border-top:1px solid #000; margin-bottom:14px; }

/* Judul Naskah Arahan */
.judul-blok { text-align:center; margin:14px 0; line-height:1.8; }
.judul-jenis  { font-size:14pt; font-weight:bold; text-transform:uppercase; text-decoration:underline; }
.judul-nomor  { font-size:12pt; font-weight:bold; }
.judul-tentang { font-size:12pt; font-weight:bold; text-transform:uppercase; }
.judul-subjek  { font-size:12pt; font-weight:bold; text-transform:uppercase; }

/* Konsiderans */
.kons-table { width:100%; border-collapse:collapse; margin:10px 0; }
.kons-judul { width:130px; vertical-align:top; font-size:12pt; font-weight:bold; }
.kons-titik { width:14px; vertical-align:top; font-size:12pt; }
.kons-isi   { vertical-align:top; font-size:12pt; line-height:1.8; }
.kons-sub-table { width:100%; border-collapse:collapse; }
.kons-huruf { width:22px; vertical-align:top; }
.kons-teks  { vertical-align:top; line-height:1.8; text-align:justify; }

/* Memutuskan */
.memutuskan { text-align:center; font-size:12pt; font-weight:bold; margin:14px 0 4px; text-transform:uppercase; }
.menetapkan { text-align:center; font-size:12pt; font-weight:bold; margin-bottom:10px; }

/* Pasal */
.pasal-judul { text-align:center; font-weight:bold; margin:10px 0 4px; }
.pasal-isi   { text-align:justify; line-height:1.8; margin-bottom:8px; }

/* TTD Penetapan */
.ttd-blok { margin-top:30px; text-align:center; float:right; width:50%; }
.ttd-tempat { margin-bottom:4px; }
.ttd-jabatan { margin-bottom:56px; }
.ttd-nama    { font-weight:bold; text-decoration:underline; }
.clear { clear:both; }
</style>
</head>
<body>
<div class="halaman">

{{-- KOP --}}
@php
    $logoRelPath = $desa->logo_path ?? 'images/logo-desa.png';
    $logoAbsPath = public_path($logoRelPath);
    $namaDesa    = $desa->nama_desa ?? $desa->nama ?? 'Bangunrejo';
    $alamatBaris1 = trim(implode(', ', array_filter([$desa->alamat ?? null, !empty($desa->kecamatan) ? 'Kec. '.$desa->kecamatan : null, !empty($desa->kabupaten) ? 'Kab. '.$desa->kabupaten : null])));
    $alamatBaris2 = trim(implode(' | ', array_filter([!empty($desa->provinsi) ? $desa->provinsi : null, !empty($desa->kode_pos) ? 'Kode Pos '.$desa->kode_pos : null, !empty($desa->telepon) ? 'Telp. '.$desa->telepon : null])));
    $bulanId=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $tgl=\Carbon\Carbon::parse($surat->tanggal_surat);
    $tglSurat=$tgl->day.' '.$bulanId[$tgl->month].' '.$tgl->year;
    $jabatanTtd=$surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
    $namaTtd=$surat->nama_penandatangan ?: ($desa->kepala_desa ?? '');
    $nipTtd=$surat->nip_penandatangan ?: ($desa->nip_kepala_desa ?? '');
@endphp
<table class="kop-table">
<tr>
    <td class="kop-logo-td">
        @if(file_exists($logoAbsPath))<img src="{{ $logoAbsPath }}" alt="Logo">
        @else<span class="kop-logo-placeholder">LOGO<br>KAB.</span>@endif
    </td>
    <td class="kop-teks-td">
        <div class="kop-pemda">Pemerintah Desa {{ $namaDesa }}</div>
        <div class="kop-unit">{{ $namaDesa }}</div>
        @if($alamatBaris1)<div class="kop-alamat1">{{ $alamatBaris1 }}</div>@endif
        @if($alamatBaris2)<div class="kop-alamat2">{{ $alamatBaris2 }}</div>@endif
    </td>
</tr>
</table>
<div class="kop-garis-atas"></div>
<div class="kop-garis-bawah"></div>

{{-- JUDUL NASKAH ARAHAN --}}
<div class="judul-blok">
    <div class="judul-jenis">{{ $surat->jenisNaskah?->nama ?? 'Peraturan Desa' }}</div>
    <div class="judul-nomor">{{ $namaDesa }}</div>
    <div class="judul-nomor">NOMOR {{ $surat->nomor_surat }}</div>
    <div style="margin:6px 0 2px;">TENTANG</div>
    <div class="judul-subjek">{{ strtoupper($surat->perihal) }}</div>
</div>

{{-- KEPALA DESA/PIMPINAN --}}
<div style="text-align:center; font-weight:bold; margin:10px 0;">
    {{ strtoupper($jabatanTtd) }},
</div>

{{-- ISI: parse dari isi_ringkas --}}
@php
    // Format isi_ringkas:
    // Setiap baris diawali kata kunci: MENIMBANG:, MENGINGAT:, MEMPERHATIKAN:, MEMUTUSKAN:, Pasal N:
    $baris = explode("\n", $surat->isi_ringkas ?? '');
    $sections = [];
    $currentSection = null;
    $currentContent = [];
    foreach ($baris as $b) {
        $b = trim($b);
        if (empty($b)) continue;
        if (preg_match('/^(MENIMBANG|MENGINGAT|MEMPERHATIKAN|MEMUTUSKAN|MENETAPKAN)\s*:/i', $b, $m)) {
            if ($currentSection) $sections[] = ['type'=>$currentSection,'lines'=>$currentContent];
            $currentSection = strtoupper($m[1]);
            $rest = trim(substr($b, strlen($m[0])));
            $currentContent = $rest ? [$rest] : [];
        } elseif (preg_match('/^Pasal\s+(\d+)\s*[:\-]?\s*/i', $b, $m)) {
            if ($currentSection) $sections[] = ['type'=>$currentSection,'lines'=>$currentContent];
            $currentSection = 'PASAL_'.$m[1];
            $rest = trim(substr($b, strlen($m[0])));
            $currentContent = $rest ? [$rest] : [];
        } elseif (preg_match('/^DITETAPKAN\s+DI\s*:/i', $b)) {
            if ($currentSection) $sections[] = ['type'=>$currentSection,'lines'=>$currentContent];
            $currentSection = null; $currentContent = [];
        } else {
            $currentContent[] = $b;
        }
    }
    if ($currentSection) $sections[] = ['type'=>$currentSection,'lines'=>$currentContent];

    // Jika tidak ada struktur, tampilkan apa adanya
    $structured = count($sections) > 0;
@endphp

@if($structured)
    @foreach($sections as $s)
        @if(in_array($s['type'],['MENIMBANG','MENGINGAT','MEMPERHATIKAN']))
        <table class="kons-table">
        <tr>
            <td class="kons-judul">{{ ucfirst(strtolower($s['type'])) }}</td>
            <td class="kons-titik">:</td>
            <td class="kons-isi">
                @foreach($s['lines'] as $li)
                <table class="kons-sub-table"><tr>
                    <td class="kons-huruf">{{ preg_match('/^[a-z0-9]\./i',$li,$mm) ? '' : '' }}</td>
                    <td class="kons-teks">{{ $li }}</td>
                </tr></table>
                @endforeach
            </td>
        </tr>
        </table>
        @elseif($s['type'] === 'MEMUTUSKAN')
        <div class="memutuskan">MEMUTUSKAN :</div>
        @foreach($s['lines'] as $li)
            @if(preg_match('/^MENETAPKAN/i',$li))
            <div class="menetapkan">{{ $li }}</div>
            @else
            <div class="pasal-isi">{{ $li }}</div>
            @endif
        @endforeach
        @elseif(str_starts_with($s['type'],'PASAL_'))
        @php $noPasal = str_replace('PASAL_','',$s['type']); @endphp
        <div class="pasal-judul">Pasal {{ $noPasal }}</div>
        @foreach($s['lines'] as $li)
        <div class="pasal-isi">{{ $li }}</div>
        @endforeach
        @endif
    @endforeach
@else
    {{-- Fallback: tampilkan biasa --}}
    <div style="line-height:1.8;">{!! nl2br(e($surat->isi_ringkas)) !!}</div>
@endif

{{-- PENUTUP --}}
<div style="line-height:1.8; margin-top:10px;">
    Ditetapkan di {{ $namaDesa }}<br>
    pada tanggal {{ $tglSurat }}
</div>

{{-- TTD --}}
<div class="ttd-blok">
    <div class="ttd-jabatan">{{ $jabatanTtd }},</div>
    <div class="ttd-nama">{{ $namaTtd ?: '..............................' }}</div>
    @if($nipTtd)<div>NIP. {{ $nipTtd }}</div>@endif
</div>
<div class="clear"></div>

</div>
</body>
</html>
