@extends('layouts.app')

@section('title', 'Dashboard Utama')
@section('page-title', 'Dashboard')

@section('content')
<!-- Dashboard Welcome & Hero -->
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
<div>
<h2 class="font-display-lg text-display-lg text-primary">Ringkasan Operasional</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">Update terakhir: {{ now()->translatedFormat('d M Y, H:i') }} WIB</p>
</div>
@can('manage-proyek')
<a href="{{ route('proyek.create') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded hover:bg-opacity-90 transition-colors flex items-center gap-2 active:scale-95 duration-150">
<span class="material-symbols-outlined text-[20px]">add</span>
<span class="font-body-sm text-body-sm font-semibold">Proyek Baru</span>
</a>
@endcan
</div>
<!-- Bento Grid: Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
<!-- Card 1 -->
<div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-lg transition-transform hover:-translate-y-1">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined text-primary bg-surface-container-low p-2 rounded">domain</span>
<span class="text-label-caps font-label-caps text-on-surface-variant">+12% Bln Ini</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant uppercase tracking-wider mb-1">Total Proyek</p>
<h3 class="font-stat-number text-stat-number">{{ $totalProyek }}</h3>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-lg transition-transform hover:-translate-y-1">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined text-primary bg-surface-container-low p-2 rounded">construction</span>
<span class="text-label-caps font-label-caps text-secondary">8 On-Hold</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant uppercase tracking-wider mb-1">Proyek Aktif</p>
<h3 class="font-stat-number text-stat-number">{{ $proyekAktif }}</h3>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-lg transition-transform hover:-translate-y-1">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined text-primary bg-surface-container-low p-2 rounded">account_balance_wallet</span>
<span class="text-label-caps font-label-caps text-on-surface-variant">IDR / Milyar</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant uppercase tracking-wider mb-1">Nilai Kontrak</p>
<h3 class="font-stat-number text-stat-number">{{ number_format($nilaiKontrak / 1000000000, 1) }} M</h3>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-lg transition-transform hover:-translate-y-1">
<div class="flex justify-between items-start mb-4">
<span class="material-symbols-outlined text-primary bg-surface-container-low p-2 rounded">trending_down</span>
<span class="text-label-caps font-label-caps text-error">Di Atas Budget</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant uppercase tracking-wider mb-1">Pengeluaran Bulanan</p>
<h3 class="font-stat-number text-stat-number">{{ number_format($pengeluaranBulanIni / 1000000, 1) }} Jt</h3>
</div>
</div>
<!-- Second Row: Charts and Activities -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
<!-- Project Progress Visual -->
<div class="lg:col-span-2 bg-surface-container-lowest border border-outline-variant p-6 rounded-lg relative overflow-hidden">
<div class="flex justify-between items-center mb-6">
<h4 class="font-headline-sm text-headline-sm">Progress Realisasi Proyek</h4>
<span class="text-xs text-on-surface-variant">Data realisasi terbaru</span>
</div>
@php
    $maxExpense = max($monthlyPengeluaran ?: [0]);
    $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
@endphp
<div class="h-64 flex items-end gap-2 px-2 pt-8 border-b border-surface-variant">
@foreach($monthlyPengeluaran as $month => $amount)
<div class="flex-1 h-full flex flex-col items-center justify-end gap-2 group" title="{{ $monthLabels[$month - 1] }}: Rp {{ number_format($amount, 0, ',', '.') }}">
<span class="text-[9px] text-on-surface-variant opacity-0 group-hover:opacity-100">{{ $amount > 0 ? number_format($amount / 1000000, 1) . 'Jt' : '-' }}</span>
<div class="w-full max-w-10 bg-surface-container-low rounded-t relative" style="height: {{ $maxExpense > 0 ? max(4, round(($amount / $maxExpense) * 85)) : 4 }}%">
<div class="absolute inset-0 bg-primary rounded-t transition-all group-hover:bg-secondary"></div>
</div>
<span class="text-[10px] text-on-surface-variant">{{ $monthLabels[$month - 1] }}</span>
</div>
@endforeach
</div>
<p class="text-xs text-on-surface-variant mt-3">Pengeluaran tahun {{ now()->year }} berdasarkan transaksi yang tersimpan.</p>
</div>
<!-- Last Activity Widget -->
<div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-lg flex flex-col">
<h4 class="font-headline-sm text-headline-sm mb-4">Aktivitas Terakhir</h4>
<div class="flex-1 space-y-6">
    @forelse($aktivitasTerakhir as $item)
    <div class="flex gap-4">
        @php
            $iconColor = match($item['jenis'] ?? 'laporan') {
                'masuk'   => 'text-green-600 bg-green-50',
                'keluar'  => 'text-orange-600 bg-orange-50',
                default   => 'text-primary bg-primary/10',
            };
        @endphp
        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 {{ $iconColor }}">
            <span class="material-symbols-outlined text-[18px]">{{ $item['icon'] ?? 'circle' }}</span>
        </div>
        <div>
            <p class="font-body-sm text-body-sm font-bold">{{ $item['judul'] }}</p>
            <span class="font-label-caps text-[10px] text-outline uppercase mt-1 block">{{ \Carbon\Carbon::parse($item['waktu'])->diffForHumans() }}</span>
        </div>
    </div>
    @empty
    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada aktivitas.</p>
    @endforelse
