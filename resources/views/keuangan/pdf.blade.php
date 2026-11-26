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
    .badge-masuk { background:#d1fae5;color:#065f46;padding:1px 5px;border-radius:3px;font-size:8px;font-weight:bold;text-transform:uppercase; }
    .badge-keluar { background:#fee2e2;color:#991b1b;padding:1px 5px;border-radius:3px;font-size:8px;font-weight:bold;text-transform:uppercase; }
    .row-total td { background: #1a1a2e; color: #fff; font-weight: bold; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop', ['perusahaan' => $partner])

    <div class="judul">
        <h2>Laporan Keuangan</h2>
        <p>{{ now()->format('Y') }}</p>
        <p>Dicetak: {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:14%">Tanggal</th>
                <th>Proyek</th>
                <th style="width:14%">Jenis</th>
                <th style="width:16%">Kategori</th>
                <th style="width:20%">Jumlah (Rp)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $totalMasuk = 0; $totalKeluar = 0; @endphp
            @forelse($transaksis as $i => $item)
            @php
                if ($item->jenis === 'pemasukan') $totalMasuk += $item->jumlah;
                else $totalKeluar += $item->jumlah;
            @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $item->tanggal->format('d/m/Y') }}</td>
                <td>{{ $item->proyek->nama ?? 'Global' }}</td>
                <td class="text-center">
                    @if($item->jenis === 'pemasukan')
                        <span class="badge-masuk">Masuk</span>
                    @else
                        <span class="badge-keluar">Keluar</span>
                    @endif
                </td>
                <td>{{ $item->kategori }}</td>
                <td class="text-right">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:20px;color:#888;">Belum ada data transaksi.</td></tr>
            @endforelse
        </tbody>
        @if($transaksis->isNotEmpty())
        <tfoot>
            <tr class="row-total">
                <td colspan="5" class="text-right">Total Pemasukan</td>
                <td class="text-right">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr class="row-total">
                <td colspan="5" class="text-right">Total Pengeluaran</td>
                <td class="text-right">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr class="row-total">
                <td colspan="5" class="text-right">Saldo</td>
                <td class="text-right">Rp {{ number_format($totalMasuk - $totalKeluar, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
</body>
</html>
