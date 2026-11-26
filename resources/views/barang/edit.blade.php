@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page-title', 'Barang / Gudang')
@section('back-url', route('barang.index'))

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card title="Edit Barang: {{ $barang->nama }}">
        <form method="POST" action="{{ route('barang.update', $barang) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <x-form-group name="nama" label="Nama Barang">
                <input name="nama" value="{{ old('nama', $barang->nama) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            </x-form-group>
            <x-form-group name="kategori" label="Kategori">
                <input name="kategori" value="{{ old('kategori', $barang->kategori) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>
            <x-form-group name="satuan" label="Satuan">
                <input name="satuan" value="{{ old('satuan', $barang->satuan) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            </x-form-group>
            <x-form-group name="lokasi_gudang" label="Lokasi Gudang">
                <input name="lokasi_gudang" value="{{ old('lokasi_gudang', $barang->lokasi_gudang) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>
            <x-form-group name="stok" label="Stok Saat Ini">
                <input type="number" step="0.01" name="stok" value="{{ old('stok', $barang->stok) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            </x-form-group>
            <x-form-group name="stok_minimum" label="Stok Minimum">
                <input type="number" step="0.01" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>
            <p class="md:col-span-2 font-body-sm text-body-sm text-on-surface-variant">
                Catatan: mengubah "Stok Saat Ini" di sini langsung menimpa angka stok tanpa mencatat riwayat mutasi.
                Untuk mencatat barang masuk/keluar dengan riwayat, gunakan menu Mutasi Stok di halaman utama Barang.
            </p>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('barang.index') }}"><x-button variant="secondary">Batal</x-button></a>
                <x-button type="submit">Simpan Perubahan</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
