@extends('layouts.app')

@section('title', 'Modul Barang')
@section('page-title', 'Barang / Gudang')

@section('content')
<!-- Inventory Summary Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
<!-- Total Barang Card -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant mb-1">TOTAL BARANG</p>
<h3 class="font-stat-number text-stat-number text-primary">{{ $totalBarang }}</h3>
</div>
<div class="mt-4 flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">inventory_2</span>
<span class="text-body-sm font-medium">Jenis barang terdaftar</span>
</div>
</div>
<!-- Stok Rendah Card (Alert) -->
<div class="bg-error-container border border-error p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-error-container mb-1">STOK RENDAH</p>
<h3 class="font-stat-number text-stat-number text-error">{{ $stokRendahCount }}</h3>
</div>
<div class="mt-4 flex items-center gap-2 text-error">
<span class="material-symbols-outlined text-[16px]">priority_high</span>
<span class="text-body-sm font-medium">Perlu Order Segera</span>
</div>
</div>
<!-- Barang Masuk Card -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant mb-1">MASUK (7 HARI)</p>
<h3 class="font-stat-number text-stat-number text-primary">{{ number_format($masukSeminggu, 0, ',', '.') }}</h3>
</div>
<div class="mt-4 flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">download</span>
<span class="text-body-sm">Total unit masuk</span>
</div>
</div>
<!-- Barang Keluar Card -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col justify-between">
<div>
<p class="font-label-caps text-label-caps text-on-surface-variant mb-1">KELUAR (7 HARI)</p>
<h3 class="font-stat-number text-stat-number text-primary">{{ number_format($keluarSeminggu, 0, ',', '.') }}</h3>
</div>
<div class="mt-4 flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">upload</span>
<span class="text-body-sm">Total unit keluar</span>
</div>
</div>
</div>
<!-- Inventory List Section -->
<div class="bg-surface-container-lowest border border-surface-variant overflow-hidden">
<!-- Tabs Header -->
<div class="flex border-b border-surface-variant">
<a href="{{ request()->fullUrlWithQuery(['tab' => 'list']) }}" class="flex-1 md:flex-none px-6 py-4 font-label-caps text-label-caps transition-colors {{ $tab === 'list' ? 'text-primary border-b-2 border-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                    LIST BARANG
                </a>
<a href="{{ request()->fullUrlWithQuery(['tab' => 'masuk']) }}" class="flex-1 md:flex-none px-6 py-4 font-label-caps text-label-caps transition-colors {{ $tab === 'masuk' ? 'text-primary border-b-2 border-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                    BARANG MASUK
                </a>
<a href="{{ request()->fullUrlWithQuery(['tab' => 'keluar']) }}" class="flex-1 md:flex-none px-6 py-4 font-label-caps text-label-caps transition-colors {{ $tab === 'keluar' ? 'text-primary border-b-2 border-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                    BARANG KELUAR
                </a>
</div>
<!-- Table Actions -->
<div class="p-6 flex flex-col md:flex-row gap-4 justify-between items-center bg-surface-container-lowest">
<form method="GET" class="relative w-full md:w-96">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-lg focus:ring-2 focus:ring-primary text-body-sm" placeholder="Cari nama barang atau kategori..." type="text" onchange="this.form.submit()"/>
</form>
<div class="flex gap-2 w-full md:w-auto">
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.outside="open = false"
            class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2 border border-outline-variant hover:bg-surface-container-low transition-colors text-body-sm font-medium">
        <span class="material-symbols-outlined text-[18px]">download</span>EXPORT
        <span class="material-symbols-outlined text-[16px]">expand_more</span>
    </button>
    <div x-show="open" x-transition
         class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px] py-1">
        <a href="{{ route('barang.export', request()->only('search')) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
        </a>
        <a href="{{ route('barang.export-pdf', request()->only('search')) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
            <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
        </a>
    </div>
</div>
@can('manage-barang')
<a href="{{ route('barang.scan-nota') }}"
   class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2 border border-outline-variant hover:bg-surface-container-low transition-colors text-body-sm font-medium">
    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
    Scan Nota
