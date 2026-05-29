{{-- resources/views/surat/print.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $surat->nomor_surat }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }
        .kop {
            text-align: center;
            margin-bottom: 24px;
        }
        .kop h1 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
        }
        .kop h2 {
            font-size: 14pt;
            font-weight: bold;
            margin: 4px 0;
        }
        .garis-ganda {
            border-top: 3px double #000;
            height: 4px;
            margin: 6px auto;
            width: 80%;
        }
        .nomor-surat {
            text-align: right;
            margin-bottom: 16px;
        }
        .judul-surat {
            text-align: center;
            font-weight: bold;
            margin: 16px 0;
            text-transform: uppercase;
        }
        .isi-surat {
            margin: 16px 0;
            line-height: 1.6;
            text-align: justify;
        }
        .ttd {
            float: right;
            margin-top: 48px;
            text-align: center;
        }
        .clear { clear: both; }
    </style>
</head>
<body>
    <!-- KOP SURAT -->
    <div class="kop">
        <h1>PEMERINTAH DESA {{ strtoupper($desa->nama ?? '...') }}</h1>
        <h2>KECAMATAN {{ strtoupper($desa->kecamatan ?? '...') }}, {{ strtoupper($desa->kabupaten ?? '...') }}</h2>
        <div class="garis-ganda"></div>
    </div>

    <!-- NOMOR SURAT -->
    <div class="nomor-surat">Nomor: {{ $surat->nomor_surat }}</div>

    <!-- JUDUL SURAT -->
    <div class="judul-surat">
        {{ optional($surat->jenisNaskah)->nama ?? 'SURAT' }}
    </div>

    <!-- ISI SURAT -->
    <div class="isi-surat">
        {!! nl2br(e($surat->isi_ringkas)) !!}
    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        {{ $desa->kabupaten ?? '...' }}, 
        {{ \Carbon\Carbon::parse($surat->tanggal_surat)->locale('id')->isoFormat('D MMMM Y') }}<br>
        @if($surat->dariUser)
            {{ $surat->dariUser->jabatan ?? 'Kepala Desa' }}<br><br><br><br>
            <u>{{ $surat->dariUser->name }}</u><br>
            @if($surat->dariUser->nip)
                NIP. {{ $surat->dariUser->nip }}
            @endif
        @else
            Kepala Desa<br><br><br><br>
            <u>............................</u>
        @endif
    </div>
    <div class="clear"></div>
</body>
</html>