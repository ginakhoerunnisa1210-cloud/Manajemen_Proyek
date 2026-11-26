@extends('layouts.app')

@section('title', 'Daftar Proyek')
@section('page-title', 'Daftar Proyek')

@section('content')
<!-- SUMMARY CARDS (BENTO STYLE) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg transition-all hover:shadow-sm">
<div class="flex justify-between items-start mb-4">
<p class="font-label-caps text-label-caps text-on-surface-variant">TOTAL PROYEK</p>
<span class="material-symbols-outlined text-on-surface-variant opacity-40">inventory_2</span>
</div>
<h3 class="font-stat-number text-stat-number text-primary">{{ $proyeks->total() }}</h3>
</div>
<div class="bg-primary text-on-primary p-6 rounded-lg transition-all hover:shadow-md relative overflow-hidden">
<div class="flex justify-between items-start mb-4 relative z-10">
<p class="font-label-caps text-label-caps opacity-70">PROYEK AKTIF</p>
<span class="material-symbols-outlined opacity-40">engineering</span>
</div>
<h3 class="font-stat-number text-stat-number relative z-10">{{ \App\Models\Proyek::where('status', 'berjalan')->count() }}</h3>
<div class="absolute -bottom-4 -right-4 opacity-10">
<span class="material-symbols-outlined text-[120px]">architecture</span>
</div>
<p class="font-body-sm text-xs opacity-70 mt-2 relative z-10">75% dari total portofolio</p>
</div>
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg transition-all hover:shadow-sm">
<div class="flex justify-between items-start mb-4">
<p class="font-label-caps text-label-caps text-on-surface-variant">SELESAI</p>
<span class="material-symbols-outlined text-on-surface-variant opacity-40">check_circle</span>
</div>
<h3 class="font-stat-number text-stat-number text-primary">{{ \App\Models\Proyek::where('status', 'selesai')->count() }}</h3>
</div>
</div>
<!-- ACTIONS & FILTERS -->
<div class="flex flex-col md:flex-row gap-4 mb-6 justify-between items-start md:items-center">
<form method="GET" class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
<div class="relative w-full md:w-80">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-60">search</span>
<input name="search" value="{{ request('search') }}" class="w-full bg-surface-container-lowest border border-surface-variant pl-10 pr-4 py-2.5 rounded-lg text-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="Cari nama proyek..." type="text"/>
</div>
<select name="status" onchange="this.form.submit()" class="bg-surface-container-lowest border border-surface-variant px-4 py-2.5 rounded-lg text-body-sm focus:ring-2 focus:ring-primary outline-none cursor-pointer">
<option value="">Semua Status</option>
@foreach(['perencanaan' => 'Perencanaan', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'ditangguhkan' => 'Ditangguhkan', 'terlambat' => 'Terlambat'] as $val => $label)
<option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
@endforeach
</select>
<button type="submit" class="hidden md:inline-flex items-center justify-center px-4 py-2.5 border border-surface-variant rounded-lg text-body-sm hover:bg-surface-container-low">Cari</button>
</form>
@can('manage-proyek')
<a href="{{ route('proyek.create') }}" class="w-full md:w-auto bg-primary text-on-primary px-6 py-2.5 rounded-lg font-body-lg flex items-center justify-center gap-2 hover:bg-[#222222] transition-colors active:scale-95 duration-150">
<span class="material-symbols-outlined">add</span>
                Tambah Proyek
            </a>
@endcan
</div>
<!-- PROJECT TABLE -->
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden shadow-sm">
<div class="overflow-x-auto custom-scrollbar">
<table class="w-full text-left border-collapse">
<thead class="bg-surface-container-low">
<tr>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">NAMA PROYEK</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">PARTNER / KLIEN</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">LOKASI</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">PROGRESS</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">STATUS</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">TARGET</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant"></th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<!-- Row 1 -->
@forelse($proyeks as $proyek)
<tr class="hover:bg-surface-container-lowest transition-colors group">
<td class="px-6 py-5">
<a href="{{ route('proyek.show', $proyek) }}" class="font-headline-sm text-sm text-primary hover:underline">{{ $proyek->nama }}</a>
<p class="font-body-sm text-xs text-on-surface-variant mt-0.5">ID: {{ $proyek->kode_proyek }}</p>
</td>
<td class="px-6 py-5 font-body-lg text-sm text-on-surface">{{ $proyek->klien ?? '-' }}</td>
<td class="px-6 py-5">
<div class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">location_on</span>
<span class="font-body-sm text-sm">{{ $proyek->lokasi ?? '-' }}</span>
</div>
</td>
<td class="px-6 py-5">
<div class="w-32">
<div class="flex justify-between items-center mb-1.5">
<span class="font-label-caps text-[10px] text-on-surface-variant">{{ $proyek->progress_percent }}%</span>
</div>
<div class="w-full h-1.5 bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: {{ $proyek->progress_percent }}%;"></div>
</div>
</div>
</td>
<td class="px-6 py-5">
<x-status-badge :status="$proyek->status" />
</td>
<td class="px-6 py-5 font-body-sm text-sm text-on-surface">{{ optional($proyek->tanggal_selesai)->translatedFormat('d M Y') ?? '-' }}</td>
<td class="px-6 py-5 text-right">
<div class="flex items-center justify-end gap-1.5">
<a href="{{ route('proyek.show', $proyek) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Lihat Detail">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</a>
@can('manage-proyek')
<a href="{{ route('proyek.edit', $proyek) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
<span class="material-symbols-outlined text-[18px]">edit</span>
</a>
<form method="POST" action="{{ route('proyek.destroy', $proyek) }}" onsubmit="return confirm('Yakin hapus proyek ini? Semua data terkait akan terhapus.')">
@csrf @method('DELETE')
<button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</form>
@endcan
</div>
</td>
</tr>
@empty
<tr>
<td colspan="7" class="px-6 py-10 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada data proyek.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div class="px-6 py-4 border-t border-surface-container-low flex items-center justify-between">
<p class="font-body-sm text-xs text-on-surface-variant">Menampilkan {{ $proyeks->firstItem() ?? 0 }}-{{ $proyeks->lastItem() ?? 0 }} dari {{ $proyeks->total() }} proyek</p>
<div class="flex gap-2">
{{ $proyeks->links() }}
</div>
</div>
</div>
@endsection
