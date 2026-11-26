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
    .aktif { color: #1d4ed8; font-weight: bold; }
    .nonaktif { color: #6b7280; }
    .wajah-ok { color: #15803d; }
    .wajah-no { color: #d97706; }
    .text-right { text-align: right; }
    .footer { margin-top: 20px; font-size: 9px; color: #888; text-align: right; }
</style>
</head>
<body>
<h2>Data Pekerja</h2>
<p class="sub">Diekspor pada {{ now()->translatedFormat('d F Y, H:i') }} &bull; Total: {{ $pekerjas->count() }} orang</p>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Peran</th>
            <th>Proyek</th>
            <th>No. Telepon</th>
            <th class="text-right">Tarif Harian</th>
            <th>Status</th>
            <th>Wajah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pekerjas as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->peran ?? '-' }}</td>
            <td>{{ $p->proyek->nama ?? '-' }}</td>
            <td>{{ $p->no_telepon ?? '-' }}</td>
            <td class="text-right">{{ $p->tarif_harian ? 'Rp ' . number_format($p->tarif_harian, 0, ',', '.') : '-' }}</td>
            <td class="{{ $p->aktif ? 'aktif' : 'nonaktif' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="{{ $p->wajah_terdaftar ? 'wajah-ok' : 'wajah-no' }}">{{ $p->wajah_terdaftar ? 'Terdaftar' : 'Belum' }}</td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center; padding: 20px;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="footer">TukangAja &mdash; {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
