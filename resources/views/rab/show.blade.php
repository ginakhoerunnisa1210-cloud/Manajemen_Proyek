@extends('layouts.app')

@section('title', 'Detail RAB')
@section('page-title', 'RAB')
@section('back-url', route('proyek.show', $proyek))

@section('content')
<!-- Header & Breadcrumbs -->
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<div class="flex items-center gap-2 text-sm text-on-surface-variant mb-2">
<a href="{{ route('proyek.index') }}">Proyek</a>
<span class="material-symbols-outlined text-xs">chevron_right</span>
<a href="{{ route('proyek.show', $proyek) }}">{{ $proyek->nama }}</a>
<span class="material-symbols-outlined text-xs">chevron_right</span>
<span class="text-primary font-semibold">RAB Detail</span>
</div>
<h2 class="font-display-lg text-display-lg text-primary">Detail RAB</h2>
<p class="text-on-surface-variant">Proyek: {{ $proyek->nama }} ({{ $proyek->kode_proyek }})</p>
</div>@can('manage-rab')
<div class="flex gap-2">
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.outside="open = false"
            class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors">
        <span class="material-symbols-outlined text-sm">download</span><span class="font-label-caps">EXPORT</span>
        <span class="material-symbols-outlined text-[16px]">expand_more</span>
    </button>
    <div x-show="open" x-transition
         class="absolute left-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
        <a href="{{ route('rab.export', $proyek) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-sm text-green-600">table_view</span>
            <span class="font-label-caps">Excel (.xlsx)</span>
        </a>
        <a href="{{ route('rab.pdf', $proyek) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
            <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span>
            <span class="font-label-caps">PDF</span>
        </a>
    </div>
</div>
<form method="POST" action="{{ route('rab.import', $proyek) }}" enctype="multipart/form-data" class="flex items-center gap-2">
@csrf
<label class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 cursor-pointer hover:bg-surface-container-low transition-colors">
<span class="material-symbols-outlined text-sm">upload_file</span><span class="font-label-caps">IMPORT XLSX</span>
<input type="file" name="file" accept=".xlsx,.xls" class="hidden" onchange="this.form.submit()" required>
</label>
</form>
<button class="px-4 py-2 bg-surface-container-highest border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors" onclick="document.getElementById('form-tambah-rab').classList.toggle('hidden')">
<span class="material-symbols-outlined text-sm">add</span>
<span class="font-label-caps">TAMBAH ITEM</span>
</button>
</div>
@endcan
</div>

{{-- Navigasi sub-modul RAB --}}
<div class="flex gap-1 mb-8 border-b border-surface-variant">
    <a href="{{ route('rab.show', $proyek) }}"
       class="px-4 py-2.5 text-sm font-semibold border-b-2 border-primary text-primary">
        Detail RAB
    </a>
    <a href="{{ route('rab.rekap', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Rekapitulasi
    </a>
    <a href="{{ route('rab.cut-fill', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Cut and Fill
    </a>
    <a href="{{ route('rab.bobot', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Bobot Pekerjaan
    </a>
</div>
@can('manage-rab')
<div id="form-tambah-rab" class="hidden mb-8 bg-surface-container-lowest border border-outline-variant rounded-lg p-6">
    <h4 id="form-rab-title" class="font-headline-sm text-[15px] mb-4">Tambah Item RAB</h4>
    <form method="POST" action="{{ route('rab.store', $proyek) }}" class="grid grid-cols-1 md:grid-cols-6 gap-4" id="form-rab">
        @csrf
        <input type="hidden" name="_method" id="form-rab-method" value="POST"/>
        <x-form-group name="kategori" label="Kategori" class="md:col-span-2">
            <input name="kategori" id="rab-kategori" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <x-form-group name="uraian_pekerjaan" label="Uraian Pekerjaan" class="md:col-span-2">
            <input name="uraian_pekerjaan" id="rab-uraian" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <x-form-group name="volume" label="Volume">
            <input type="number" step="0.01" name="volume" id="rab-volume" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <x-form-group name="satuan" label="Satuan">
            <input name="satuan" id="rab-satuan" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
        </x-form-group>
        <x-form-group name="harga_satuan" label="Harga Satuan (Rp)" class="md:col-span-2">
            <input type="number" step="0.01" name="harga_satuan" id="rab-harga" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <div class="md:col-span-6 flex gap-2">
            <x-button type="submit" id="form-rab-submit">Simpan Item RAB</x-button>
            <button type="button" id="form-rab-cancel-edit" class="hidden px-4 py-2 border border-outline-variant rounded font-body-sm text-body-sm hover:bg-surface-container-low" onclick="resetRabForm()">Batal Edit</button>
        </div>
    </form>
