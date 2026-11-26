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
        background: #1e293b;
        color: #fff;
        font-size: 8.5px;
        padding: 5px 6px;
        border: 1px solid #bbb;
        text-align: center;
    }
    table.data td { padding: 4px 6px; border: 1px solid #ccc; vertical-align: top; }
    .text-right  { text-align: right; }
    .text-center { text-align: center; }
    .badge-submitted { background:#d1fae5;color:#065f46;padding:1px 5px;border-radius:3px;font-size:8px;font-weight:bold; }
    .badge-draft { background:#f3f4f6;color:#374151;padding:1px 5px;border-radius:3px;font-size:8px;font-weight:bold; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop', ['perusahaan' => $partner])

    <div class="judul">
        <h2>Daftar Laporan Harian Pekerjaan</h2>
        <p>Dicetak: {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:12%">No. Laporan</th>
                <th>Nama Proyek</th>
                <th style="width:14%">Tanggal</th>
                <th style="width:14%">Dibuat Oleh</th>
                <th style="width:10%">Cuaca</th>
                <th style="width:8%">Pekerja</th>
                <th style="width:10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $i => $lap)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">LH-{{ $lap->id }}</td>
                <td>{{ $lap->proyek->nama ?? '-' }}</td>
                <td class="text-center">{{ $lap->tanggal->format('d/m/Y') }}</td>
                <td>{{ $lap->pembuat->name ?? '-' }}</td>
                <td class="text-center">{{ $lap->cuaca ?? '-' }}</td>
                <td class="text-center">{{ $lap->jumlah_tenaga_kerja ?? 0 }}</td>
                <td class="text-center">
                    @if($lap->status === 'submitted')
                        <span class="badge-submitted">Terkirim</span>
                    @else
                        <span class="badge-draft">Draft</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:20px;color:#888;">Belum ada laporan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
