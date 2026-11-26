@extends('layouts.app')

@section('title', 'Daftar Laporan Harian')
@section('page-title', 'Laporan Harian')

@section('content')
<!-- Page Header Section -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-md">
<div>
<h1 class="font-h1 text-h1 text-on-surface mb-1">Laporan Harian</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Kelola laporan kegiatan proyek setiap hari.</p>
</div>
@can('manage-laporan')
<button onclick="window.location='{{ route('laporan.create') }}'" class="bg-primary-container text-on-primary text-body-md font-medium px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-primary transition-colors shadow-sm active:scale-95">
<span class="material-symbols-outlined text-sm">add</span>
                    Tambah Laporan
                </button>
@endcan
</div>
<!-- Filters & Controls Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md flex flex-col xl:flex-row gap-md items-center justify-between">
<!-- Search & Filters -->
<form method="GET" class="w-full">
<div class="flex flex-wrap gap-md w-full xl:w-auto">
<!-- Project Dropdown -->
<div class="flex-1 min-w-[200px] relative">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1">Proyek</label>
<div class="relative">
<select name="proyek_id" onchange="this.form.submit()" class="w-full appearance-none bg-surface border border-outline-variant rounded-lg px-3 py-2 pr-10 font-body-md text-body-md text-on-surface focus:ring-2 focus:ring-primary focus:border-primary">
<option value="">Semua Proyek</option>
@foreach($proyeks as $p)
<option value="{{ $p->id }}" {{ request('proyek_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
@endforeach
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
</div>
</div>
</div>
</form>
<!-- Secondary Actions -->
<div class="flex items-center gap-2 w-full xl:w-auto justify-end mt-4 xl:mt-0 self-end">
<button class="p-2 border border-outline-variant rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors flex items-center justify-center tooltip-trigger" title="Reset Filter">
<span class="material-symbols-outlined">restart_alt</span>
</button>
<div class="relative" x-data="{ open: false }">
<button @click="open = !open" @click.outside="open = false"
        class="px-4 py-2 border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface hover:bg-surface-container transition-colors flex items-center gap-2">
    <span class="material-symbols-outlined text-sm">download</span>
    Export
    <span class="material-symbols-outlined text-[16px]">expand_more</span>
</button>
<div x-show="open" x-transition
     class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
    <a href="{{ route('laporan.export', request()->only('proyek_id')) }}"
       class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
        <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
    </a>
    <a href="{{ route('laporan.export-pdf', request()->only('proyek_id')) }}"
       class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
        <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
    </a>
</div>
</div>
</div>
</div>
<!-- Data Table Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface border-b border-outline-variant">
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap w-16 text-center">No.</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap min-w-[150px]">No. Laporan</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap min-w-[250px]">Nama Proyek</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap">Tanggal</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap min-w-[180px]">Penanggung Jawab</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap">Cuaca</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap min-w-[120px]">Tenaga Kerja</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap text-center">Status</th>
<th class="py-3 px-4 font-table-header text-table-header text-on-surface-variant whitespace-nowrap text-right">Aksi</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface divide-y divide-outline-variant">
@forelse($laporans as $lap)
<tr class="hover:bg-surface transition-colors group">
<td class="py-3 px-4 text-center text-on-surface-variant">{{ $laporans->firstItem() + $loop->index }}</td>
<td class="py-3 px-4 font-medium text-primary">LH-{{ $lap->id }}</td>
<td class="py-3 px-4">{{ $lap->proyek->nama ?? '-' }}</td>
<td class="py-3 px-4 whitespace-nowrap">{{ $lap->tanggal->translatedFormat('d M Y') }}</td>
<td class="py-3 px-4">
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full bg-surface-variant flex items-center justify-center text-xs font-bold text-on-surface-variant">{{ strtoupper(substr($lap->pembuat->name ?? '-', 0, 2)) }}</div>
<span>{{ $lap->pembuat->name ?? '-' }}</span>
</div>
</td>
<td class="py-3 px-4">
<div class="flex items-center gap-1.5 text-on-surface-variant">
<span>{{ $lap->cuaca ?? '-' }}</span>
</div>
</td>
<td class="py-3 px-4">
<span>{{ $lap->jumlah_tenaga_kerja }} orang</span>
</td>
<td class="py-3 px-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $lap->status === 'submitted' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant' }}">
{{ $lap->status === 'submitted' ? 'Terkirim' : 'Draft' }}
</span>
</td>
<td class="py-3 px-4 text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1.5">
<a href="{{ route('laporan.show', $lap) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Lihat">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</a>
@can('manage-laporan')
<a href="{{ route('laporan.edit', $lap) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
<span class="material-symbols-outlined text-[18px]">edit</span>
</a>
<form method="POST" action="{{ route('laporan.destroy', $lap) }}" onsubmit="return confirm('Hapus laporan ini?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
        <span class="material-symbols-outlined text-[18px]">delete</span>
    </button>
</form>
@endcan
</div>
</td>
</tr>
@empty
<tr><td colspan="9" class="py-10 text-center text-on-surface-variant">Belum ada laporan harian untuk proyek atau filter yang dipilih.</td></tr>
@endforelse
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="bg-surface px-4 py-3 border-t border-outline-variant">
{{ $laporans->links() }}
</div>
</div>
@endsection
