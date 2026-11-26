<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #111; }
    h2 { font-size: 14px; margin: 0 0 4px; }
    p.sub { font-size: 10px; color: #555; margin: 0 0 16px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1a1a1a; color: #fff; padding: 6px 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
    td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
    tr:nth-child(even) td { background: #f9fafb; }
    .badge-rendah { color: #cc0000; font-weight: bold; }
    .badge-aman { color: #15803d; }
    .text-right { text-align: right; }
    .footer { margin-top: 20px; font-size: 9px; color: #888; text-align: right; }
</style>
</head>
<body>
<h2>Data Barang / Gudang</h2>
<p class="sub">Diekspor pada {{ now()->translatedFormat('d F Y, H:i') }} &bull; Total: {{ $barangs->count() }} item</p>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th class="text-right">Stok</th>
            <th class="text-right">Min. Stok</th>
            <th>Lokasi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $i => $b)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->kategori ?? '-' }}</td>
            <td>{{ $b->satuan }}</td>
            <td class="text-right">{{ number_format($b->stok, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($b->stok_minimum, 0, ',', '.') }}</td>
            <td>{{ $b->lokasi_gudang ?? '-' }}</td>
            <td class="{{ $b->stok <= $b->stok_minimum ? 'badge-rendah' : 'badge-aman' }}">
                {{ $b->stok <= $b->stok_minimum ? 'STOK RENDAH' : 'AMAN' }}
            </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center; padding: 20px;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="footer">TukangAja &mdash; {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