</div>
@can('access-laporan')
<a href="{{ route('laporan.index') }}" class="mt-4 text-primary font-bold text-body-sm flex items-center justify-center gap-1 hover:underline">
                        Lihat Laporan <span class="material-symbols-outlined text-[18px]">chevron_right</span>
</a>
@endcan
</div>
</div>
<!-- Third Row: Inventory & Table -->
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
<!-- Low Stock Alert -->
<div class="lg:col-span-1 bg-surface-container-lowest border-l-4 border-l-error border border-outline-variant p-6 rounded-lg">
<div class="flex items-center gap-2 mb-4">
<span class="material-symbols-outlined text-error">warning</span>
<h4 class="font-headline-sm text-headline-sm text-error">Stok Rendah</h4>
</div>
<div class="space-y-4">
@forelse($barangRendah as $barang)
<div class="flex justify-between items-center">
<span class="font-body-sm text-body-sm">{{ $barang->nama }}</span>
<span class="px-2 py-0.5 bg-error-container text-on-error-container rounded font-label-caps text-[10px]">{{ $barang->stok }} {{ strtoupper($barang->satuan) }}</span>
</div>
@empty
<p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada stok di bawah minimum.</p>
@endforelse
</div>
<a href="{{ route('barang.index') }}" class="w-full mt-6 py-2 border border-primary text-primary font-bold rounded hover:bg-surface-container-low transition-colors text-body-sm flex justify-center">Lihat Gudang</a>
</div>
<!-- Latest Projects Table -->
<div class="lg:col-span-3 bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden flex flex-col">
<div class="p-6 border-b border-surface-variant flex justify-between items-center">
<h4 class="font-headline-sm text-headline-sm">Daftar Proyek Terbaru</h4>
<a href="{{ route('proyek.index') }}" class="text-body-sm font-bold text-on-surface-variant hover:text-primary">Lihat Semua</a>
</div>
<div class="overflow-x-auto flex-1 custom-scrollbar">
<table class="w-full text-left">
<thead class="bg-surface-container-low">
<tr>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant">NAMA PROYEK</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant">LOKASI</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant">PROGRESS</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant">STATUS</th>
<th class="px-6 py-3 font-label-caps text-label-caps text-on-surface-variant">AKSI</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-variant">
@forelse($proyekDashboard as $proyek)
@php $latestProgress = $proyek->progressUpdates->last(); $realisasi = $latestProgress?->realisasi_percent ?? $proyek->progress_percent; @endphp
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-6 py-4 font-body-sm text-body-sm font-semibold">{{ $proyek->nama }}</td>
<td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">{{ $proyek->lokasi ?? '-' }}</td>
<td class="px-6 py-4"><div class="flex items-center gap-3"><div class="flex-1 bg-surface-container-low rounded-full h-2 min-w-[80px]"><div class="bg-primary h-full rounded-full" style="width: {{ $realisasi }}%"></div></div><span class="font-label-caps text-[10px]">{{ $realisasi }}%</span></div></td>
<td class="px-6 py-4"><span class="px-2 py-1 bg-secondary-container bg-opacity-20 text-secondary rounded font-label-caps text-[10px] uppercase">{{ $proyek->status }}</span></td>
<td class="px-6 py-4"><a href="{{ route('proyek.show', $proyek) }}" class="text-primary hover:scale-110 transition-transform inline-block" title="Lihat proyek"><span class="material-symbols-outlined">visibility</span></a></td>
</tr>
@empty
<tr><td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">Belum ada proyek.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
@endsection
