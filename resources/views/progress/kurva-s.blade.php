@extends('layouts.app')

@section('title', 'Kurva S')
@section('page-title', 'Kurva S')
@section('back-url', route('progress.show', $proyek))

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
        <div>
            <nav class="flex gap-2 text-on-surface-variant font-label-caps text-label-caps mb-2">
                <a href="{{ route('proyek.index') }}" class="hover:text-primary">PROYEK</a>
                <span>/</span>
                <a href="{{ route('proyek.show', $proyek) }}" class="hover:text-primary">{{ strtoupper($proyek->nama) }}</a>
                <span>/</span>
                <a href="{{ route('progress.show', $proyek) }}" class="hover:text-primary">PROGRESS</a>
                <span>/</span>
                <span class="text-primary">KURVA S</span>
            </nav>
            <h2 class="font-headline-md text-headline-md text-primary">{{ $proyek->nama }}</h2>
            <p class="text-sm text-on-surface-variant mt-1">Visualisasi rencana vs realisasi • <span id="last-update-label">memuat...</span></p>
        </div>
        <div class="flex gap-2 items-center">
            <span id="live-dot" class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" title="Auto-refresh aktif"></span>
            <span class="text-xs text-on-surface-variant">Live</span>
            <a href="{{ route('progress.show', $proyek) }}"
               class="ml-2 px-4 py-2 border border-outline-variant text-sm font-bold flex items-center gap-2 hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-sm">table_chart</span>INPUT DATA
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-surface-container-lowest border border-surface-variant p-5">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">PROGRESS SAAT INI</p>
            <p class="text-3xl font-bold text-primary" id="card-realisasi">—</p>
            <div class="w-full h-1.5 bg-surface-container-high rounded-full mt-3 overflow-hidden">
                <div id="bar-realisasi" class="h-full bg-primary rounded-full transition-all duration-700" style="width:0%"></div>
            </div>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant p-5">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">RENCANA TARGET</p>
            <p class="text-3xl font-bold text-on-surface" id="card-rencana">—</p>
            <div class="w-full h-1.5 bg-surface-container-high rounded-full mt-3 overflow-hidden">
                <div id="bar-rencana" class="h-full bg-blue-400 rounded-full transition-all duration-700" style="width:0%"></div>
            </div>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant p-5">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">DEVIASI</p>
            <div class="flex items-baseline gap-2">
                <p class="text-3xl font-bold" id="card-deviasi">—</p>
                <span class="material-symbols-outlined" id="card-deviasi-icon">trending_flat</span>
            </div>
            <span id="card-status" class="mt-3 inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-surface-container-low text-on-surface-variant">-</span>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant p-5">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">SISA WAKTU</p>
            <p class="text-xl font-bold text-primary leading-tight">{{ $sisaLabel ?? '-' }}</p>
            <p class="text-xs text-on-surface-variant mt-2">
                Deadline: {{ optional($proyek->tanggal_selesai)->translatedFormat('d M Y') ?? '-' }}
            </p>
        </div>
    </div>

    {{-- Grafik Kurva S --}}
    <div class="bg-surface-container-lowest border border-surface-variant p-6 md:p-8 mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
            <h3 class="font-bold text-on-surface text-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">show_chart</span>
                Kurva S — Rencana vs Realisasi
            </h3>
            <div class="flex gap-5">
                <div class="flex items-center gap-2">
                    <svg width="28" height="10"><line x1="0" y1="5" x2="28" y2="5" stroke="#3b82f6" stroke-width="2.5" stroke-dasharray="5,3"/></svg>
                    <span class="text-xs font-label-caps">RENCANA</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg width="28" height="10"><line x1="0" y1="5" x2="28" y2="5" stroke="#059669" stroke-width="2.5"/></svg>
                    <span class="text-xs font-label-caps">REALISASI</span>
                </div>
            </div>
        </div>

        <div id="chart-empty" class="hidden flex-col items-center justify-center h-[300px] text-on-surface-variant">
            <span class="material-symbols-outlined text-[48px] mb-3">show_chart</span>
            <p class="font-bold">Belum ada data progress</p>
            <p class="text-sm mt-1">Tambahkan data di halaman
                <a href="{{ route('progress.show', $proyek) }}" class="text-primary font-bold hover:underline">Progress</a>
            </p>
        </div>

        <div id="chart-wrap" class="relative pl-10">
            <div class="absolute left-0 top-0 bottom-8 flex flex-col justify-between text-[10px] text-on-surface-variant font-mono">
                <span>100%</span><span>80%</span><span>60%</span><span>40%</span><span>20%</span><span>0%</span>
            </div>
            <svg id="kurva-svg" class="w-full h-[300px]" preserveAspectRatio="none" viewBox="0 0 900 300">
                {{-- Grid horizontal --}}
                @for($g = 0; $g <= 5; $g++)
                <line x1="0" x2="900" y1="{{ $g * 60 }}" y2="{{ $g * 60 }}" stroke="#e5e7eb" stroke-width="1"/>
                @endfor
                <polyline id="line-rencana"   points="" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-dasharray="6,3"/>
                <polyline id="line-realisasi" points="" fill="none" stroke="#059669" stroke-width="2.5"/>
                <g id="dots-rencana"></g>
                <g id="dots-realisasi"></g>
                <g id="grid-vertical"></g>
                <text id="chart-no-data" font-family="Hanken Grotesk" font-size="14" x="350" y="150" fill="#94a3b8" class="hidden">Belum ada data progress</text>
            </svg>
            <div id="x-labels" class="flex justify-between font-label-caps text-[10px] text-on-surface-variant px-1 pt-2"></div>
        </div>
    </div>

    {{-- Tabel Ringkasan --}}
    <div class="bg-surface-container-lowest border border-surface-variant overflow-hidden">
        <div class="p-5 border-b border-surface-variant">
            <h3 class="font-bold text-on-surface">Ringkasan Kumulatif per Minggu</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-container-low">
                    <tr>
                        <th class="px-5 py-3 font-label-caps text-label-caps text-on-surface-variant">MINGGU</th>
                        <th class="px-5 py-3 font-label-caps text-label-caps text-on-surface-variant">PERIODE</th>
                        <th class="px-5 py-3 font-label-caps text-label-caps text-on-surface-variant text-right">RENCANA</th>
                        <th class="px-5 py-3 font-label-caps text-label-caps text-on-surface-variant text-right">REALISASI</th>
                        <th class="px-5 py-3 font-label-caps text-label-caps text-on-surface-variant text-right">DEVIASI</th>
                        <th class="px-5 py-3 font-label-caps text-label-caps text-on-surface-variant text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody id="summary-tbody" class="divide-y divide-surface-container-low"></tbody>
            </table>
        </div>
    </div>

