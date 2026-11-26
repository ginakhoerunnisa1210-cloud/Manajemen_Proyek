<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 7.5px; color: #111; }
    .page { padding: 14px 16px; }
    .judul { text-align: center; margin-bottom: 14px; }
    .judul h2 { font-size: 12px; font-weight: bold; text-transform: uppercase; }
    .judul p  { font-size: 9px; }
    table.kurva { width: 100%; border-collapse: collapse; }
    table.kurva th { background: #ddd; font-size: 7px; padding: 3px 2px; border: 1px solid #aaa; text-align: center; }
    table.kurva td { padding: 2px 3px; border: 1px solid #ccc; vertical-align: middle; white-space: nowrap; }
    .row-rencana   td { background: #fff; }
    .row-realisasi td { background: #fff9f9; color: #cc0000; }
    .row-footer-r  td { background: #dbeafe; font-weight: bold; }
    .row-footer-rk td { background: #bfdbfe; font-weight: bold; }
    .row-footer-a  td { background: #fee2e2; font-weight: bold; color: #cc0000; }
    .row-footer-ak td { background: #fecaca; font-weight: bold; color: #cc0000; }
    .row-footer-d  td { background: #f0f0f0; font-weight: bold; }
    .libur-col     { background: #fca5a5 !important; }
    .text-center   { text-align: center; }
    .text-right    { text-align: right; }
    .pos-dev       { color: #16a34a; }
    .neg-dev       { color: #dc2626; }
</style>
</head>
<body>
<div class="page">
    @include('rab.pdf._kop')

    <div class="judul">
        <h2>Kurva - S</h2>
        <p>{{ strtoupper($proyek->nama) }}</p>
        <p>{{ now()->format('Y') }}</p>
    </div>

    <table class="kurva">
        <thead>
            <tr>
                <th style="width:18%">Deskripsi Pekerjaan</th>
                <th style="width:8%">Jumlah (Rp)</th>
                <th style="width:5%">Bobot %</th>
                <th style="width:7%">R / A</th>
                @foreach($minggus as $m)
                <th class="{{ $m->is_libur ? 'libur-col' : '' }}" style="width:{{ max(3, floor(60/max(1,$minggus->count()))) }}%">
                    {{ $m->label ?: "M{$m->minggu_ke}" }}
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $totalRab = $items->sum('jumlah'); @endphp
            @foreach($items as $item)
            @php $bobot = $totalRab > 0 ? round((float)$item->jumlah / $totalRab * 100, 2) : 0; @endphp
            <tr class="row-rencana">
                <td rowspan="2">{{ $item->uraian_pekerjaan }}<br/><small style="color:#888;">{{ $item->kategori }}</small></td>
                <td rowspan="2" class="text-right">{{ number_format($item->jumlah/1000000,1,',','.') }}Jt</td>
                <td rowspan="2" class="text-center">{{ $bobot }}%</td>
                <td style="font-weight:bold;color:#1a1a2e;">Rencana</td>
                @foreach($minggus as $m)
                @php $val = $bobotMap[$item->id][$m->minggu_ke]['rencana'] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }}">
                    {{ $val > 0 ? number_format($val,2).'%' : '' }}
                </td>
                @endforeach
            </tr>
            <tr class="row-realisasi">
                <td style="font-weight:bold;color:#cc0000;">Realisasi</td>
                @foreach($minggus as $m)
                @php $val = $bobotMap[$item->id][$m->minggu_ke]['realisasi'] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }}">
                    {{ $val > 0 ? number_format($val,2).'%' : '' }}
                </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="row-footer-r">
                <td colspan="4" style="text-align:right;font-size:7px;">RENCANA PEKERJAAN</td>
                @foreach($minggus as $m)
                @php $v = $perMinggu[$m->minggu_ke]['rencana'] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }}">{{ number_format($v,2) }}%</td>
                @endforeach
            </tr>
            <tr class="row-footer-rk">
                <td colspan="4" style="text-align:right;font-size:7px;">RENCANA KUMULATIF</td>
                @foreach($minggus as $m)
                @php $v = $kumulatifRencana[$m->minggu_ke] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }}">{{ number_format($v,2) }}%</td>
                @endforeach
            </tr>
            <tr class="row-footer-a">
                <td colspan="4" style="text-align:right;font-size:7px;">REALISASI PEKERJAAN</td>
                @foreach($minggus as $m)
                @php $v = $perMinggu[$m->minggu_ke]['realisasi'] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }}">{{ number_format($v,2) }}%</td>
                @endforeach
            </tr>
            <tr class="row-footer-ak">
                <td colspan="4" style="text-align:right;font-size:7px;">REALISASI KUMULATIF</td>
                @foreach($minggus as $m)
                @php $v = $kumulatifRealisasi[$m->minggu_ke] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }}">{{ number_format($v,2) }}%</td>
                @endforeach
            </tr>
            <tr class="row-footer-d">
                <td colspan="4" style="text-align:right;font-size:7px;">DEVIASI</td>
                @foreach($minggus as $m)
                @php $v = $deviasi[$m->minggu_ke] ?? 0; @endphp
                <td class="text-center {{ $m->is_libur ? 'libur-col' : '' }} {{ $v < 0 ? 'neg-dev' : ($v > 0 ? 'pos-dev' : '') }}">
                    {{ $v != 0 ? ($v > 0 ? '+' : '').number_format($v,2).'%' : '0.00%' }}
                </td>
                @endforeach
            </tr>
        </tfoot>
    </table>
</div>
</body>
</html>
