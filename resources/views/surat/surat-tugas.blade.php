@extends('surat._layout')

@section('judul-naskah')SURAT TUGAS@endsection
@section('nomor-naskah')Nomor {{ $surat->nomor_surat }}@endsection

@section('isi')
<p><strong>Dasar</strong> &nbsp;&nbsp; : {{ $surat->perihal }}</p>
<br>
<p>MEMERINTAHKAN:</p>
<br>
<p>Kepada :</p>
<table class="tabel-data">
    <tr><td class="td-label">Nama</td><td class="td-titik">:</td><td>{{ $surat->kepada_eksternal ?? '..............................' }}</td></tr>
    @if($surat->alamat_tujuan)
    <tr><td>Alamat</td><td>:</td><td>{{ $surat->alamat_tujuan }}</td></tr>
    @endif
</table>
<br>
<p>Untuk :</p>
<div style="margin-left: 1cm;">{!! nl2br(e($surat->isi_ringkas)) !!}</div>
<br>
<p>Demikian surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab.</p>
@endsection
