<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    body { font-family: 'Helvetica', sans-serif; font-size: 9px; color: #111; }
    h2 { font-size: 14px; margin: 0 0 4px; }
    p.sub { font-size: 10px; color: #555; margin: 0 0 16px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1a1a1a; color: #fff; padding: 6px 8px; text-align: left; font-size: 8px; text-transform: uppercase; }
    td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
    tr:nth-child(even) td { background: #f9fafb; }
    .text-right { text-align: right; }
    .footer { margin-top: 20px; font-size: 9px; color: #888; text-align: right; }
</style>
</head>
<body>
<h2>Data Perusahaan / Partner</h2>
<p class="sub">Diekspor pada {{ now()->translatedFormat('d F Y, H:i') }} &bull; Total: {{ $perusahaans->count() }} perusahaan</p>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>PIC</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>NPWP</th>
            <th class="text-right">Jumlah Proyek</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perusahaans as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->jenis === 'perusahaan' ? 'Perusahaan' : 'Partner' }}</td>
            <td>{{ $p->pic ?? '-' }}</td>
            <td>{{ $p->telepon ?? '-' }}</td>
            <td>{{ $p->email ?? '-' }}</td>
            <td>{{ $p->npwp ?? '-' }}</td>
            <td class="text-right">{{ $p->proyeks()->count() }}</td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center; padding: 20px;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="footer">TukangAja &mdash; {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
