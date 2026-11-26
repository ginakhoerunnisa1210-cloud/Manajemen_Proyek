@extends('layouts.app')

@section('title', 'Edit Pekerja')
@section('page-title', 'Data Pekerja')
@section('back-url', route('pekerja.index'))

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card title="Edit Pekerja: {{ $pekerja->nama }}">
        <form method="POST" action="{{ route('pekerja.update', $pekerja) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-group name="nama" label="Nama Pekerja">
                    <input name="nama" value="{{ old('nama', $pekerja->nama) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                </x-form-group>
                <x-form-group name="peran" label="Peran / Jabatan">
                    <input name="peran" value="{{ old('peran', $pekerja->peran) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="no_telepon" label="No. Telepon">
                    <input name="no_telepon" value="{{ old('no_telepon', $pekerja->no_telepon) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="proyek_id" label="Proyek">
                    <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                        <option value="">- Belum ditentukan -</option>
                        @foreach($proyeks as $p)
                            <option value="{{ $p->id }}" {{ old('proyek_id', $pekerja->proyek_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </x-form-group>
                <x-form-group name="tarif_harian" label="Gaji / Tarif Harian (Rp)">
                    <input type="number" name="tarif_harian" min="0" step="1000"
                           value="{{ old('tarif_harian', $pekerja->tarif_harian) }}"
                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                           placeholder="Contoh: 150000"/>
                </x-form-group>
            </div>
            <label class="flex items-center gap-2 font-body-sm text-body-sm">
                <input type="hidden" name="aktif" value="0"/>
                <input type="checkbox" name="aktif" value="1" {{ old('aktif', $pekerja->aktif) ? 'checked' : '' }} class="rounded"/>
                Pekerja aktif (nonaktifkan jika sudah tidak bekerja, tanpa menghapus riwayat absensinya)
            </label>

            <div class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg">
                <span class="material-symbols-outlined {{ $pekerja->wajah_terdaftar ? 'text-green-600' : 'text-amber-600' }}">face</span>
                <span class="font-body-sm text-body-sm flex-1">
                    Status wajah: <strong>{{ $pekerja->wajah_terdaftar ? 'Sudah terdaftar' : 'Belum terdaftar' }}</strong>
                </span>
                <a href="{{ route('pekerja.registerFace', $pekerja) }}" class="text-primary text-body-sm font-bold hover:underline">
                    {{ $pekerja->wajah_terdaftar ? 'Daftarkan ulang' : 'Daftarkan sekarang' }} →
                </a>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('pekerja.index') }}"><x-button variant="secondary">Batal</x-button></a>
                <x-button type="submit">Simpan Perubahan</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
