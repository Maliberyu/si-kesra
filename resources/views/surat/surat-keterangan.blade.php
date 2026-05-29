@extends('surat._layout')

@section('judul-naskah')SURAT KETERANGAN@endsection
@section('nomor-naskah')Nomor {{ $surat->nomor_surat }}@endsection

@section('isi')
@php
    $namaTtd    = $surat->nama_penandatangan ?: ($desa->kepala_desa ?? '');
    $jabatanTtd = $surat->jabatan_penandatangan ?: ($desa->jabatan_kepala_desa ?? 'Kepala Desa');
    $nipTtd     = $surat->nip_penandatangan ?: ($desa->nip_kepala_desa ?? '');
@endphp
<p>Yang bertanda tangan di bawah ini:</p>
<br>
<table class="tabel-data">
    <tr><td class="td-label">nama</td><td class="td-titik">:</td><td>{{ $namaTtd ?: '............................' }}</td></tr>
    <tr><td>jabatan</td><td>:</td><td>{{ $jabatanTtd }}</td></tr>
    @if($nipTtd)<tr><td>NIP</td><td>:</td><td>{{ $nipTtd }}</td></tr>@endif
</table>
<br>
<p>dengan ini menerangkan bahwa:</p>
<br>
{!! nl2br(e($surat->isi_ringkas)) !!}
<br>
<p>Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
@endsection
