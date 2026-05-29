{{-- Surat Pernyataan Melaksanakan Tugas — Permendagri No. 1/2023 (Lampiran hal. 40) --}}
@extends('surat._layout')

@section('judul-naskah')SURAT PERNYATAAN MELAKSANAKAN TUGAS@endsection
@section('nomor-naskah')NOMOR {{ $surat->nomor_surat }}@endsection

@section('isi')
@php
    $namaTtd    = $surat->nama_penandatangan ?: ($desa->kepala_desa ?? '');
    $jabatanTtd = $surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
    $nipTtd     = $surat->nip_penandatangan ?: ($desa->nip_kepala_desa ?? '');
@endphp
<p>Yang bertanda tangan di bawah ini:</p>
<br>
<table class="tabel-data">
    <tr><td class="td-label">Nama</td><td class="td-titik">:</td><td>{{ $namaTtd ?: '............................' }}</td></tr>
    <tr><td>NIP</td><td>:</td><td>{{ $nipTtd ?: '............................' }}</td></tr>
    <tr><td>Pangkat/Golongan</td><td>:</td><td>{{ $surat->pangkat_penandatangan ?: '............................' }}</td></tr>
    <tr><td>Jabatan</td><td>:</td><td>{{ $jabatanTtd }}</td></tr>
</table>
<br>
<p>Dengan ini menyatakan dengan sesungguhnya bahwa:</p>
<br>
<table class="tabel-data">
    <tr><td class="td-label">Nama</td><td class="td-titik">:</td><td>{{ $surat->kepada_eksternal ?? '............................' }}</td></tr>
</table>
<br>
<div style="margin-left:1cm;">{!! nl2br(e($surat->isi_ringkas)) !!}</div>
<br>
<p>Demikian surat pernyataan melaksanakan tugas ini saya buat dengan sesungguhnya dengan mengingat sumpah jabatan/pegawai negeri sipil dan apabila dikemudian hari isi surat pernyataan ini ternyata tidak benar yang berakibat kerugian bagi negara, maka saya bersedia menanggung kerugian tersebut.</p>
@endsection
