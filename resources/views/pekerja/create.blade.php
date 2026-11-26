@extends('layouts.app')

@section('title', 'Tambah Pekerja')
@section('page-title', 'Data Pekerja')
@section('back-url', route('pekerja.index'))

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card title="Tambah Pekerja">
        <form method="POST" action="{{ route('pekerja.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-group name="nama" label="Nama Pekerja">
                    <input name="nama" value="{{ old('nama') }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                </x-form-group>
                <x-form-group name="peran" label="Peran / Jabatan">
                    <input name="peran" value="{{ old('peran') }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" placeholder="Tukang, Mandor, dll"/>
                </x-form-group>
                <x-form-group name="no_telepon" label="No. Telepon">
                    <input name="no_telepon" value="{{ old('no_telepon') }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="proyek_id" label="Proyek">
                    <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                        <option value="">- Belum ditentukan -</option>
                        @foreach($proyeks as $p)
                            <option value="{{ $p->id }}" {{ old('proyek_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </x-form-group>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Setelah disimpan, Anda akan diarahkan langsung ke halaman kamera untuk mendaftarkan wajah pekerja ini.</p>
            <div class="flex justify-end gap-2">
                <a href="{{ route('pekerja.index') }}"><x-button variant="secondary">Batal</x-button></a>
                <x-button type="submit">Simpan &amp; Daftarkan Wajah</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
