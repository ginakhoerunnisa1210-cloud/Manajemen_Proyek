@extends('layouts.app')

@section('title', 'Dashboard Proyek')
@section('page-title', 'Dashboard Proyek')
@section('back-url', route('proyek.index'))

@section('content')
<div class="px-4 md:px-8 py-6">
<!-- Hero Header Section -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
<div class="flex-1">
<div class="flex items-center gap-3 mb-2">
<x-status-badge :status="$proyek->status" />
<h1 class="font-display-lg text-display-lg text-primary">{{ $proyek->nama }}</h1>
</div>
<div class="flex flex-wrap gap-x-6 gap-y-2 text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-sm">handshake</span>
<span class="font-body-sm text-body-sm">{{ $proyek->klien ?? '-' }}</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-sm">location_on</span>
<span class="font-body-sm text-body-sm">{{ $proyek->lokasi ?? '-' }}</span>
</div>
</div>
</div>
<div class="w-full md:w-64 text-right">
<div class="flex justify-between mb-2">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Total Progress</span>
<span class="font-label-caps text-label-caps font-bold">{{ $realisasiProyek }}%</span>
</div>
<div class="h-2 w-full bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: {{ $realisasiProyek }}%"></div>
</div>
</div>
</div>
<!-- Bento Grid - Ringkasan & Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
<!-- Stat Card: Nilai Kontrak -->
<div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-4">Nilai Kontrak</p>
<p class="font-stat-number text-stat-number mb-1">Rp {{ number_format($proyek->nilai_kontrak/1000000, 1) }}Jt</p>
<p class="text-xs text-on-surface-variant">Total RAB: Rp {{ number_format($totalRab/1000000, 1) }}Jt</p>
</div>
<!-- Stat Card: Pengeluaran -->
<div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-4">Pengeluaran</p>
<p class="font-stat-number text-stat-number mb-1 text-error">Rp {{ number_format($totalRealisasi/1000000, 1) }}Jt</p>
<div class="h-1 w-full bg-surface-container-high rounded-full mt-2 overflow-hidden">
<div class="h-full bg-error" style="width: {{ min(100, $persenTerpakai) }}%"></div>
</div>
</div>
<!-- Stat Card: Sisa Budget -->
<div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-4">Sisa Budget</p>
<p class="font-stat-number text-stat-number mb-1">Rp {{ number_format($sisaBudget/1000000, 1) }}Jt</p>
<p class="text-xs text-green-600 font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">trending_up</span> {{ 100 - $persenTerpakai }}% Tersedia
                    </p>
</div>
<!-- Stat Card: Pekerja -->
<div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
<p class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-4">Pekerja Hadir Hari Ini</p>
<div class="flex items-end justify-between">
<p class="font-stat-number text-stat-number">{{ $pekerjaHadir }}</p>
<span class="text-on-surface-variant font-body-sm text-body-sm mb-1">/ {{ $totalPekerja }} Orang</span>
</div>
<div class="flex -space-x-2 mt-3">
@forelse($proyek->absensis->where('status','hadir')->take(3) as $a)
<div class="w-6 h-6 rounded-full border-2 border-surface-container-lowest bg-surface-container-high flex items-center justify-center text-[8px] font-bold">{{ strtoupper(substr($a->nama_pekerja,0,2)) }}</div>
@empty
<span class="text-[10px] text-on-surface-variant">Belum ada absensi hari ini</span>
@endforelse
@if($pekerjaHadir > 3)
<div class="w-6 h-6 rounded-full border-2 border-surface-container-lowest bg-surface-container-high flex items-center justify-center text-[8px] font-bold">
                            +{{ $pekerjaHadir - 3 }}
                        </div>
@endif
</div>
</div>
</div>
<!-- Charts & Analysis -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
<!-- Kurva S Main Chart -->
<div class="lg:col-span-2 bg-surface-container-lowest border border-surface-variant p-6 rounded-lg relative overflow-hidden">
<div class="flex justify-between items-center mb-8 relative z-10">
<div>
<h3 class="font-headline-sm text-headline-sm">Kurva S: Target vs Aktual</h3>
<p class="text-xs text-on-surface-variant">Visualisasi performa waktu dan progres proyek.</p>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center gap-2">
<span class="w-3 h-3 border-2 border-primary rounded-full"></span>
<span class="text-[10px] font-label-caps text-on-surface-variant uppercase">Target</span>
</div>
<div class="flex items-center gap-2">
<span class="w-3 h-3 bg-primary rounded-full"></span>
<span class="text-[10px] font-label-caps text-on-surface-variant uppercase">Aktual</span>
</div>
</div>
</div>
<!-- SVG Chart Placeholder -->
<div class="h-64 w-full mt-4 flex items-end relative">
@php
    $ups = $proyek->progressUpdates;
    $n = max(1, $ups->count() - 1);
    $w = 800; $h = 180;
    $targetPts = $ups->values()->map(function($u,$i) use($n,$w,$h){ $x = $n>0 ? ($i/$n)*$w : 0; $y = $h - (($u->rencana_percent/100)*$h); return "$x,$y"; })->implode(' ');
    $actualPts = $ups->values()->map(function($u,$i) use($n,$w,$h){ $x = $n>0 ? ($i/$n)*$w : 0; $y = $h - (($u->realisasi_percent/100)*$h); return "$x,$y"; })->implode(' ');
    $lastU = $ups->last();
