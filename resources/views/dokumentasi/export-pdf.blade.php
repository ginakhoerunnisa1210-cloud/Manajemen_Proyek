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
    .footer { margin-top: 20px; font-size: 9px; color: #888; text-align: right; }
</style>
</head>
<body>
<h2>Daftar Dokumentasi Proyek</h2>
<p class="sub">Diekspor pada {{ now()->translatedFormat('d F Y, H:i') }} &bull; Total: {{ $dokumens->count() }} dokumen</p>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Proyek</th>
            <th>Tanggal</th>
            <th>Tipe File</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dokumens as $i => $d)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $d->judul }}</td>
            <td>{{ $d->kategori ?? '-' }}</td>
            <td>{{ $d->proyek->nama ?? '-' }}</td>
            <td>{{ $d->tanggal ? $d->tanggal->translatedFormat('d M Y') : '-' }}</td>
            <td>{{ strtoupper(pathinfo($d->file_path ?? '', PATHINFO_EXTENSION)) ?: '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; padding: 20px;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="footer">TukangAja &mdash; {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
