@extends('layouts.app')

@section('title', 'Detail Proyek')
@section('page-title', 'Detail Proyek')
@section('back-url', route('proyek.index'))

@section('content')
<!-- Project Hero & Status -->
<section class="space-y-4">
<div class="flex justify-between items-start">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant">{{ $proyek->kode_proyek }}</p>
<h2 class="font-headline-md text-headline-md">{{ $proyek->nama }}</h2>
<div class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold status-aktif uppercase tracking-wider">
                        {{ $proyek->status }}
                    </div>
</div>
@can('manage-proyek')
<a href="{{ route('proyek.edit', $proyek) }}" class="bg-primary text-on-primary px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-[#222222] transition-colors active:scale-95">
                    Edit Proyek
                </a>
@endcan
</div>
<!-- Global Progress -->
<div class="bg-surface-container-lowest border border-surface-container p-4 rounded-xl">
<div class="flex justify-between items-end mb-2">
<div>
    <span class="font-label-caps text-label-caps">PROGRES KESELURUHAN</span>
    <span class="text-[10px] text-on-surface-variant ml-2">(otomatis dari data Kurva S)</span>
</div>
<span class="font-stat-number text-stat-number">{{ $realisasiProyek }}%</span>
</div>
<div class="h-2 w-full bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: {{ $realisasiProyek }}%"></div>
</div>
<p class="text-[10px] text-on-surface-variant mt-1 italic">Diambil dari realisasi progress terbaru. Perbarui melalui tab <a href="{{ route('progress.show', $proyek) }}" class="text-primary underline">Kurva S</a>.</p>
</div>
</section>
<!-- Summary Bento Grid (4 Cards) -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
<div class="bg-surface-container-lowest border border-surface-container p-5 rounded-xl flex flex-col justify-between min-h-[170px]">
<div>
<span class="material-symbols-outlined text-primary mb-2">trending_up</span>
<p class="font-label-caps text-label-caps text-on-surface-variant">REALISASI PROYEK</p>
</div>
<div>
<h3 class="font-headline-md text-headline-md">{{ $realisasiProyek }}%</h3>
<p class="text-xs text-on-surface-variant font-medium">Realisasi terakhir</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-surface-container p-5 rounded-xl flex flex-col justify-between min-h-[170px]">
<div>
<span class="material-symbols-outlined text-primary mb-2">account_balance_wallet</span>
<p class="font-label-caps text-label-caps text-on-surface-variant">TOTAL RAB</p>
</div>
<div>
<h3 class="font-headline-md text-headline-md leading-tight text-base">Rp {{ number_format($totalRab, 0, ',', '.') }}</h3>
<p class="text-xs text-on-surface-variant font-medium">Nilai Kontrak: Rp {{ number_format($proyek->nilai_kontrak, 0, ',', '.') }}</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-surface-container p-5 rounded-xl flex flex-col justify-between min-h-[170px]">
<div>
<span class="material-symbols-outlined text-error mb-2">payments</span>
<p class="font-label-caps text-label-caps text-on-surface-variant">TERPAKAI</p>
</div>
<div>
<h3 class="font-headline-md text-headline-md leading-tight text-base">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</h3>
<p class="text-xs text-error font-medium">{{ $totalRab > 0 ? round(($totalRealisasi/$totalRab)*100) : 0 }}% dari RAB</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-surface-container p-5 rounded-xl flex flex-col justify-between min-h-[170px]">
<div>
<span class="material-symbols-outlined text-primary mb-2">savings</span>
<p class="font-label-caps text-label-caps text-on-surface-variant">SISA SALDO</p>
</div>
<div>
<h3 class="font-headline-md text-headline-md leading-tight text-base">Rp {{ number_format(max(0, $totalRab - $totalRealisasi), 0, ',', '.') }}</h3>
<p class="text-xs text-on-surface-variant font-medium">Ready to use</p>
</div>
</div>
</section>
<!-- Tab Navigation (Horizontal Scroll) -->
<nav class="flex gap-6 border-b border-surface-container overflow-x-auto no-scrollbar -mx-4 px-4">
<a class="pb-3 border-b-2 border-primary text-primary font-bold whitespace-nowrap text-sm" href="{{ route('proyek.show', $proyek) }}">Overview</a>
<a class="pb-3 border-b-2 border-transparent text-on-surface-variant hover:text-primary whitespace-nowrap text-sm" href="{{ route('rab.show', $proyek) }}">RAB</a>
<a class="pb-3 border-b-2 border-transparent text-on-surface-variant hover:text-primary whitespace-nowrap text-sm" href="{{ route('progress.show', $proyek) }}">Progress</a>
<a class="pb-3 border-b-2 border-transparent text-on-surface-variant hover:text-primary whitespace-nowrap text-sm" href="{{ route('progress.kurva-s', $proyek) }}">Kurva S</a>
<a class="pb-3 border-b-2 border-transparent text-on-surface-variant hover:text-primary whitespace-nowrap text-sm" href="{{ route('proyek.dashboard', $proyek) }}">Dashboard</a>
</nav>
<!-- Tab Content: Overview -->
<div class="space-y-6">
<!-- Description -->
<section class="space-y-2">
<h2 class="font-headline-sm text-headline-sm">Informasi Proyek</h2>
<p class="text-body-sm text-on-surface-variant leading-relaxed">
                    {{ $proyek->deskripsi ?: 'Belum ada deskripsi proyek.' }}
                </p>