@endphp
<svg class="w-full h-full overflow-visible" viewBox="0 0 800 200" role="img" aria-label="Kurva S target dan aktual">
@if($ups->isNotEmpty())
<polyline points="{{ $targetPts }}" fill="none" stroke="#e1e3e4" stroke-dasharray="4,4" stroke-width="2"></polyline>
<polyline points="{{ $actualPts }}" fill="none" stroke="#000000" stroke-width="3"></polyline>
<circle cx="{{ $n>0 ? $w : 0 }}" cy="{{ $lastU ? $h - (($lastU->realisasi_percent/100)*$h) : $h }}" fill="#000000" r="4"></circle>
@else
<text x="300" y="100" font-size="14">Belum ada data progress</text>
@endif
</svg>
<div class="absolute bottom-0 w-full flex justify-between text-[10px] font-label-caps text-on-surface-variant pt-2 border-t border-surface-variant">
@forelse($ups as $u)
<span>{{ $u->tanggal->format('d/m') }}</span>
@empty
<span>-</span>
@endforelse
</div>
</div>
</div>
<!-- Secondary Widgets Column -->
<div class="flex flex-col gap-4">
<!-- Stok Rendah -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
<div class="flex items-center justify-between mb-4">
<h3 class="font-headline-sm text-headline-sm flex items-center gap-2">
<span class="material-symbols-outlined text-error">inventory_2</span> Stok Rendah (Global)
                            </h3>
</div>
<div class="space-y-4">
@forelse($barangRendah as $b)
<div class="flex items-center justify-between border-b border-surface-container pb-2">
<div>
<p class="font-body-lg text-body-lg font-bold">{{ $b->nama }}</p>
<p class="text-xs text-on-surface-variant">Sisa {{ $b->stok }} {{ $b->satuan }}</p>
</div>
<a href="{{ route('barang.index') }}" class="text-[10px] font-bold px-2 py-1 border border-primary hover:bg-primary hover:text-white transition-colors">LIHAT</a>
</div>
@empty
<p class="text-xs text-on-surface-variant">Tidak ada barang dengan stok rendah.</p>
@endforelse
</div>
</div>
<!-- Aktivitas Terbaru -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg flex-1">
<h3 class="font-headline-sm text-headline-sm mb-4">Aktivitas</h3>
<div class="space-y-4">
@forelse($proyek->laporanHarians as $lap)
<div class="flex gap-3">
<div class="w-2 h-2 rounded-full bg-primary mt-2"></div>
<div>
<p class="text-sm font-bold">Laporan Harian Diunggah</p>
<p class="text-[10px] text-on-surface-variant">Oleh: {{ $lap->pembuat->name ?? '-' }} • {{ $lap->created_at->diffForHumans() }}</p>
</div>
</div>
@empty
<p class="text-xs text-on-surface-variant">Belum ada aktivitas tercatat.</p>
@endforelse
</div>
</div>
</div>
</div>
<!-- Dokumentasi & Laporan Sections -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
<!-- Laporan Harian Terbaru -->
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden">
<div class="px-6 py-4 border-b border-surface-variant flex justify-between items-center">
<h3 class="font-headline-sm text-headline-sm">Laporan Harian</h3>
@can('access-laporan')
<a class="text-xs font-bold text-primary flex items-center gap-1" href="{{ route('laporan.index') }}?proyek_id={{ $proyek->id }}">LIHAT SEMUA <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
@endcan
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-surface-container-low">
<tr>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant uppercase">Tanggal</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant uppercase">Pekerjaan Utama</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant uppercase">Cuaca</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant uppercase text-right">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
@forelse($proyek->laporanHarians as $lap)
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-6 py-4 text-sm font-bold">{{ $lap->tanggal->translatedFormat('d M Y') }}</td>
<td class="px-6 py-4 text-sm">{{ Str::limit($lap->progress_hari_ini, 40) ?: '-' }}</td>
<td class="px-6 py-4 text-sm">{{ $lap->cuaca ?? '-' }}</td>
<td class="px-6 py-4 text-right">
<span class="px-2 py-1 {{ $lap->status === 'submitted' ? 'bg-green-100 text-green-800' : 'bg-surface-container-high text-on-surface-variant' }} text-[9px] font-bold rounded">{{ strtoupper($lap->status) }}</span>
</td>
</tr>
@empty
<tr><td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">Belum ada laporan harian.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
<!-- Foto Dokumentasi Grid -->
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg p-6">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-sm text-headline-sm">Dokumentasi Terbaru</h3>
<a href="{{ route('dokumentasi.index', ['proyek_id' => $proyek->id]) }}" class="p-2 border border-surface-variant rounded hover:bg-surface-container-low transition-all" title="Lihat semua dokumentasi">
<span class="material-symbols-outlined">add_a_photo</span>
</a>
</div>
<div class="grid grid-cols-2 gap-4">
@forelse($proyek->dokumentasis()->latest('tanggal')->take(4)->get() as $dok)
<a href="{{ route('dokumentasi.index', ['proyek_id' => $proyek->id]) }}" class="aspect-video relative rounded overflow-hidden group block">
@if(in_array(strtolower(pathinfo($dok->file_path, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp']))
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" src="{{ asset('storage/' . $dok->file_path) }}"/>
@else
<div class="w-full h-full flex items-center justify-center bg-surface-container-high">
<span class="material-symbols-outlined text-[32px] text-on-surface-variant">description</span>
</div>
@endif
<div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<span class="material-symbols-outlined text-white">zoom_in</span>
</div>
<div class="absolute bottom-2 left-2 bg-black/60 text-white text-[8px] px-2 py-1 rounded">{{ optional($dok->tanggal)->translatedFormat('d M Y') ?? '-' }}</div>
</a>
@empty
<p class="col-span-2 text-center text-on-surface-variant py-6 text-sm">Belum ada dokumentasi.</p>
@endforelse
</div>
</div>
</div>
</div>
@endsection
