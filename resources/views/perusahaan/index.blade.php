@extends('layouts.app')

@section('title', 'Perusahaan / Partner')
@section('page-title', 'Perusahaan / Partner')

@section('content')
<div class="flex flex-col md:flex-row gap-4 mb-6 justify-between items-start md:items-center">
    <form method="GET" class="relative w-full md:w-80">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-60">search</span>
        <input type="text" name="search" value="{{ request('search') }}"
               class="w-full bg-surface-container-lowest border border-surface-variant pl-10 pr-4 py-2.5 rounded-lg text-body-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all"
               placeholder="Cari nama perusahaan/partner..." onchange="this.form.submit()"/>
    </form>

    @can('manage-perusahaan')
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" @click.outside="open = false"
                class="w-full md:w-auto px-4 py-2.5 border border-outline-variant rounded-lg font-body-lg flex items-center justify-center gap-2 hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-sm">download</span>EXPORT
            <span class="material-symbols-outlined text-[16px]">expand_more</span>
        </button>
        <div x-show="open" x-transition
             class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px] py-1">
            <a href="{{ route('perusahaan.export', request()->only('search')) }}"
               class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
            </a>
            <a href="{{ route('perusahaan.export-pdf', request()->only('search')) }}"
               class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
            </a>
        </div>
    </div>
    <a href="{{ route('perusahaan.create') }}"
       class="w-full md:w-auto bg-primary text-on-primary px-6 py-2.5 rounded-lg font-body-lg flex items-center justify-center gap-2 hover:bg-[#222222] transition-colors active:scale-95 duration-150">
        <span class="material-symbols-outlined">add</span>
        Tambah Perusahaan
    </a>
    @endcan
</div>

<x-table :headers="['Nama Perusahaan', 'PIC', 'Telepon', 'Email', 'Jumlah Proyek', 'Aksi']">
    @forelse($perusahaans as $p)
        <tr class="hover:bg-surface-container-low transition-colors">
            <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                    @if($p->logo_path)<img src="{{ asset('storage/'.$p->logo_path) }}" class="w-10 h-10 object-contain rounded border"/>@endif
                    <div>
                        <a href="{{ route('perusahaan.show', $p) }}" class="font-body-lg text-primary hover:underline">{{ $p->nama }}</a>
                        <p class="text-xs text-on-surface-variant">{{ $p->jenis === 'perusahaan' ? 'Perusahaan sendiri' : 'Partner' }}</p>
                        @if($p->alamat)<p class="font-body-sm text-on-surface-variant">{{ $p->alamat }}</p>@endif
                    </div>
                </div>
            </td>
            <td class="px-4 py-3 font-body-sm">{{ $p->pic ?? '-' }}</td>
            <td class="px-4 py-3 font-body-sm">{{ $p->telepon ?? '-' }}</td>
            <td class="px-4 py-3 font-body-sm">{{ $p->email ?? '-' }}</td>
            <td class="px-4 py-3 font-body-sm">{{ $p->proyeks()->count() }}</td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('perusahaan.show', $p) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Lihat detail">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </a>
                    @can('manage-perusahaan')
                        <a href="{{ route('perusahaan.edit', $p) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </a>
                        <form method="POST" action="{{ route('perusahaan.destroy', $p) }}" onsubmit="return confirm('Hapus perusahaan/partner ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    @endcan
                <span class="text-xs text-on-surface-variant">{{ $p->jenis === 'perusahaan' ? 'Perusahaan sendiri' : 'Partner' }}</span>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-4 py-10 text-center text-on-surface-variant">Belum ada data perusahaan/partner.</td></tr>
    @endforelse
</x-table>

<div class="mt-4">{{ $perusahaans->links() }}</div>
@endsection