</div>
@endcan
<!-- Summary Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
<!-- Total Budget -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-on-surface-variant mb-1">TOTAL BUDGET (RAB)</p>
<p class="font-stat-number text-stat-number text-primary text-xl">Rp {{ number_format($totalRab, 0, ',', '.') }}</p>
</div>
<div class="mt-4 flex items-center gap-2 text-xs text-on-surface-variant">
<span class="material-symbols-outlined text-sm">info</span>
<span>Sesuai Kontrak Awal</span>
</div>
</div>
<!-- Realisasi -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-on-surface-variant mb-1">REALISASI</p>
<p class="font-stat-number text-stat-number text-primary text-xl">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</p>
</div>
<div class="mt-4">
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary" style="width: {{ min(100, $persenTerpakai) }}%"></div>
</div>
<p class="mt-2 text-xs text-on-surface-variant">{{ $persenTerpakai }}% Terpakai</p>
</div>
</div>
<!-- Sisa Budget -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-on-surface-variant mb-1">SISA BUDGET</p>
<p class="font-stat-number text-stat-number text-primary text-xl">Rp {{ number_format($sisaBudget, 0, ',', '.') }}</p>
</div>
<div class="mt-4 flex items-center gap-1 text-xs text-[#2e7d32]">
<span class="material-symbols-outlined text-sm">{{ $persenTerpakai < 90 ? 'trending_down' : 'trending_up' }}</span>
<span>{{ $persenTerpakai < 90 ? 'Dalam batas aman' : 'Mendekati limit' }}</span>
</div>
</div>
<!-- Utilitas -->
<div class="bg-primary text-white p-6 flex flex-col justify-between overflow-hidden relative">
<div class="relative z-10">
<p class="font-label-caps opacity-70 mb-1 text-white">JUMLAH ITEM</p>
<p class="font-stat-number text-stat-number">{{ $rabItems->count() }}</p>
</div>
<div class="mt-4 relative z-10 flex items-center gap-2 text-xs opacity-70">
<span class="material-symbols-outlined text-sm">speed</span>
<span>Item pekerjaan tercatat</span>
</div>
<!-- Subtle graphic background -->
<div class="absolute -right-4 -bottom-4 opacity-10">
<span class="material-symbols-outlined text-[120px]">analytics</span>
</div>
</div>
</div>
<!-- Table Controls -->
<div class="bg-surface-container-lowest border border-surface-variant rounded-t-lg p-4 flex flex-col md:flex-row justify-between items-center gap-4">
<form method="GET" class="relative w-full md:w-96">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none focus:ring-1 focus:ring-primary text-sm rounded" placeholder="Cari item pekerjaan..." type="text" onchange="this.form.submit()"/>
</form>
</div>
<!-- Data Table -->
<div class="overflow-x-auto bg-surface-container-lowest border-x border-b border-surface-variant shadow-sm mb-12">
<table class="w-full min-w-[1000px]">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant">
<th class="px-6 py-3 text-left font-label-caps text-[10px] tracking-widest border-b border-surface-variant">KODE</th>
<th class="px-6 py-3 text-left font-label-caps text-[10px] tracking-widest border-b border-surface-variant">ITEM PEKERJAAN</th>
<th class="px-6 py-3 text-center font-label-caps text-[10px] tracking-widest border-b border-surface-variant">VOL</th>
<th class="px-6 py-3 text-center font-label-caps text-[10px] tracking-widest border-b border-surface-variant">SAT</th>
<th class="px-6 py-3 text-right font-label-caps text-[10px] tracking-widest border-b border-surface-variant">BUDGET (IDR)</th>
<th class="px-6 py-3 text-right font-label-caps text-[10px] tracking-widest border-b border-surface-variant">AKTUAL (IDR)</th>
<th class="px-6 py-3 text-right font-label-caps text-[10px] tracking-widest border-b border-surface-variant">SELISIH</th>
@can('manage-rab')
<th class="px-6 py-3 text-center font-label-caps text-[10px] tracking-widest border-b border-surface-variant">AKSI</th>
@endcan
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
@forelse($rabItems as $item)
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-6 py-4 font-label-caps text-[11px] text-on-surface-variant">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
<td class="px-6 py-4 font-bold text-on-surface">{{ $item->uraian_pekerjaan }}<span class="block font-normal text-[11px] text-on-surface-variant">{{ $item->kategori }}</span></td>
<td class="px-6 py-4 text-center">{{ number_format($item->volume, 0, ',', '.') }}</td>
<td class="px-6 py-4 text-center">{{ $item->satuan }}</td>
<td class="px-6 py-4 text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
<td class="px-6 py-4 text-right">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
<td class="px-6 py-4 text-right text-on-surface-variant">-</td>
@can('manage-rab')
<td class="px-6 py-4 text-center">
<div class="flex items-center justify-center gap-1">
    <button type="button"
            class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all"
            title="Edit"
            onclick="editRabItem({
                kategori: {{ Js::from($item->kategori) }},
                uraian_pekerjaan: {{ Js::from($item->uraian_pekerjaan) }},
                volume: {{ Js::from($item->volume) }},
                satuan: {{ Js::from($item->satuan) }},
                harga_satuan: {{ Js::from($item->harga_satuan) }},
                updateUrl: {{ Js::from(route('rab.update', [$proyek, $item])) }}
            })">
        <span class="material-symbols-outlined text-[18px]">edit</span>
    </button>
    <form method="POST" action="{{ route('rab.destroy', [$proyek, $item]) }}" onsubmit="return confirm('Hapus item RAB ini?')">
        @csrf @method('DELETE')
        <button type="submit"
                class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all"
                title="Hapus">
            <span class="material-symbols-outlined text-[18px]">delete</span>
        </button>
    </form>
