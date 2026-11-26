<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111; }
    .page { padding: 20px 24px; }
    .judul { text-align: center; margin-bottom: 18px; }
    .judul h2 { font-size: 13px; font-weight: bold; text-transform: uppercase; }
    .judul p  { font-size: 10px; }
    table.rab { width: 100%; border-collapse: collapse; }
    table.rab th { background: #e8e8e8; font-size: 9px; padding: 5px 6px; border: 1px solid #bbb; text-align: center; }
    table.rab td { padding: 4px 6px; border: 1px solid #ccc; vertical-align: middle; }
    .row-group td    { background: #f0f0f0; font-weight: bold; }
    .row-item td     { background: #fff; }
    .row-subtotal td { background: #f7f7f7; font-weight: bold; }
    .row-total td    { background: #1a1a2e; color: #fff; font-weight: bold; font-size: 11px; }
    .text-right  { text-align: right; }
    .text-center { text-align: center; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop')

    <div class="judul">
        <h2>Rencana Anggaran Biaya</h2>
        <p>Biaya Cut and Fill Lahan</p>
        <p>{{ strtoupper($proyek->nama) }}</p>
        <p>{{ now()->format('Y') }}</p>
    </div>

    <table class="rab">
        <thead>
            <tr>
                <th style="width:6%">No</th>
                <th>Deskripsi Pekerjaan</th>
                <th style="width:9%">Qty</th>
                <th style="width:7%">Unit</th>
                <th style="width:18%">Harga Satuan (Rp)</th>
                <th style="width:20%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $kelompok => $group)
            <tr class="row-group">
                <td>{{ $kelompok }}</td>
                <td colspan="5">{{ strtoupper($group['nama_kelompok']) }}</td>
            </tr>
            @foreach($group['items'] as $i => $item)
            <tr class="row-item">
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $item->uraian_pekerjaan }}</td>
                <td class="text-center">{{ number_format($item->qty, 2, ',', '.') }}</td>
                <td class="text-center">{{ $item->satuan }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="row-subtotal">
                <td colspan="5" class="text-right">JUMLAH {{ $kelompok }}</td>
                <td class="text-right">Rp {{ number_format($group['subtotal'], 0, ',', '.') }}</td>
            </tr>
            @endforeach

            <tr class="row-total">
                <td colspan="5" class="text-right">TOTAL</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>
</body>
</html>
