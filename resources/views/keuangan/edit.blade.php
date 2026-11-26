@extends('layouts.app')

@section('title', 'Edit Transaksi')
@section('page-title', 'Keuangan')
@section('back-url', route('keuangan.index'))

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card title="Edit Transaksi">
        <form method="POST" action="{{ route('keuangan.update', $transaksi) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <x-form-group name="jenis" label="Jenis">
                <select name="jenis" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required>
                    <option value="pemasukan" {{ $transaksi->jenis === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="pengeluaran" {{ $transaksi->jenis === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </x-form-group>
            <x-form-group name="kategori" label="Kategori">
                <input name="kategori" value="{{ old('kategori', $transaksi->kategori) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            </x-form-group>
            <x-form-group name="jumlah" label="Jumlah (Rp)">
                <input type="number" step="0.01" name="jumlah" value="{{ old('jumlah', $transaksi->jumlah) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            </x-form-group>
            <x-form-group name="tanggal" label="Tanggal">
                <input type="date" name="tanggal" value="{{ \Carbon\Carbon::parse($transaksi->tanggal)->toDateString() }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            </x-form-group>
            <x-form-group name="nama_toko" label="Nama Toko/Perusahaan">
                <input name="nama_toko" value="{{ old('nama_toko', $transaksi->nama_toko) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>
            <x-form-group name="proyek_id" label="Proyek (opsional)">
                <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                    <option value="">- Umum / Non-proyek -</option>
                    @foreach(\App\Models\Proyek::all() as $p)
                        <option value="{{ $p->id }}" {{ $transaksi->proyek_id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </x-form-group>
            <div class="md:col-span-2">
                <x-form-group name="keterangan" label="Keterangan">
                    <input name="keterangan" value="{{ old('keterangan', $transaksi->keterangan) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            </div>
            <div class="md:col-span-2">
                <x-form-group name="foto_nota" label="Ganti Foto Nota (opsional)">
                    @if($transaksi->foto_nota_path)
                        <img src="{{ asset('storage/' . $transaksi->foto_nota_path) }}" class="w-32 h-32 object-cover rounded border border-outline-variant mb-2"/>
                    @endif
                    <input type="file" name="foto_nota" accept="image/*" class="block w-full text-sm"/>
                </x-form-group>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('keuangan.show', $transaksi) }}"><x-button variant="secondary">Batal</x-button></a>
                <x-button type="submit">Simpan Perubahan</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
