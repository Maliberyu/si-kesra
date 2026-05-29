{{-- Surat Perjalanan Dinas — Permendagri No. 1/2023 (Lampiran hal. 22) --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $surat->nomor_surat }}</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: Arial, Helvetica, sans-serif; font-size: 11pt; color:#000; }
.halaman { width:160mm; margin:0 auto; padding:15mm 0 20mm 0; }
.kop-table { width:100%; border-collapse:collapse; }
.kop-logo-td { width:72px; vertical-align:middle; text-align:center; padding-right:8px; }
.kop-logo-td img { width:68px; height:auto; max-height:80px; }
.kop-logo-placeholder { width:68px; height:68px; border:2px solid #333; border-radius:34px; font-size:7pt; text-align:center; color:#555; padding-top:18px; display:block; }
.kop-teks-td { vertical-align:middle; text-align:center; }
.kop-pemda { font-size:11pt; text-transform:uppercase; }
.kop-unit  { font-size:13pt; font-weight:bold; text-transform:uppercase; margin:2px 0; }
.kop-alamat1,.kop-alamat2 { font-size:8pt; color:#222; }
.kop-garis-atas  { border-top:3px solid #000; margin-top:6px; }
.kop-garis-bawah { border-top:1px solid #000; margin-bottom:10px; }
.judul { text-align:center; font-weight:bold; font-size:12pt; text-decoration:underline; margin:8px 0 4px; }
.nomor { text-align:right; font-size:11pt; margin-bottom:8px; }
.spd-table { width:100%; border-collapse:collapse; font-size:11pt; }
.spd-table td, .spd-table th { border:1px solid #000; padding:4px 6px; vertical-align:top; }
.no-col { width:28px; text-align:center; }
.keterangan-td { line-height: 1.6; }
.ttd-table { width:100%; border-collapse:collapse; margin-top:16px; font-size:11pt; }
.ttd-kiri { width:50%; vertical-align:top; }
.ttd-kanan { width:50%; text-align:center; vertical-align:top; }
.ttd-jabatan { margin-bottom:50px; }
.ttd-nama { font-weight:bold; text-decoration:underline; }
</style>
</head>
<body>
<div class="halaman">
@php
    $logoRelPath = $desa->logo_path ?? 'images/logo-desa.png';
    $logoAbsPath = public_path($logoRelPath);
    $namaDesa = $desa->nama_desa ?? $desa->nama ?? 'Bangunrejo';
    $alamatBaris1 = trim(implode(', ', array_filter([$desa->alamat ?? null, !empty($desa->kecamatan) ? 'Kec. '.$desa->kecamatan : null, !empty($desa->kabupaten) ? 'Kab. '.$desa->kabupaten : null])));
    $alamatBaris2 = trim(implode(' | ', array_filter([!empty($desa->provinsi)?$desa->provinsi:null, !empty($desa->kode_pos)?'Kode Pos '.$desa->kode_pos:null, !empty($desa->telepon)?'Telp. '.$desa->telepon:null])));
    $bi=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t=\Carbon\Carbon::parse($surat->tanggal_surat);
    $tglSurat=$t->day.' '.$bi[$t->month].' '.$t->year;
    $jabatanTtd=$surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
    $namaTtd=$surat->nama_penandatangan ?: ($desa->kepala_desa ?? '');
    $nipTtd=$surat->nip_penandatangan ?: ($desa->nip_kepala_desa ?? '');
@endphp

<table class="kop-table"><tr>
    <td class="kop-logo-td">
        @if(file_exists($logoAbsPath))<img src="{{ $logoAbsPath }}" alt="Logo">
        @else<span class="kop-logo-placeholder">LOGO</span>@endif
    </td>
    <td class="kop-teks-td">
        <div class="kop-pemda">Pemerintah Desa {{ $namaDesa }}</div>
        <div class="kop-unit">{{ $namaDesa }}</div>
        @if($alamatBaris1)<div class="kop-alamat1">{{ $alamatBaris1 }}</div>@endif
        @if($alamatBaris2)<div class="kop-alamat2">{{ $alamatBaris2 }}</div>@endif
    </td>
</tr></table>
<div class="kop-garis-atas"></div>
<div class="kop-garis-bawah"></div>

<div class="judul">SURAT PERJALANAN DINAS (SPD)</div>
<div class="nomor">Nomor: {{ $surat->nomor_surat }}</div>

<table class="spd-table">
    <tr><td class="no-col">1</td><td>Pejabat Pembuat Komitmen</td><td class="keterangan-td">{{ $jabatanTtd }}</td></tr>
    <tr><td>2</td><td>Nama/NIP Pegawai yang melaksanakan perjalanan dinas</td>
        <td class="keterangan-td">{{ $surat->kepada_eksternal ?: '..............................' }}</td></tr>
    <tr><td>3</td><td>a. Pangkat dan Golongan<br>b. Jabatan/Instansi<br>c. Tingkat Biaya Perjalanan Dinas</td>
        <td class="keterangan-td">a. {{ $surat->pangkat_penandatangan ?: '...' }}<br>b. ...<br>c. ...</td></tr>
    <tr><td>4</td><td>Maksud Perjalanan Dinas</td><td class="keterangan-td"><strong>{{ $surat->perihal }}</strong></td></tr>
    <tr><td>5</td><td>Alat angkut yang dipergunakan</td><td class="keterangan-td">...</td></tr>
    <tr><td>6</td><td>a. Tempat berangkat<br>b. Tempat Tujuan</td>
        <td class="keterangan-td">a. {{ $namaDesa }}<br>b. {{ $surat->alamat_tujuan ?: '..............................' }}</td></tr>
    <tr><td>7</td><td>a. Lamanya Perjalanan Dinas<br>b. Tanggal berangkat<br>c. Tanggal harus kembali/tiba di tempat baru</td>
        <td class="keterangan-td">a. .......... hari<br>b. ...<br>c. ...</td></tr>
    <tr><td>8</td><td>Pengikut</td><td class="keterangan-td">-</td></tr>
    <tr><td>9</td><td>Pembebanan Anggaran<br>a. Instansi<br>b. Akun</td>
        <td class="keterangan-td"><br>a. Desa {{ $namaDesa }}<br>b. ...</td></tr>
    <tr><td>10</td><td>Keterangan lain-lain</td><td class="keterangan-td">{{ $surat->isi_ringkas }}</td></tr>
</table>

<div style="text-align:right; margin-top:8px; font-size:11pt;">
    Dikeluarkan di {{ $namaDesa }}<br>
    Tanggal {{ $tglSurat }}
</div>

<table class="ttd-table">
<tr>
    <td class="ttd-kiri"></td>
    <td class="ttd-kanan">
        <div class="ttd-jabatan">{{ $jabatanTtd }},</div>
        <div class="ttd-nama">{{ $namaTtd ?: '..............................' }}</div>
        @if($nipTtd)<div>NIP. {{ $nipTtd }}</div>@endif
    </td>
</tr>
</table>

@if($surat->tembusan)
<div style="margin-top:20px; font-size:11pt;">
    <strong>Tembusan:</strong>
    <ol style="margin-left:18px;">
        @foreach(array_filter(explode("\n",$surat->tembusan)) as $l)
        <li>{{ trim($l) }}</li>
        @endforeach
    </ol>
</div>
@endif
</div>
</body>
</html>
