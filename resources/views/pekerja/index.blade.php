@extends('layouts.app')

@section('title', 'Data Pekerja')
@section('page-title', 'Data Pekerja')

@section('content')
<div class="flex flex-col md:flex-row gap-4 mb-6 justify-between items-start md:items-center">
    <form method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
        <div class="relative w-full md:w-72">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-60">search</span>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full bg-surface-container-lowest border border-surface-variant pl-10 pr-4 py-2.5 rounded-lg text-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all"
                   placeholder="Cari nama pekerja..." onchange="this.form.submit()"/>
        </div>
        <select name="proyek_id" onchange="this.form.submit()" class="bg-surface-container-lowest border border-surface-variant px-4 py-2.5 rounded-lg text-body-sm">
            <option value="">Semua Proyek</option>
            @foreach($proyeks as $p)
                <option value="{{ $p->id }}" {{ request('proyek_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
            @endforeach
        </select>
    </form>

    <div class="flex gap-2 w-full md:w-auto">
        <a href="{{ route('absensi.index') }}" class="flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-surface-variant rounded-lg text-body-sm hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Absensi
        </a>
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false"
                    class="flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-outline-variant rounded-lg text-body-sm font-bold hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span>EXPORT
                <span class="material-symbols-outlined text-[16px]">expand_more</span>
            </button>
            <div x-show="open" x-transition
                 class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px] py-1">
                <a href="{{ route('pekerja.export', request()->only('search','proyek_id')) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
                </a>
                <a href="{{ route('pekerja.export-pdf', request()->only('search','proyek_id')) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                    <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
                </a>
            </div>
        </div>
        <a href="{{ route('pekerja.create') }}" class="flex-1 md:flex-none bg-primary text-on-primary px-6 py-2.5 rounded-lg font-body-lg flex items-center justify-center gap-2 hover:bg-[#222222] transition-colors active:scale-95 duration-150">
            <span class="material-symbols-outlined">add</span> Tambah Pekerja
        </a>
    </div>
</div>

<x-table :headers="['Nama', 'Peran', 'Proyek', 'No. Telepon', 'Wajah', 'Status', 'Aksi']">
    @forelse($pekerjas as $p)
        <tr class="hover:bg-surface-container-low transition-colors">
            <td class="px-4 py-3 font-body-lg">{{ $p->nama }}</td>
            <td class="px-4 py-3 font-body-sm">{{ $p->peran ?? '-' }}</td>
            <td class="px-4 py-3 font-body-sm">{{ $p->proyek->nama ?? '-' }}</td>
            <td class="px-4 py-3 font-body-sm">{{ $p->no_telepon ?? '-' }}</td>
            <td class="px-4 py-3">
                @if($p->wajah_terdaftar)
                    <span class="px-2 py-1 bg-green-50 text-green-700 text-[10px] font-bold rounded uppercase flex items-center gap-1 w-fit">
                        <span class="material-symbols-outlined text-[14px]">verified</span> Terdaftar
                    </span>
                @else
                    <span class="px-2 py-1 bg-amber-50 text-amber-700 text-[10px] font-bold rounded uppercase flex items-center gap-1 w-fit">
                        <span class="material-symbols-outlined text-[14px]">warning</span> Belum
                    </span>
                @endif
            </td>
            <td class="px-4 py-3">
                <span class="px-2 py-1 {{ $p->aktif ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' }} text-[10px] font-bold rounded uppercase">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('pekerja.registerFace', $p) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="{{ $p->wajah_terdaftar ? 'Daftarkan ulang wajah' : 'Daftarkan wajah' }}">
                        <span class="material-symbols-outlined text-[18px] {{ $p->wajah_terdaftar ? 'text-on-surface-variant' : 'text-primary' }}">face</span>
                    </a>
                    <a href="{{ route('pekerja.edit', $p) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </a>
                    <form method="POST" action="{{ route('pekerja.destroy', $p) }}" onsubmit="return confirm('Hapus pekerja ini? Data wajah yang terdaftar juga akan ikut terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="px-4 py-10 text-center text-on-surface-variant">Belum ada data pekerja. Tambahkan pekerja lalu daftarkan wajahnya agar bisa dipakai untuk absensi otomatis.</td></tr>
    @endforelse
</x-table>

<div class="mt-4">{{ $pekerjas->links() }}</div>
@endsection