<div class="grid grid-cols-2 gap-y-4 pt-4 border-t border-surface-container">
<div>
<p class="font-label-caps text-[10px] text-on-surface-variant">CLIENT</p>
<p class="text-sm font-semibold">{{ $proyek->klien ?? '-' }}</p>
</div>
<div>
<p class="font-label-caps text-[10px] text-on-surface-variant">LOKASI</p>
<p class="text-sm font-semibold">{{ $proyek->lokasi ?? '-' }}</p>
</div>
<div class="col-span-2">
@php
    $startDate = $proyek->tanggal_mulai;
    $endDate = $proyek->tanggal_selesai;
    $totalDays = ($startDate && $endDate) ? $startDate->diffInDays($endDate) : null;
    $elapsedDays = $startDate ? min($totalDays ?? 0, $startDate->diffInDays(now())) : null;
    $timelinePercent = ($totalDays && $totalDays > 0) ? min(100, round(($elapsedDays / $totalDays) * 100)) : 0;
@endphp
<div class="flex justify-between items-center mb-1">
<p class="font-label-caps text-[10px] text-on-surface-variant">TIMELINE @if($totalDays)({{ $elapsedDays }}/{{ $totalDays }} HARI)@endif</p>
<span class="text-[10px] font-bold">{{ $timelinePercent }}%</span>
</div>
<div class="h-1 w-full bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: {{ $timelinePercent }}%"></div>
</div>
<p class="text-xs text-on-surface-variant mt-1 italic">{{ optional($startDate)->translatedFormat('d M Y') ?? '-' }} - {{ optional($endDate)->translatedFormat('d M Y') ?? '-' }}</p>
</div>
</div>
</section>
<!-- Map Widget -->
<section class="rounded-xl overflow-hidden border border-surface-container min-h-40 relative">
@if($proyek->latitude && $proyek->longitude)
<div id="map-show" class="w-full h-48 z-0"></div>
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function() {
    const lat = {{ $proyek->latitude }};
    const lng = {{ $proyek->longitude }};
    const map = L.map('map-show').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
        maxZoom: 19
    }).addTo(map);
    L.marker([lat, lng]).addTo(map).bindPopup('{{ e($proyek->lokasi ?? $proyek->nama) }}');
})();
</script>
@endpush
@else
<div class="text-center py-10 bg-surface-container-high">
<span class="material-symbols-outlined text-on-surface-variant text-[32px]">location_on</span>
<p class="text-xs font-bold text-on-surface-variant mt-1">{{ $proyek->lokasi ?? 'Lokasi belum diisi' }}</p>
<p class="text-[10px] text-on-surface-variant mt-1 italic">Edit proyek untuk menambahkan koordinat di peta</p>
</div>
@endif
</section>
<!-- Mini S-Curve Chart -->
<section class="bg-surface-container-lowest border border-surface-container p-4 rounded-xl">
<div class="flex justify-between items-center mb-3">
<h2 class="font-headline-sm text-headline-sm">Kurva S (Rencana vs Realisasi)</h2>
<a href="{{ route('progress.show', $proyek) }}" class="text-xs text-primary font-bold hover:underline flex items-center gap-1">
    Lihat Detail <span class="material-symbols-outlined text-[14px]">open_in_new</span>
</a>
</div>
@php
    $chartUpdates = $proyek->progressUpdates->values();
    $nChart = max(1, $chartUpdates->count() - 1);
    $wChart = 800; $hChart = 200;
    $rencanaLine = $chartUpdates->map(function($u, $i) use ($nChart, $wChart, $hChart) {
        $x = $nChart > 0 ? round(($i / $nChart) * $wChart) : 0;
        $y = $hChart - round(($u->rencana_percent / 100) * $hChart);
        return "$x,$y";
    })->implode(' ');
    $realisasiLine = $chartUpdates->map(function($u, $i) use ($nChart, $wChart, $hChart) {
        $x = $nChart > 0 ? round(($i / $nChart) * $wChart) : 0;
        $y = $hChart - round(($u->realisasi_percent / 100) * $hChart);
        return "$x,$y";
    })->implode(' ');
@endphp
@if($chartUpdates->isEmpty())
<div class="h-32 flex items-center justify-center text-xs text-on-surface-variant">
    Belum ada data progress.
