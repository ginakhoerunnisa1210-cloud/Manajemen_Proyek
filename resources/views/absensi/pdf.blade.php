<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #111; }
    .page { padding: 20px 24px; }
    .judul { text-align: center; margin-bottom: 16px; }
    .judul h2 { font-size: 13px; font-weight: bold; text-transform: uppercase; }
    .judul p  { font-size: 10px; margin-top: 2px; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th {
        background: #1e293b;
        color: #fff;
        font-size: 8px;
        padding: 4px 5px;
        border: 1px solid #bbb;
        text-align: center;
    }
    table.data td { padding: 3px 5px; border: 1px solid #ccc; vertical-align: top; }
    .text-right  { text-align: right; }
    .text-center { text-align: center; }
    .s-hadir  { background: #f0fdf4; }
    .s-sakit  { background: #fefce8; }
    .s-izin   { background: #eff6ff; }
    .s-alpha  { background: #fff1f2; }
    .row-total td { background: #1a1a2e; color: #fff; font-weight: bold; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop', ['perusahaan' => $partner])

    <div class="judul">
        <h2>Rekap Absensi Pekerja</h2>
        <p>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</p>
        <p>Dicetak: {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:14%">Tanggal</th>
                <th>Nama Pekerja</th>
                <th style="width:12%">Peran</th>
                <th>Proyek</th>
                <th style="width:10%">Status</th>
                <th style="width:9%">Jam Masuk</th>
                <th style="width:9%">Jam Keluar</th>
                <th style="width:9%">Lembur</th>
                <th style="width:14%">Total Upah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalUpah = 0; @endphp
            @forelse($absensis as $i => $a)
            @php
                $totalUpah += $a->upah_hari_ini;
                $rowClass = match($a->status) {
                    'hadir' => 's-hadir',
                    'sakit' => 's-sakit',
                    'izin'  => 's-izin',
                    'alpha' => 's-alpha',
                    default => '',
                };
            @endphp
            <tr class="{{ $rowClass }}">
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $a->tanggal->format('d/m/Y') }}</td>
                <td>{{ $a->nama_pekerja }}</td>
                <td>{{ $a->peran ?? '-' }}</td>
                <td>{{ $a->proyek->nama ?? '-' }}</td>
                <td class="text-center">{{ strtoupper($a->status) }}</td>
                <td class="text-center">{{ $a->jam_masuk ?? '-' }}</td>
                <td class="text-center">{{ $a->jam_keluar ?? '-' }}</td>
                <td class="text-center">{{ $a->lembur_label }}</td>
                <td class="text-right">{{ number_format($a->upah_hari_ini, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="10" style="text-align:center;padding:20px;color:#888;">Belum ada data absensi.</td></tr>
            @endforelse
        </tbody>
        @if($absensis->isNotEmpty())
        <tfoot>
            <tr class="row-total">
                <td colspan="9" class="text-right">Total Upah</td>
                <td class="text-right">Rp {{ number_format($totalUpah, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
</body>
</html>
