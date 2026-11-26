@extends('layouts.app')

@section('title', 'Edit Perusahaan/Partner')
@section('page-title', 'Perusahaan / Partner')
@section('back-url', route('perusahaan.index'))

@section('content')
<div class="max-w-3xl mx-auto">
    <x-card title="Edit Perusahaan / Partner">
        <form method="POST" enctype="multipart/form-data" action="{{ route('perusahaan.update', $perusahaan) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-group name="logo" label="Logo Perusahaan / Partner"><input type="file" name="logo" accept="image/*" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>@if(isset($perusahaan) && $perusahaan->logo_path)<img src="{{ asset('storage/'.$perusahaan->logo_path) }}" class="h-16 w-16 object-contain border rounded mt-2"/>@endif</x-form-group>
                <x-form-group name="jenis" label="Jenis">
                    <select name="jenis" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required>
                        <option value="perusahaan" {{ old('jenis', isset($perusahaan) ? $perusahaan->jenis : 'partner') === 'perusahaan' ? 'selected' : '' }}>Perusahaan Sendiri</option>
                        <option value="partner" {{ old('jenis', isset($perusahaan) ? $perusahaan->jenis : 'partner') === 'partner' ? 'selected' : '' }}>Partner</option>
                    </select>
                </x-form-group>
                <x-form-group name="nama" label="Nama Perusahaan">
                    <input name="nama" value="{{ old('nama', $perusahaan->nama) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                </x-form-group>
                <x-form-group name="pic" label="PIC (Penanggung Jawab)">
                    <input name="pic" value="{{ old('pic', $perusahaan->pic) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="telepon" label="Nomor Telepon">
                    <input name="telepon" value="{{ old('telepon', $perusahaan->telepon) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="email" label="Email">
                    <input type="email" name="email" value="{{ old('email', $perusahaan->email) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-group name="npwp" label="NPWP">
                    <input name="npwp" value="{{ old('npwp', $perusahaan->npwp) }}" placeholder="XX.XXX.XXX.X-XXX.XXX" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="website" label="Website">
                    <input name="website" value="{{ old('website', $perusahaan->website) }}" placeholder="https://example.com" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            <x-form-group name="alamat" label="Alamat">
                <textarea name="alamat" rows="2" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">{{ old('alamat', $perusahaan->alamat) }}</textarea>
            </x-form-group>
            <x-form-group name="keterangan" label="Keterangan">
                <textarea name="keterangan" rows="2" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">{{ old('keterangan', $perusahaan->keterangan) }}</textarea>
            </x-form-group>
            <div class="flex justify-end gap-2">
                <a href="{{ route('perusahaan.index') }}"><x-button variant="secondary">Batal</x-button></a>
                <x-button type="submit">Simpan Perubahan</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
