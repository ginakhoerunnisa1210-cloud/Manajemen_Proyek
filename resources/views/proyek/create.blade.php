@extends('layouts.app')

@section('title', 'Tambah Proyek')
@section('page-title', 'Proyek')
@section('back-url', route('proyek.index'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <x-card title="Tambah Proyek Baru">
        <form method="POST" action="{{ route('proyek.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-group name="nama" label="Nama Proyek">
                    <input name="nama" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                </x-form-group>
                <x-form-group name="perusahaan_id" label="Klien / Perusahaan / Partner">
                    <select name="perusahaan_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                        <option value="">- Belum dipilih -</option>
                        @foreach($perusahaans as $p)
                            <option value="{{ $p->id }}" {{ old('perusahaan_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    @can('manage-perusahaan')
                        @if($perusahaans->isEmpty())
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                Belum ada data perusahaan/partner. <a href="{{ route('perusahaan.create') }}" class="text-primary hover:underline">Tambah dulu di sini</a>.
                            </p>
                        @endif
                    @endcan
                </x-form-group>
                <x-form-group name="lokasi" label="Lokasi">
                    <input name="lokasi" id="lokasi-input" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="nilai_kontrak" label="Nilai Kontrak (Rp)">
                    <input type="number" step="0.01" name="nilai_kontrak" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="project_manager_id" label="Project Manager">
                    <select name="project_manager_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                        <option value="">- Belum ditentukan -</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ old('project_manager_id') == $manager->id ? 'selected' : '' }}>{{ $manager->name }} ({{ $manager->email }})</option>
                        @endforeach
                    </select>
                </x-form-group>
                <x-form-group name="admin_ids" label="Admin Proyek">
                    <select name="admin_ids[]" multiple class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm min-h-24">
                        @foreach($admins as $a)
                            <option value="{{ $a->id }}" {{ in_array($a->id, old('admin_ids', [])) ? 'selected' : '' }}>{{ $a->name }} ({{ $a->email }})</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-on-surface-variant mt-1">Pilih satu atau beberapa Admin yang menangani proyek ini.</p>
                </x-form-group>
                <x-form-group name="tanggal_mulai" label="Tanggal Mulai">
                    <input type="date" name="tanggal_mulai" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="tanggal_selesai" label="Tanggal Selesai">
                    <input type="date" name="tanggal_selesai" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            </div>
            <x-form-group name="deskripsi" label="Deskripsi">
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"></textarea>
            </x-form-group>
            <div class="flex justify-end gap-2">
                <a href="{{ route('proyek.index') }}"><x-button variant="secondary">Batal</x-button></a>
                <x-button type="submit">Simpan Proyek</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
