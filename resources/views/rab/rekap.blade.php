@extends('layouts.app')

@section('title', 'Rekap RAB')
@section('page-title', 'RAB')
@section('back-url', route('rab.show', $proyek))

@section('content')
{{-- Breadcrumb & Header --}}
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-2">
            <a href="{{ route('proyek.index') }}">Proyek</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('proyek.show', $proyek) }}">{{ $proyek->nama }}</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('rab.show', $proyek) }}">RAB Detail</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary font-semibold">Rekapitulasi RAB</span>
        </div>
        <h2 class="font-display-lg text-display-lg text-primary">Rekapitulasi RAB</h2>
        <p class="text-on-surface-variant">{{ $proyek->nama }} &mdash; {{ $proyek->kode_proyek }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('rab.show', $proyek) }}"
           class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors text-sm">
            <span class="material-symbols-outlined text-sm">arrow_back</span> RAB Detail
        </a>
        @can('manage-rab')
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false"
                    class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">download</span> Export
                <span class="material-symbols-outlined text-[16px]">expand_more</span>
            </button>
            <div x-show="open" x-transition
                 class="absolute left-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
                <a href="{{ route('rab.rekap.export', $proyek) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
                </a>
                <a href="{{ route('rab.rekap.pdf', $proyek) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                    <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
                </a>
            </div>
        </div>
        @endcan
    </div>
</div>

{{-- Navigasi sub-modul RAB --}}
<div class="flex gap-1 mb-8 border-b border-surface-variant">
    <a href="{{ route('rab.show', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Detail RAB
    </a>
    <a href="{{ route('rab.rekap', $proyek) }}"
       class="px-4 py-2.5 text-sm font-semibold border-b-2 border-primary text-primary">
        Rekapitulasi
    </a>
    <a href="{{ route('rab.cut-fill', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Cut and Fill
    </a>
    <a href="{{ route('rab.bobot', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Bobot Pekerjaan
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
        <p class="font-label-caps text-on-surface-variant mb-1 text-[11px]">TOTAL RAB</p>
        <p class="text-2xl font-bold text-primary">Rp {{ number_format($totalRab, 0, ',', '.') }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
        <p class="font-label-caps text-on-surface-variant mb-1 text-[11px]">DIBULATKAN</p>
        <p class="text-2xl font-bold">Rp {{ number_format($totalRabBulatkan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
        <p class="font-label-caps text-on-surface-variant mb-1 text-[11px]">REALISASI PENGELUARAN</p>
        <p class="text-2xl font-bold {{ $totalRealisasi > $totalRab ? 'text-red-600' : 'text-green-700' }}">
            Rp {{ number_format($totalRealisasi, 0, ',', '.') }}
        </p>
    </div>
</div>

{{-- Tabel Rekapitulasi --}}
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-surface-variant">
        <h3 class="font-headline-sm text-[15px]">Rekapitulasi Rencana Anggaran Biaya</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="px-6 py-3 text-left font-label-caps text-[10px] text-on-surface-variant w-16">NO</th>
                    <th class="px-6 py-3 text-left font-label-caps text-[10px] text-on-surface-variant">DESKRIPSI PEKERJAAN</th>
                    <th class="px-6 py-3 text-right font-label-caps text-[10px] text-on-surface-variant w-48">JUMLAH (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php $grupNo = 'A'; @endphp
                @forelse($grouped as $group)
                    {{-- Baris kelompok --}}
                    <tr class="bg-surface-container-low/60">
                        <td class="px-6 py-3 font-bold text-primary">{{ $grupNo }}</td>
                        <td class="px-6 py-3 font-bold uppercase">{{ $group['kategori'] }}</td>
                        <td class="px-6 py-3"></td>
                    </tr>

                    {{-- Sub-item --}}
                    @php $subNo = 'I'; @endphp
                    @foreach($group['items'] as $item)
                    <tr class="border-t border-surface-variant hover:bg-surface-container-low/40 transition-colors">
                        <td class="px-6 py-3 text-on-surface-variant pl-10">{{ $subNo }}</td>
                        <td class="px-6 py-3">{{ $item->uraian_pekerjaan }}</td>
                        <td class="px-6 py-3 text-right">Rp {{ number_format($item->jumlah, 2, ',', '.') }}</td>
                    </tr>
                    @php
                        $romanMap = ['I'=>'II','II'=>'III','III'=>'IV','IV'=>'V','V'=>'VI','VI'=>'VII','VII'=>'VIII','VIII'=>'IX','IX'=>'X'];
                        $subNo = $romanMap[$subNo] ?? $subNo.'I';
                    @endphp
                    @endforeach

                    {{-- Subtotal kelompok --}}
                    <tr class="border-t-2 border-outline-variant bg-surface-container-low">
                        <td class="px-6 py-3"></td>
                        <td class="px-6 py-3 font-bold text-right uppercase">Subtotal {{ $grupNo }}</td>
                        <td class="px-6 py-3 text-right font-bold">Rp {{ number_format($group['subtotal'], 2, ',', '.') }}</td>
                    </tr>

                    @php $grupNo = chr(ord($grupNo) + 1); @endphp
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-on-surface-variant">
                            Belum ada item RAB. <a href="{{ route('rab.show', $proyek) }}" class="text-primary underline">Tambah item RAB</a> terlebih dahulu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($grouped->isNotEmpty())
            <tfoot>
                <tr class="bg-primary text-white">
                    <td class="px-6 py-4"></td>
                    <td class="px-6 py-4 font-bold text-right uppercase">TOTAL</td>
                    <td class="px-6 py-4 text-right font-bold text-lg">Rp {{ number_format($totalRab, 2, ',', '.') }}</td>
                </tr>
                <tr class="border-t border-outline-variant bg-surface-container-low">
                    <td class="px-6 py-4"></td>
                    <td class="px-6 py-4 font-bold text-right uppercase">DIBULATKAN</td>
                    <td class="px-6 py-4 text-right font-bold text-lg">Rp {{ number_format($totalRabBulatkan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

{{-- Catatan --}}
<div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-800">
    <span class="font-semibold">Catatan:</span> Nilai RAB dapat berubah berdasarkan keadaan lapangan, gambar desain, dan gambar kerja baru yang sudah disetujui.
</div>
@endsection
