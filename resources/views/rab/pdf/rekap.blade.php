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
    table.rab td { padding: 4px 6px; border: 1px solid #ccc; vertical-align: top; }
    .row-group td { background: #f0f0f0; font-weight: bold; }
    .row-item td   { background: #fff; }
    .row-subtotal td { background: #f7f7f7; font-weight: bold; }
    .row-total td  { background: #1a1a2e; color: #fff; font-weight: bold; font-size: 11px; }
    .row-bulatkan td { background: #eee; font-weight: bold; }
    .text-right { text-align: right; }
    .note { margin-top: 14px; font-size: 8.5px; color: #666; font-style: italic; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop')

    <div class="judul">
        <h2>Rekapitulasi Rencana Anggaran Biaya</h2>
        <p>{{ strtoupper($proyek->nama) }}</p>
        <p>{{ now()->format('Y') }}</p>
    </div>

    <table class="rab">
        <thead>
            <tr>
                <th style="width:8%">No</th>
                <th>Deskripsi Pekerjaan</th>
                <th style="width:26%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grupNo = 'A'; @endphp
            @foreach($grouped as $group)
                <tr class="row-group">
                    <td>{{ $grupNo }}</td>
                    <td colspan="2">{{ strtoupper($group['kategori']) }}</td>
                </tr>
                @php $subNo = 'I'; $romanMap = ['I'=>'II','II'=>'III','III'=>'IV','IV'=>'V','V'=>'VI','VI'=>'VII','VII'=>'VIII']; @endphp
                @foreach($group['items'] as $item)
                <tr class="row-item">
                    <td style="padding-left:16px;">{{ $subNo }}</td>
                    <td>{{ $item->uraian_pekerjaan }}</td>
                    <td class="text-right">Rp {{ number_format($item->jumlah, 2, ',', '.') }}</td>
                </tr>
                @php $subNo = $romanMap[$subNo] ?? $subNo.'I'; @endphp
                @endforeach
                <tr class="row-subtotal">
                    <td colspan="2" class="text-right">Rp</td>
                    <td class="text-right">Rp {{ number_format($group['subtotal'], 2, ',', '.') }}</td>
                </tr>
                @php $grupNo = chr(ord($grupNo)+1); @endphp
            @endforeach

            <tr class="row-total">
                <td colspan="2" class="text-right">TOTAL</td>
                <td class="text-right">Rp {{ number_format($totalRab, 2, ',', '.') }}</td>
            </tr>
            <tr class="row-bulatkan">
                <td colspan="2" class="text-right">DIBULATKAN</td>
                <td class="text-right">Rp {{ number_format($totalRabBulatkan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <p class="note">Note : Nilai RAB dapat berubah berdasarkan keadaan lapangan, gambar desain dan gambar kerja baru yang sudah disetujui.</p>
</div>
</body>
</html>
