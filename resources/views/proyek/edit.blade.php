@extends('layouts.app')

@section('title', 'Edit Proyek')
@section('page-title', 'Proyek')
@section('back-url', route('proyek.index'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <x-card title="Edit Proyek: {{ $proyek->nama }}">
        <form method="POST" action="{{ route('proyek.update', $proyek) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-group name="nama" label="Nama Proyek">
                    <input name="nama" value="{{ old('nama', $proyek->nama) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                </x-form-group>
                <x-form-group name="klien" label="Klien">
                    <input name="klien" value="{{ old('klien', $proyek->klien) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="lokasi" label="Lokasi">
                    <input name="lokasi" id="lokasi-input" value="{{ old('lokasi', $proyek->lokasi) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="nilai_kontrak" label="Nilai Kontrak (Rp)">
                    <input type="number" step="0.01" name="nilai_kontrak" value="{{ old('nilai_kontrak', $proyek->nilai_kontrak) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="status" label="Status">
                    <select name="status" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required>
                        @foreach(['perencanaan','berjalan','selesai','ditangguhkan','terlambat'] as $s)
                            <option value="{{ $s }}" {{ $proyek->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </x-form-group>
                <x-form-group name="progress_percent" label="Progress (%)">
                    <input type="number" min="0" max="100" name="progress_percent" value="{{ old('progress_percent', $proyek->progress_percent) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="project_manager_id" label="Project Manager">
                    <select name="project_manager_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                        <option value="">- Belum ditentukan -</option>
                        @foreach($managers as $m)
                            <option value="{{ $m->id }}" {{ $proyek->project_manager_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </x-form-group>
                <x-form-group name="admin_ids" label="Admin Proyek">
                    <select name="admin_ids[]" multiple class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm min-h-24">
                        @foreach($admins as $a)
                            <option value="{{ $a->id }}" {{ in_array($a->id, old('admin_ids', $proyek->admins->pluck('id')->all())) ? 'selected' : '' }}>{{ $a->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-on-surface-variant mt-1">Admin yang dipilih hanya menangani data proyek ini.</p>
                </x-form-group>
            </div>
            <x-form-group name="deskripsi" label="Deskripsi">
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
            </x-form-group>
            <div class="flex justify-between items-center">
                <div class="flex gap-2">
                    <a href="{{ route('proyek.show', $proyek) }}"><x-button variant="secondary">Batal</x-button></a>
                    <x-button type="submit">Simpan Perubahan</x-button>
                </div>
            </div>
        </form>
        <form method="POST" action="{{ route('proyek.destroy', $proyek) }}" class="mt-4" onsubmit="return confirm('Yakin hapus proyek ini? Semua data terkait (RAB, progress, dll) akan ikut terhapus.')">
            @csrf @method('DELETE')
            <x-button type="submit" variant="danger">Hapus Proyek</x-button>
        </form>
    </x-card>
</div>
@endsection
