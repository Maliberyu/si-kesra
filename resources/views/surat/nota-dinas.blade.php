{{--
    Nota Dinas / Memo — Permendagri No. 1 Tahun 2023
    Naskah Dinas Korespondensi Internal (Pasal 10-12, Lampiran hal. 24)
    Format: Yth / Dari / Tembusan / Tanggal / Nomor / Sifat / Lampiran / Hal
--}}
@extends('surat._layout')

@section('judul-naskah')
{{ strtoupper($surat->jenisNaskah?->nama ?? 'NOTA DINAS') }}
@endsection

@section('nomor-naskah')@endsection

@section('isi')
{{-- Header Nota Dinas — berbeda dari Surat Dinas --}}
@php
    $namaTtd    = $surat->nama_penandatangan ?: ($desa->kepala_desa ?? '');
    $jabatanTtd = $surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
@endphp
<table class="tabel-data" style="margin-left:0; width:100%;">
    <tr><td class="td-label">Yth.</td><td class="td-titik">:</td>
        <td>{{ $surat->kepada_eksternal ?: '..............................' }}</td></tr>
    <tr><td class="td-label">Dari</td><td class="td-titik">:</td>
        <td>{{ $jabatanTtd }}</td></tr>
    <tr><td class="td-label">Tanggal</td><td class="td-titik">:</td>
        <td>@php
            $bi=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            $t=\Carbon\Carbon::parse($surat->tanggal_surat);
            echo $t->day.' '.$bi[$t->month].' '.$t->year;
        @endphp</td></tr>
    <tr><td class="td-label">Nomor</td><td class="td-titik">:</td>
        <td>{{ $surat->nomor_surat }}</td></tr>
    <tr><td class="td-label">Sifat</td><td class="td-titik">:</td>
        <td>{{ ucfirst(str_replace('_',' ',$surat->sifat_kecepatan ?? 'biasa')) }}</td></tr>
    <tr><td class="td-label">Lampiran</td><td class="td-titik">:</td>
        <td>{{ $surat->lampiran ?: '-' }}</td></tr>
    <tr><td class="td-label">Hal</td><td class="td-titik">:</td>
        <td><strong>{{ $surat->perihal }}</strong></td></tr>
</table>

<div style="border-top:1px solid #000; margin: 10px 0 14px 0;"></div>

{!! nl2br(e($surat->isi_ringkas)) !!}
@endsection
