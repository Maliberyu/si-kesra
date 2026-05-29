{{-- Berita Acara — Permendagri No. 1 Tahun 2023 (Lampiran hal. 32) --}}
@extends('surat._layout')

@section('judul-naskah')BERITA ACARA@endsection
@section('nomor-naskah')NOMOR {{ $surat->nomor_surat }}@endsection

@section('isi')
@php
    $bi=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t=\Carbon\Carbon::parse($surat->tanggal_surat);
    $namaTtd    = $surat->nama_penandatangan ?: ($desa->kepala_desa ?? '');
    $jabatanTtd = $surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
    $nipTtd     = $surat->nip_penandatangan ?: ($desa->nip_kepala_desa ?? '');
@endphp
<p>Pada hari ini, ......., tanggal {{ $t->day }} bulan {{ $bi[$t->month] }} tahun {{ $t->year }}, kami masing-masing:</p>
<br>
<table class="tabel-data">
    <tr><td class="td-label">1.</td><td colspan="2">.............................. yang selanjutnya disebut <strong>Pihak Pertama</strong>
        (memuat nama, NIP/NIK, pangkat/golongan, jabatan dan alamat)</td></tr>
    <tr><td class="td-label">2.</td><td colspan="2">{{ $surat->kepada_eksternal ?? '..............................' }}, selanjutnya disebut <strong>Pihak Kedua</strong></td></tr>
</table>
<br>
<p>telah melaksanakan:</p>
<br>
<div style="margin-left:1cm;">{!! nl2br(e($surat->isi_ringkas)) !!}</div>
<br>
<p>Berita Acara ini dibuat dengan sesungguhnya dalam rangkap ...... untuk dipergunakan sebagaimana mestinya.</p>
@endsection
