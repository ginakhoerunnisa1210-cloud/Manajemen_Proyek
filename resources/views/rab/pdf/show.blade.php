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
    table.rab { width: 100%; border-collapse: collapse; }
    table.rab th {
        background: #e0e0e0;
        font-size: 9px;
        padding: 5px 6px;
        border: 1px solid #bbb;
        text-align: center;
    }
    table.rab td { padding: 4px 6px; border: 1px solid #ccc; vertical-align: top; }
    .row-item td   { background: #fff; }
    .row-total td  { background: #1a1a2e; color: #fff; font-weight: bold; font-size: 11px; }
    .text-right  { text-align: right; }
    .text-center { text-align: center; }
    .kategori-badge {
        display: inline-block;
        background: #e0e7ff;
        color: #1e3a8a;
        font-size: 8px;
        padding: 1px 5px;
        border-radius: 3px;
        font-weight: bold;
        text-transform: uppercase;
    }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop')

    <div class="judul">
        <h2>Rencana Anggaran Biaya (RAB)</h2>
        <p>{{ strtoupper($proyek->nama) }} &mdash; {{ $proyek->kode_proyek }}</p>
        <p>{{ now()->format('Y') }}</p>
    </div>

    <table class="rab">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th>Item Pekerjaan</th>
                <th style="width:9%">Volume</th>
                <th style="width:7%">Sat.</th>
                <th style="width:18%">Harga Satuan (Rp)</th>
                <th style="width:20%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
            <tr class="row-item">
                <td class="text-center">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</td>
                <td>
                    {{ $item->uraian_pekerjaan }}
                    <span class="kategori-badge">{{ $item->kategori }}</span>
                </td>
                <td class="text-center">{{ number_format($item->volume, 2, ',', '.') }}</td>
                <td class="text-center">{{ $item->satuan }}</td>
                <td class="text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:20px;color:#888;">Belum ada item RAB.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="row-total">
                <td colspan="5" class="text-right">TOTAL RAB</td>
                <td class="text-right">Rp {{ number_format($totalRab, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
</body>
</html>