</div>
</td>
@endcan
</tr>
@empty
<tr><td colspan="8" class="px-6 py-10 text-center font-body-sm text-body-sm text-on-surface-variant">Belum ada item RAB untuk proyek ini.</td></tr>
@endforelse
</tbody>
<tfoot>
<tr class="bg-surface-container text-primary font-bold">
<td class="px-6 py-4 text-right font-label-caps" colspan="4">TOTAL RAB</td>
<td class="px-6 py-4 text-right">Rp {{ number_format($totalRab, 0, ',', '.') }}</td>
<td class="px-6 py-4 text-right">-</td>
<td class="px-6 py-4 text-right">-</td>
<td></td>
</tr>
</tfoot>
</table>
</div>
<!-- Asymmetric Detail Section -->
<div class="flex flex-col lg:flex-row gap-8">
<div class="lg:w-2/3">
<div class="bg-surface-container-lowest border border-surface-variant p-8 relative overflow-hidden">
<h3 class="font-headline-sm text-headline-sm mb-6">Nilai RAB per Kategori</h3>
@if($rabPerKategori->isEmpty())
<p class="font-body-sm text-body-sm text-on-surface-variant py-12 text-center">Belum ada item RAB untuk ditampilkan breakdown-nya.</p>
@else
<div class="h-64 flex items-end justify-between gap-3 px-2">
@foreach($rabPerKategori as $kategori => $nilai)
<div class="flex-1 flex flex-col items-center justify-end h-full" title="Rp {{ number_format($nilai, 0, ',', '.') }}">
<span class="text-[10px] font-bold mb-1">{{ number_format($nilai / 1000000, 1) }}Jt</span>
<div class="w-full bg-primary rounded-t transition-all" style="height: {{ max(8, round(($nilai / $maxKategoriValue) * 100)) }}%"></div>
<span class="text-[10px] mt-2 font-label-caps text-center">{{ Str::limit($kategori, 12) }}</span>
</div>
@endforeach
</div>
@endif
<div class="mt-8 pt-8 border-t border-surface-variant flex gap-8">
<div>
<p class="text-xs text-on-surface-variant font-label-caps mb-1">TOTAL RAB</p>
<p class="font-bold text-lg">Rp {{ number_format($totalRab, 0, ',', '.') }}</p>
</div>
<div>
<p class="text-xs text-on-surface-variant font-label-caps mb-1">REALISASI (DARI KEUANGAN)</p>
<p class="font-bold text-lg {{ $persenTerpakai > 100 ? 'text-error' : 'text-[#2e7d32]' }}">Rp {{ number_format($totalRealisasi, 0, ',', '.') }} ({{ $persenTerpakai }}%)</p>
</div>
</div>
</div>
</div>
<div class="lg:w-1/3">
<div class="bg-surface-container-lowest border border-surface-variant p-8 h-full">
<h3 class="font-headline-sm text-headline-sm mb-6">Ringkasan Kategori</h3>
<div class="space-y-4">
@forelse($rabPerKategori as $kategori => $nilai)
<div class="p-3 border border-surface-variant rounded-lg">
<p class="font-bold text-sm">{{ $kategori }}</p>
<p class="text-xs text-on-surface-variant">Rp {{ number_format($nilai, 0, ',', '.') }} &middot; {{ $totalRab > 0 ? round(($nilai / $totalRab) * 100) : 0 }}% dari total RAB</p>
</div>
@empty
<p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada kategori RAB.</p>
@endforelse
</div>
</div>
</div>
</div>

@can('manage-rab')
<script>
    const RAB_STORE_URL = "{{ route('rab.store', $proyek) }}";

    function editRabItem(item) {
        document.getElementById('rab-kategori').value = item.kategori;
        document.getElementById('rab-uraian').value = item.uraian_pekerjaan;
        document.getElementById('rab-volume').value = item.volume;
        document.getElementById('rab-satuan').value = item.satuan;
        document.getElementById('rab-harga').value = item.harga_satuan;

        const form = document.getElementById('form-rab');
        form.action = item.updateUrl;
        document.getElementById('form-rab-method').value = 'PUT';
        document.getElementById('form-rab-title').textContent = 'Edit Item RAB: ' + item.uraian_pekerjaan;
        document.getElementById('form-rab-submit').textContent = 'Simpan Perubahan';
        document.getElementById('form-rab-cancel-edit').classList.remove('hidden');

        document.getElementById('form-tambah-rab').classList.remove('hidden');
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetRabForm() {
        const form = document.getElementById('form-rab');
        form.reset();
        form.action = RAB_STORE_URL;
        document.getElementById('form-rab-method').value = 'POST';
        document.getElementById('form-rab-title').textContent = 'Tambah Item RAB';
        document.getElementById('form-rab-submit').textContent = 'Simpan Item RAB';
        document.getElementById('form-rab-cancel-edit').classList.add('hidden');
    }
</script>
@endcan
@endsection