</div>
@else
<div class="relative pl-8">
    {{-- Y-axis labels --}}
    <div class="absolute left-0 top-0 h-[200px] flex flex-col justify-between text-[9px] text-on-surface-variant">
        <span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0%</span>
    </div>
    <svg viewBox="0 0 {{ $wChart }} {{ $hChart }}" preserveAspectRatio="none" class="w-full h-[200px]" role="img" aria-label="Mini Kurva S">
        {{-- Grid lines --}}
        @foreach([0, 50, 100, 150, 200] as $gy)
        <line x1="0" y1="{{ $gy }}" x2="{{ $wChart }}" y2="{{ $gy }}" stroke="#e2e8f0" stroke-width="1"/>
        @endforeach
        {{-- Rencana fill area --}}
        @if($chartUpdates->count() > 1)
        <polyline points="{{ $rencanaLine }}" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linejoin="round"/>
        {{-- Realisasi fill area --}}
        <polyline points="{{ $realisasiLine }}" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linejoin="round" stroke-dasharray="0"/>
        {{-- Data points --}}
        @foreach($chartUpdates as $pi => $pu)
        @php $px = $nChart > 0 ? round(($pi / $nChart) * $wChart) : 0; @endphp
        <circle cx="{{ $px }}" cy="{{ $hChart - round(($pu->rencana_percent / 100) * $hChart) }}" r="3" fill="#fff" stroke="#3b82f6" stroke-width="2">
            <title>{{ $pu->tanggal->format('d M') }}: Rencana {{ $pu->rencana_percent }}%</title>
        </circle>
        <circle cx="{{ $px }}" cy="{{ $hChart - round(($pu->realisasi_percent / 100) * $hChart) }}" r="3" fill="#16a34a" stroke="#fff" stroke-width="2">
            <title>{{ $pu->tanggal->format('d M') }}: Realisasi {{ $pu->realisasi_percent }}%</title>
        </circle>
        @endforeach
        @endif
    </svg>
    {{-- X-axis labels --}}
    <div class="flex justify-between mt-1 text-[9px] text-on-surface-variant">
        @foreach($chartUpdates as $u)
        <span>{{ $u->tanggal->format('d/M') }}</span>
        @endforeach
    </div>
</div>
{{-- Legend --}}
<div class="flex gap-4 mt-3 text-[10px] text-on-surface-variant">
    <span class="flex items-center gap-1.5"><span class="inline-block w-5 h-0.5 bg-blue-500 rounded"></span> Rencana</span>
    <span class="flex items-center gap-1.5"><span class="inline-block w-5 h-0.5 bg-green-600 rounded"></span> Realisasi</span>
</div>
@endif
</section>
<!-- Latest Progress Note -->
@php $latestNote = $proyek->progressUpdates->last(); @endphp
@if($latestNote && $latestNote->keterangan)
<section class="bg-primary text-on-primary p-5 rounded-xl flex items-center gap-4 relative overflow-hidden shadow-lg">
<div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
<div class="bg-white/20 p-3 rounded-lg backdrop-blur-sm">
<span class="material-symbols-outlined">event_upcoming</span>
</div>
<div class="flex-1">
<p class="font-label-caps text-[10px] text-white/70">CATATAN PROGRESS TERAKHIR</p>
<h4 class="font-bold text-base">{{ Str::limit($latestNote->keterangan, 40) }}</h4>
<p class="text-xs text-white/80">{{ $latestNote->tanggal->translatedFormat('d M Y') }}</p>
</div>
</section>
@endif
<!-- Activity Feed -->
<section class="space-y-4">
<div class="flex justify-between items-center">
<h2 class="font-headline-sm text-headline-sm">Laporan Harian Terakhir</h2>
@can('access-laporan')
<a href="{{ route('laporan.index') }}?proyek_id={{ $proyek->id }}" class="text-xs font-bold text-primary">Lihat Semua</a>
@endcan
</div>
<div class="space-y-4">
@forelse($proyek->laporanHarians as $lap)
<div class="flex gap-4">
<div class="relative">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center overflow-hidden border border-outline-variant font-bold text-xs">
{{ strtoupper(substr($lap->pembuat->name ?? '-', 0, 2)) }}
</div>
</div>
@can('access-laporan')
<a href="{{ route('laporan.show', $lap) }}" class="flex-1 pb-4 border-b border-surface-container">
@else
<div class="flex-1 pb-4 border-b border-surface-container">
@endcan
<p class="text-sm font-semibold">{{ $lap->pembuat->name ?? '-' }}</p>
<p class="text-xs text-on-surface-variant">{{ Str::limit($lap->progress_hari_ini, 60) ?: 'Laporan harian' }}</p>
<p class="text-[10px] text-on-surface-variant mt-1">{{ $lap->tanggal->translatedFormat('d M Y') }}</p>
@can('access-laporan')
</a>
@else
</div>
@endcan
</div>
@empty
<p class="text-xs text-on-surface-variant">Belum ada laporan harian untuk proyek ini.</p>
@endforelse
</div>
</section>
</div>
@endsection
