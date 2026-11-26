<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111; }
    .page { padding: 20px 24px; }
    .judul { text-align: center; margin-bottom: 16px; }
    .judul h2 { font-size: 13px; font-weight: bold; text-transform: uppercase; }
    .judul p  { font-size: 10px; margin-top: 2px; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th {
        background: #e0e0e0;
        font-size: 9px;
        padding: 5px 6px;
        border: 1px solid #bbb;
        text-align: center;
    }
    table.data td { padding: 4px 6px; border: 1px solid #ccc; vertical-align: top; }
    .text-right  { text-align: right; }
    .text-center { text-align: center; }
    .row-total td { background: #1a1a2e; color: #fff; font-weight: bold; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop', ['perusahaan' => $proyek->perusahaan])

    <div class="judul">
        <h2>Laporan Monitoring Progress</h2>
        <p>{{ strtoupper($proyek->nama) }} &mdash; {{ $proyek->kode_proyek }}</p>
        <p>Dicetak: {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:20%">Tanggal</th>
                <th style="width:20%">Rencana (%)</th>
                <th style="width:20%">Realisasi (%)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($updates as $i => $update)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $update->tanggal->format('d/m/Y') }}</td>
                <td class="text-center">{{ number_format($update->rencana_percent, 2, ',', '.') }}%</td>
                <td class="text-center">{{ number_format($update->realisasi_percent, 2, ',', '.') }}%</td>
                <td>{{ $update->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;padding:20px;color:#888;">Belum ada data progress.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