</a>
<button class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2 bg-primary text-on-primary hover:bg-[#222222] transition-colors text-body-sm font-medium" onclick="document.getElementById('form-tambah-barang').classList.toggle('hidden')">
<span class="material-symbols-outlined text-[18px]">add</span>
                        Barang Baru
                    </button>
@endcan
</div>
</div>
@can('manage-barang')
<div id="form-tambah-barang" class="hidden px-6 pb-6">
    <form method="POST" action="{{ route('barang.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 bg-surface-container-low p-4 rounded">
        @csrf
        <x-form-group name="nama" label="Nama Barang">
            <input name="nama" class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <x-form-group name="kategori" label="Kategori">
            <input name="kategori" class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm"/>
        </x-form-group>
        <x-form-group name="satuan" label="Satuan">
            <input name="satuan" class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <x-form-group name="stok" label="Tambah Stok">
            <input type="number" step="0.01" min="0" name="stok" value="0" class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <div class="md:col-span-5">
            <x-button type="submit">Simpan Barang</x-button>
        </div>
    </form>
</div>
@endcan
@if($tab === 'list')

{{-- Filter Proyek untuk tab list --}}
<div class="px-6 pt-4 pb-3 flex flex-wrap items-center gap-2 border-b border-surface-variant">
    <a href="{{ request()->fullUrlWithQuery(['proyek_id' => null]) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors
              {{ !$proyekId ? 'bg-primary text-white border-primary' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
        Semua
    </a>
    <div class="relative">
        <button onclick="document.getElementById('dropdown-proyek-list').classList.toggle('hidden')"
                class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors flex items-center gap-1
                       {{ $proyekId ? 'bg-primary text-white border-primary' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
            {{ $proyekId ? $proyeks->firstWhere('id', $proyekId)?->nama : 'Pilih Proyek' }}
            <span class="material-symbols-outlined text-[16px]">expand_more</span>
        </button>
        <div id="dropdown-proyek-list" class="hidden absolute left-0 top-full mt-1 z-20 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[200px] py-1">
            @foreach($proyeks as $p)
            <a href="{{ request()->fullUrlWithQuery(['proyek_id' => $p->id]) }}"
               class="block px-4 py-2 text-sm hover:bg-surface-container-low transition-colors
                      {{ $proyekId == $p->id ? 'font-bold text-primary' : 'text-on-surface' }}">
                {{ $p->nama }}
            </a>
            @endforeach
        </div>
    </div>
    <script>
    document.addEventListener('click', function(e) {
        const dd = document.getElementById('dropdown-proyek-list');
        if (!dd) return;
        if (!e.target.closest('#dropdown-proyek-list') && !e.target.closest('button[onclick*="dropdown-proyek-list"]')) {
            dd.classList.add('hidden');
        }
    });
    </script>
</div>

@if($proyekId)
<div class="px-6 py-2 bg-blue-50 border-b border-blue-100 text-xs text-blue-700 flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[14px]">info</span>
    Menampilkan barang yang digunakan di proyek <strong>{{ $proyeks->firstWhere('id', $proyekId)?->nama }}</strong>.
    Kolom <strong>Stok Proyek</strong> adalah stok net dari mutasi proyek tersebut.
</div>
@endif

<!-- Data Table -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low">
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">NAMA BARANG</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">KATEGORI</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">SATUAN</th>
@if($proyekId)
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">STOK PROYEK</th>
@endif
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">STOK TOTAL</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">MIN. STOK</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-center">STATUS</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-center">AKSI</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
@forelse($barangs as $barang)
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-6 py-4 font-medium text-primary">{{ $barang->nama }}</td>
<td class="px-6 py-4 text-on-surface-variant">{{ $barang->kategori ?? '-' }}</td>
<td class="px-6 py-4 text-on-surface-variant">{{ $barang->satuan }}</td>
@if($proyekId)
<td class="px-6 py-4 text-right font-bold text-blue-700">
    {{ number_format($stokPerProyek[$barang->id] ?? 0, 0, ',', '.') }}
</td>
@endif
<td class="px-6 py-4 text-right font-bold {{ $barang->isStokMenipis() ? 'text-error' : '' }}">{{ number_format($barang->stok, 0, ',', '.') }}</td>
<td class="px-6 py-4 text-right text-on-surface-variant">{{ number_format($barang->stok_minimum, 0, ',', '.') }}</td>
<td class="px-6 py-4">
<div class="flex justify-center">
@if($barang->isStokMenipis())
<span class="px-2 py-1 bg-red-100 text-red-700 font-label-caps text-[10px] rounded">STOK RENDAH</span>
@else
<span class="px-2 py-1 bg-green-100 text-green-700 font-label-caps text-[10px] rounded">AMAN</span>
@endif
</div>
</td>
<td class="px-6 py-4">
<div class="flex items-center justify-center gap-1.5">
@can('manage-barang')
<a href="{{ route('barang.edit', $barang) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
<span class="material-symbols-outlined text-[18px]">edit</span>
</a>
<form method="POST" action="{{ route('barang.destroy', $barang) }}" onsubmit="return confirm('Hapus barang ini?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
        <span class="material-symbols-outlined text-[18px]">delete</span>
    </button>
</form>
@else
<span class="text-on-surface-variant text-[11px]">-</span>
@endcan
</div>
</td>
</tr>
@empty
<tr><td colspan="{{ $proyekId ? 8 : 7 }}" class="px-6 py-10 text-center text-on-surface-variant">
    {{ $proyekId ? 'Belum ada barang yang digunakan di proyek ini.' : 'Belum ada data barang.' }}
</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="px-6 py-4">{{ $barangs->links() }}</div>
@else
<!-- Riwayat Mutasi (Barang Masuk / Keluar) — data sungguhan dari tabel barang_mutasis -->

{{-- Form input mutasi cepat --}}
@can('manage-barang')
<div class="px-6 py-5 border-b border-surface-variant bg-surface-container-low">

    {{-- Header form --}}
    <p class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
        @if($tab === 'masuk')
            <span class="material-symbols-outlined text-green-600 text-[18px]">add_circle</span>
            Tambah Stok Masuk
        @else
            <span class="material-symbols-outlined text-red-500 text-[18px]">remove_circle</span>
            Catat Barang Keluar
        @endif
    </p>

    {{-- datalist untuk autocomplete nama barang --}}
    <datalist id="daftar-barang">
        @foreach($barangs->getCollection() as $b)
            <option value="{{ $b->nama }}">{{ $b->satuan }}</option>
        @endforeach
    </datalist>

    <form method="POST" action="{{ route('barang.mutasi-cepat') }}" id="form-mutasi-cepat"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        @csrf
        <input type="hidden" name="jenis" value="{{ $tab }}">
        <input type="hidden" name="barang_id" id="barang-id-hidden">

        {{-- Nama Barang (combobox) --}}
        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Nama Barang</label>
            <input type="text"
                   name="nama"
                   id="nama-barang-input"
                   list="daftar-barang"
                   placeholder="Ketik atau pilih barang..."
                   autocomplete="off"
                   oninput="syncBarangId(this.value)"
                   onchange="syncBarangId(this.value)"
                   value="{{ old('nama') }}"
                   class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm focus:ring-2 focus:ring-primary focus:border-primary"
                   required/>
        </div>

        {{-- Jumlah --}}
        <div>
            <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">
                @if($tab === 'masuk')Tambah Stok @else Jumlah Keluar @endif
                <span id="satuan-label" class="font-normal normal-case"></span>
            </label>
            <input type="text" name="jumlah" inputmode="decimal" placeholder="0"
                   value="{{ old('jumlah') }}"
                   class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm focus:ring-2 focus:ring-primary focus:border-primary"
                   required/>
        </div>

        {{-- Proyek --}}
        <div>
            <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Proyek</label>
            <select name="proyek_id" class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm">
                <option value="">- Semua -</option>
                @foreach($proyeks as $p)
                    <option value="{{ $p->id }}" {{ (old('proyek_id', $proyekId)) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div>
            <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                   class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm focus:ring-2 focus:ring-primary focus:border-primary"
                   required/>
        </div>

        {{-- Keterangan --}}
        <div>
            <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Keterangan</label>
            <input type="text" name="keterangan" placeholder="Opsional" value="{{ old('keterangan') }}"
                   class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm focus:ring-2 focus:ring-primary focus:border-primary"/>
        </div>

        {{-- Submit --}}
        <div class="lg:col-span-6 flex justify-end pt-1">
            <button type="submit"
                    class="px-6 py-2 text-sm font-bold rounded transition-colors
                           {{ $tab === 'masuk' ? 'bg-green-600 hover:bg-green-700 text-white' : 'bg-red-600 hover:bg-red-700 text-white' }}">
                @if($tab === 'masuk')
                    <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-sm">add</span> Simpan Masuk</span>
                @else
                    <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-sm">remove</span> Simpan Keluar</span>
                @endif
            </button>
        </div>
    </form>
</div>

<script>
const barangMap = {
    @foreach($barangs->getCollection() as $b)
    {{ json_encode($b->nama) }}: { id: {{ $b->id }}, satuan: {{ json_encode($b->satuan) }} },
    @endforeach
};

function syncBarangId(val) {
    const match = barangMap[val] || barangMap[val.trim()];
    document.getElementById('barang-id-hidden').value = match ? match.id : '';
    document.getElementById('satuan-label').textContent = match ? '(' + match.satuan + ')' : '';
}

// Sync saat halaman load (kasus old() terisi)
syncBarangId(document.getElementById('nama-barang-input').value);
</script>
@endcan

{{-- Filter Proyek --}}
<div class="px-6 pt-4 pb-2 flex flex-wrap items-center gap-2 border-b border-surface-variant">
    <a href="{{ request()->fullUrlWithQuery(['proyek_id' => null]) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors
              {{ !$proyekId ? 'bg-primary text-white border-primary' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
        Semua
    </a>
    <div class="relative">
        <button onclick="document.getElementById('dropdown-proyek-barang').classList.toggle('hidden')"
                class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors flex items-center gap-1
                       {{ $proyekId ? 'bg-primary text-white border-primary' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
            {{ $proyekId ? $proyeks->firstWhere('id', $proyekId)?->nama : 'Pilih Proyek' }}
            <span class="material-symbols-outlined text-[16px]">expand_more</span>
        </button>
        <div id="dropdown-proyek-barang" class="hidden absolute left-0 top-full mt-1 z-20 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[200px] py-1">
            @foreach($proyeks as $p)
            <a href="{{ request()->fullUrlWithQuery(['proyek_id' => $p->id]) }}"
               class="block px-4 py-2 text-sm hover:bg-surface-container-low transition-colors
                      {{ $proyekId == $p->id ? 'font-bold text-primary' : 'text-on-surface' }}">
                {{ $p->nama }}
            </a>
            @endforeach
        </div>
    </div>
    <script>
    document.addEventListener('click', function(e) {
        const dd = document.getElementById('dropdown-proyek-barang');
        if (!dd) return;
        if (!e.target.closest('#dropdown-proyek-barang') && !e.target.closest('button[onclick]')) dd.classList.add('hidden');
    });
    </script>
</div>

<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low">
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">TANGGAL</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">NAMA BARANG</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">KATEGORI</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">JUMLAH</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">PROYEK</th>
<th class="px-6 py-4 font-label-caps text-label-caps text-on-surface-variant">KETERANGAN</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
@forelse($mutasis as $m)
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-6 py-4 text-on-surface-variant whitespace-nowrap">{{ $m->tanggal->translatedFormat('d M Y') }}</td>
<td class="px-6 py-4 font-medium text-primary">{{ $m->barang->nama ?? '-' }}</td>
<td class="px-6 py-4 text-on-surface-variant">
    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-bold rounded uppercase">
        {{ $m->barang->kategori ?? '-' }}
    </span>
</td>
<td class="px-6 py-4 text-right font-bold {{ $m->jenis === 'masuk' ? 'text-green-700' : 'text-error' }}">
    {{ $m->jenis === 'masuk' ? '+' : '-' }}{{ number_format($m->jumlah, 0, ',', '.') }}
    <span class="block text-[10px] font-normal text-on-surface-variant">{{ $m->barang->satuan ?? '' }}</span>
</td>
<td class="px-6 py-4 text-on-surface-variant">{{ $m->proyek->nama ?? '-' }}</td>
<td class="px-6 py-4 text-on-surface-variant">{{ $m->keterangan ?? '-' }}</td>
</tr>
@empty
<tr><td colspan="6" class="px-6 py-10 text-center text-on-surface-variant">Belum ada riwayat barang {{ $tab }}{{ $proyekId ? ' untuk proyek ini' : '' }}.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="px-6 py-4">{{ $mutasis->links() }}</div>
@endif
</div>
<!-- Inventory Alerts Section -->
<div class="mt-8">
<h3 class="font-headline-sm text-headline-sm text-primary mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-error">warning</span>
                Perhatian Stok
            </h3>
@if($barangStokRendah->isEmpty())
<div class="bg-surface-container-lowest border border-surface-variant p-6 text-center text-on-surface-variant font-body-sm">
    Tidak ada barang dengan stok di bawah batas minimum saat ini.
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
@foreach($barangStokRendah as $b)
<div class="bg-surface-container-lowest border border-surface-variant p-4 flex gap-4 items-start">
<div class="w-12 h-12 bg-error-container rounded-lg flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-error">inventory_2</span>
</div>
<div>
<p class="font-bold text-primary">{{ $b->nama }}</p>
<p class="text-body-sm text-on-surface-variant mt-1">Stok saat ini {{ number_format($b->stok, 0, ',', '.') }} {{ $b->satuan }}, di bawah batas minimum {{ number_format($b->stok_minimum, 0, ',', '.') }} {{ $b->satuan }}.</p>
@can('manage-barang')
<a href="{{ route('barang.edit', $b) }}" class="mt-3 inline-block text-body-sm font-bold text-primary hover:underline">Perbarui Stok →</a>
@endcan
</div>
</div>
@endforeach
</div>
@endif
</div>
@endsection
