@extends('layouts.app')

@section('title', 'Edit Dokumentasi')
@section('page-title', 'Edit Dokumentasi')
@section('back-url', route('dokumentasi.index'))

@section('content')
<div class="p-4 md:p-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('dokumentasi.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm font-bold hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Kembali ke Galeri
            </a>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
            <h2 class="font-headline-sm text-headline-sm mb-6">Edit Dokumentasi</h2>

            @php
                $filePath = ltrim(str_replace('storage/', '', $dokumentasi->file_path ?? ''), '/');
                $fileUrl = asset('storage/' . $filePath);
                $isImage = in_array(strtolower(pathinfo($filePath, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp','svg']);
            @endphp

            @if($isImage)
            <div class="mb-6">
                <p class="text-label-md font-label-md text-on-surface-variant uppercase mb-2">Pratinjau Saat Ini</p>
                <img src="{{ $fileUrl }}" alt="{{ $dokumentasi->judul }}" class="h-40 w-full object-cover rounded-lg border border-outline-variant"/>
            </div>
            @endif

            <form method="POST" action="{{ route('dokumentasi.update', $dokumentasi) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')

                <x-form-group name="proyek_id" label="Proyek">
                    <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required>
                        @foreach($proyeks as $p)
                            <option value="{{ $p->id }}" {{ old('proyek_id', $dokumentasi->proyek_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </x-form-group>

                <x-form-group name="judul" label="Judul">
                    <input name="judul" value="{{ old('judul', $dokumentasi->judul) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                </x-form-group>

                <x-form-group name="kategori" label="Kategori">
                    <input name="kategori" value="{{ old('kategori', $dokumentasi->kategori) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" placeholder="Struktur / MEP / Finishing"/>
                </x-form-group>

                <x-form-group name="tanggal" label="Tanggal">
                    <input type="date" name="tanggal" value="{{ old('tanggal', $dokumentasi->tanggal?->toDateString()) }}" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>

                <x-form-group name="file" label="Ganti File (opsional)">
                    <input type="file" name="file" accept="image/*,.pdf" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                    <p class="text-xs text-on-surface-variant mt-1">Kosongkan jika tidak ingin mengganti file.</p>
                </x-form-group>

                <div class="flex justify-end gap-2 pt-4 border-t border-outline-variant">
                    <a href="{{ route('dokumentasi.index') }}"><x-button variant="secondary">Batal</x-button></a>
                    <x-button type="submit">Simpan Perubahan</x-button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