</div>

<script>
const DATA_URL = "{{ route('progress.data', $proyek) }}";

async function loadAndRender() {
    try {
        const res  = await fetch(DATA_URL, { headers: { Accept: 'application/json' } });
        const json = await res.json();
        const data = json.updates;

        renderCards(data);
        renderChart(data);
        renderTable(data);

        const now = new Date();
        document.getElementById('last-update-label').textContent =
            'diperbarui ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    } catch (e) {
        console.error('Gagal memuat data kurva S:', e);
    }
}

function renderCards(data) {
    const last = data[data.length - 1];
    const real = last ? last.realisasi_percent : 0;
    const ren  = last ? last.rencana_percent   : 0;
    const dev  = real - ren;

    document.getElementById('card-realisasi').textContent = real.toFixed(2) + '%';
    document.getElementById('card-rencana').textContent   = ren.toFixed(2)  + '%';
    document.getElementById('bar-realisasi').style.width  = real + '%';
    document.getElementById('bar-rencana').style.width    = ren  + '%';

    const devEl   = document.getElementById('card-deviasi');
    const iconEl  = document.getElementById('card-deviasi-icon');
    const statEl  = document.getElementById('card-status');
    devEl.textContent  = (dev >= 0 ? '+' : '') + dev.toFixed(2) + '%';
    devEl.className    = 'text-3xl font-bold ' + (dev < 0 ? 'text-error' : 'text-emerald-600');
    iconEl.textContent = dev < 0 ? 'trending_down' : (dev > 0 ? 'trending_up' : 'trending_flat');
    iconEl.className   = dev < 0 ? 'text-error material-symbols-outlined' : 'text-emerald-600 material-symbols-outlined';

    const statusLabel = dev < -2 ? 'DELAYED' : (dev < 0 ? 'WARNING' : 'ON TRACK');
    const statusClass = dev < -2
        ? 'bg-red-100 text-red-700'
        : (dev < 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');
    statEl.textContent = statusLabel;
    statEl.className   = 'mt-3 inline-block px-2 py-0.5 rounded text-[10px] font-bold ' + statusClass;
}

function renderChart(data) {
    const empty = document.getElementById('chart-empty');
    const wrap  = document.getElementById('chart-wrap');

    if (data.length === 0) {
        empty.classList.remove('hidden');
        empty.style.display = 'flex';
        wrap.style.display  = 'none';
        return;
    }
    empty.classList.add('hidden');
    empty.style.display = '';
    wrap.style.display  = '';

    const W = 900, H = 300;
    const n = Math.max(1, data.length - 1);

    const rPts = data.map((u, i) => `${(i/n)*W},${H - (u.rencana_percent/100)*H}`).join(' ');
    const aPts = data.map((u, i) => `${(i/n)*W},${H - (u.realisasi_percent/100)*H}`).join(' ');

    document.getElementById('line-rencana').setAttribute('points', rPts);
    document.getElementById('line-realisasi').setAttribute('points', aPts);

    // Grid vertikal
    const gv = document.getElementById('grid-vertical');
    gv.innerHTML = data.map((_, i) =>
        `<line x1="${(i/n)*W}" x2="${(i/n)*W}" y1="0" y2="300" stroke="#f3f4f6" stroke-width="1"/>`
    ).join('');

    // Titik
    const SVG_NS = 'http://www.w3.org/2000/svg';
    const dr = document.getElementById('dots-rencana');
    const da = document.getElementById('dots-realisasi');
    dr.innerHTML = '';
    da.innerHTML = '';
    data.forEach((u, i) => {
        const x  = (i/n)*W;
        const yr = H - (u.rencana_percent/100)*H;
        const ya = H - (u.realisasi_percent/100)*H;

        const cr = document.createElementNS(SVG_NS, 'circle');
        cr.setAttribute('cx', x); cr.setAttribute('cy', yr); cr.setAttribute('r', 4);
        cr.setAttribute('fill', 'white'); cr.setAttribute('stroke', '#3b82f6'); cr.setAttribute('stroke-width', 2);
        dr.appendChild(cr);

        const ca = document.createElementNS(SVG_NS, 'circle');
        ca.setAttribute('cx', x); ca.setAttribute('cy', ya); ca.setAttribute('r', 4);
        ca.setAttribute('fill', '#059669'); ca.setAttribute('stroke', 'white'); ca.setAttribute('stroke-width', 2);
        da.appendChild(ca);
    });

    // Label X
    document.getElementById('x-labels').innerHTML = data.map((_, i) =>
        `<span style="min-width:0" class="text-center">M${i+1}</span>`
    ).join('');
}

function renderTable(data) {
    const tbody = document.getElementById('summary-tbody');
    if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-5 py-10 text-center text-on-surface-variant">Belum ada data.</td></tr>`;
        return;
    }
    tbody.innerHTML = data.map((u, i) => {
        const dev  = u.realisasi_percent - u.rencana_percent;
        const devStr = (dev >= 0 ? '+' : '') + dev.toFixed(2) + '%';
        const devCls = dev < 0 ? 'text-error' : 'text-emerald-600';
        const statLbl = dev < -2 ? 'DELAYED' : (dev < 0 ? 'WARNING' : 'ON TRACK');
        const statCls = dev < -2 ? 'bg-red-100 text-red-700' : (dev < 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');
        return `
        <tr class="hover:bg-surface-container-low transition-colors">
            <td class="px-5 py-3 font-bold">M${i+1}</td>
            <td class="px-5 py-3 text-on-surface-variant">${u.tanggal_label}</td>
            <td class="px-5 py-3 text-right font-mono">${u.rencana_percent.toFixed(2)}%</td>
            <td class="px-5 py-3 text-right font-mono font-bold">${u.realisasi_percent.toFixed(2)}%</td>
            <td class="px-5 py-3 text-right font-mono ${devCls}">${devStr}</td>
            <td class="px-5 py-3 text-center">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold ${statCls}">${statLbl}</span>
            </td>
        </tr>`;
    }).join('');
}

// Load awal + auto-refresh tiap 30 detik
loadAndRender();
setInterval(loadAndRender, 30000);
</script>
@endsection
