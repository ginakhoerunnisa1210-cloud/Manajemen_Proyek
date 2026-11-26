<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111; }
    .page { padding: 28px 32px; }

    /* Kop */
    .kop { border-bottom: 2px solid #111; padding-bottom: 10px; margin-bottom: 18px; }

    /* Judul slip */
    .slip-title { text-align: right; margin-bottom: 18px; }
    .slip-title h2 { font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; }
    .slip-title p  { font-size: 9px; color: #555; margin-top: 2px; }

    /* Section header */
    .section-title {
        font-size: 9px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1.5px solid #111;
        padding-bottom: 4px;
        margin-bottom: 8px;
        margin-top: 16px;
    }

    /* Rows */
    table.rows { width: 100%; border-collapse: collapse; }
    table.rows td { padding: 5px 0; font-size: 10px; border-bottom: 1px dashed #e5e7eb; }
    table.rows td:first-child { color: #374151; width: 55%; }
    table.rows td:last-child  { text-align: right; font-weight: 500; }
    table.rows tr:last-child td { border-bottom: none; }

    /* Totals */
    table.totals { width: 100%; border-collapse: collapse; margin-top: 12px; border-top: 1.5px solid #111; padding-top: 8px; }
    table.totals td { padding: 5px 0; font-size: 10.5px; font-weight: bold; }
    table.totals td:last-child { text-align: right; }

    /* Gaji bersih box */
    .bersih-box {
        background: #111;
        color: #fff;
        padding: 12px 16px;
        margin-top: 10px;
        display: table;
        width: 100%;
    }
    .bersih-box td { color: #fff; font-weight: bold; }
    .bersih-box td:first-child { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
    .bersih-box td:last-child  { text-align: right; font-size: 18px; }

    /* Terbilang */
    .terbilang { font-size: 8.5px; color: #374151; margin-top: 6px; font-style: italic; }

    /* Tanda tangan */
    .ttd-wrap { display: table; width: 100%; margin-top: 32px; }
    .ttd-box  { display: table-cell; width: 33%; text-align: center; padding: 0 8px; font-size: 9px; }
    .ttd-line { border-top: 1px solid #9ca3af; margin-top: 48px; padding-top: 5px; color: #374151; }

    /* Footer */
    .footer { margin-top: 20px; border-top: 1px solid #e5e7eb; padding-top: 7px; font-size: 7.5px; color: #9ca3af; text-align: center; }
</style>
</head>
<body>
<div class="page">

    {{-- Kop Surat --}}
    @include('rab.pdf._kop', ['perusahaan' => $perusahaan])

    {{-- Judul --}}
    <div class="slip-title">
        <h2>Slip Gaji</h2>
        <p>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</p>
    </div>

    {{-- INFORMASI KARYAWAN --}}
    <div class="section-title">Informasi Karyawan</div>
    <table class="rows">
        <tr>
            <td>Nama Karyawan</td>
            <td>{{ $namaKaryawan }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>{{ $jabatan }}</td>
        </tr>
        <tr>
            <td>Proyek</td>
            <td>{{ $proyekNama }}</td>
        </tr>
        <tr>
            <td>Periode</td>
            <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</td>
        </tr>
    </table>

    {{-- RINCIAN PENGHASILAN --}}
    <div class="section-title">Rincian Penghasilan</div>
    <table class="rows">
        <tr>
            <td>Upah harian</td>
            <td>Rp{{ number_format($pekerja->tarif_harian ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Jumlah hari hadir</td>
            <td>{{ $totalHadir }} hari</td>
        </tr>
        <tr>
            <td>Total gaji berdasarkan kehadiran</td>
            <td>Rp{{ number_format($upahPokok, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Jam lembur</td>
            <td>
                @if($jamLembur > 0 || $menitLembur > 0)
                    {{ $jamLembur > 0 ? $jamLembur . ' jam' : '' }}{{ $menitLembur > 0 ? ' ' . $menitLembur . ' mnt' : '' }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td>Upah lembur</td>
            <td>Rp{{ number_format($upahLembur, 0, ',', '.') }}</td>
        </tr>
    </table>

    {{-- RINCIAN POTONGAN --}}
    @if($potongan->isNotEmpty())
    <div class="section-title">Rincian Potongan</div>
    <table class="rows">
        @foreach($potongan as $pot)
        <tr>
            <td>{{ $pot['nama'] }}</td>
            <td>Rp{{ number_format($pot['jumlah'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    @endif

    {{-- TOTAL --}}
    <table class="totals">
        <tr>
            <td>Total Penghasilan</td>
            <td>Rp{{ number_format($totalPenghasilan, 0, ',', '.') }}</td>
        </tr>
        @if($potongan->isNotEmpty())
        <tr>
            <td>Total Potongan</td>
            <td>Rp{{ number_format($totalPotongan, 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    {{-- TOTAL GAJI BERSIH --}}
    <table class="bersih-box">
        <tr>
            <td>Total Gaji Bersih</td>
            <td>Rp{{ number_format($totalGajiBersih, 0, ',', '.') }}</td>
        </tr>
    </table>

    {{-- Terbilang / Catatan --}}
    @if(!empty($catatan))
    <p class="terbilang">Terbilang: {{ $catatan }}</p>
    @endif

    {{-- Tanda Tangan --}}
    <div class="ttd-wrap">
        <div class="ttd-box">
            <div class="ttd-line">Penerima</div>
            <div style="margin-top:3px;font-size:9px;">{{ $namaKaryawan }}</div>
        </div>
        <div class="ttd-box">
            <div class="ttd-line">Mengetahui</div>
            <div style="margin-top:3px;font-size:9px;">Project Manager</div>
        </div>
        <div class="ttd-box">
            <div class="ttd-line">Menyetujui</div>
            <div style="margin-top:3px;font-size:9px;">Pimpinan</div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Dicetak: {{ now()->translatedFormat('d F Y, H:i') }}
        &nbsp;|&nbsp; {{ $perusahaan?->nama ?? config('app.name') }}
        &nbsp;|&nbsp; Dokumen ini sah tanpa tanda tangan basah apabila dicetak dari sistem.
    </div>

</div>
</body>
</html>
