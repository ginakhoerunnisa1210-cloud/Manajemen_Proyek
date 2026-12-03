@extends('layouts.app')

@section('title', 'Kurva-S')
@section('page-title', 'RAB')
@section('back-url', route('rab.show', $proyek))

@section('content')

{{-- Breadcrumb & Header --}}
<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-2">
            <a href="{{ route('proyek.index') }}">Proyek</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('proyek.show', $proyek) }}">{{ $proyek->nama }}</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('rab.show', $proyek) }}">RAB</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary font-semibold">Kurva-S</span>
        </div>
        <h2 class="font-display-lg text-display-lg text-primary">Kurva - S</h2>
        <p class="text-on-surface-variant">{{ $proyek->nama }} &mdash; {{ $proyek->kode_proyek }}</p>
    </div>
    <div class="flex gap-2 flex-wrap">
        @can('manage-rab')
        <button onclick="document.getElementById('panel-setup-minggu').classList.toggle('hidden')"
                class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors text-sm">
            <span class="material-symbols-outlined text-sm">calendar_month</span> Setup Minggu
        </button>
        @endcan
        @if($minggus->isNotEmpty())
        @can('export-rab')
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false"
                    class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">download</span> Export
                <span class="material-symbols-outlined text-[16px]">expand_more</span>
            </button>
            <div x-show="open" x-transition
                 class="absolute left-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
                <a href="{{ route('rab.bobot.export', $proyek) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
                </a>
                <a href="{{ route('rab.bobot.pdf', $proyek) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                    <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
                </a>
            </div>
        </div>
        @endcan
        @endif
    </div>
</div>

{{-- Tab navigasi --}}
<div class="flex gap-1 mb-8 border-b border-surface-variant">
    <a href="{{ route('rab.show', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Detail RAB
    </a>
    <a href="{{ route('rab.rekap', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Rekapitulasi
    </a>
    <a href="{{ route('rab.cut-fill', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Cut and Fill
    </a>
    <a href="{{ route('rab.bobot', $proyek) }}"
       class="px-4 py-2.5 text-sm font-semibold border-b-2 border-primary text-primary">
        Kurva-S
    </a>
</div>

{{-- ── Panel Setup Minggu (PM only) ──────────────────────────────── --}}
@can('manage-rab')
<div id="panel-setup-minggu" class="hidden mb-8 bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant flex items-center justify-between">
        <h3 class="font-semibold text-sm">Setup Minggu Proyek</h3>
        <span class="text-xs text-on-surface-variant">Definisikan minggu M1, M2, ... beserta tanggal mulai dan status libur</span>
    </div>
    <form method="POST" action="{{ route('rab.bobot.setup-minggu', $proyek) }}" id="form-setup-minggu" class="p-6">
        @csrf
        <div id="minggu-rows" class="space-y-3 mb-4">
            @if($minggus->isNotEmpty())
                @foreach($minggus as $m)
                <div class="minggu-row flex flex-wrap items-center gap-3">
                    <span class="text-sm font-medium w-10 text-center">M{{ $m->minggu_ke }}</span>
                    <input type="hidden" name="minggu_ke[]" value="{{ $m->minggu_ke }}"/>
                    <div>
                        <label class="block text-[10px] text-on-surface-variant mb-0.5">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai[]" value="{{ $m->tanggal_mulai->toDateString() }}"
                               class="px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                    </div>
                    <div>
                        <label class="block text-[10px] text-on-surface-variant mb-0.5">Label (opsional)</label>
                        <input type="text" name="label[]" value="{{ $m->label }}" placeholder="M{{ $m->minggu_ke }}"
                               class="w-20 px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                    </div>
                    <div class="flex items-center gap-1.5 mt-4">
                        <input type="checkbox" name="is_libur[{{ $loop->index }}]" id="libur_{{ $loop->index }}"
                               {{ $m->is_libur ? 'checked' : '' }}
                               class="rounded border-outline-variant"/>
                        <label for="libur_{{ $loop->index }}" class="text-xs text-on-surface-variant">Libur</label>
                    </div>
                    <button type="button" onclick="this.closest('.minggu-row').remove()"
                            class="mt-4 text-error hover:underline text-xs">Hapus</button>
                </div>
                @endforeach
            @else
                {{-- Default: buat M1 --}}
                <div class="minggu-row flex flex-wrap items-center gap-3">
                    <span class="text-sm font-medium w-10 text-center">M1</span>
                    <input type="hidden" name="minggu_ke[]" value="1"/>
                    <div>
                        <label class="block text-[10px] text-on-surface-variant mb-0.5">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai[]" value="{{ now()->startOfWeek()->toDateString() }}"
                               class="px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                    </div>
                    <div>
                        <label class="block text-[10px] text-on-surface-variant mb-0.5">Label (opsional)</label>
                        <input type="text" name="label[]" value="M1" placeholder="M1"
                               class="w-20 px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                    </div>
                    <div class="flex items-center gap-1.5 mt-4">
                        <input type="checkbox" name="is_libur[0]" id="libur_0" class="rounded border-outline-variant"/>
                        <label for="libur_0" class="text-xs text-on-surface-variant">Libur</label>
                    </div>
                    <button type="button" onclick="this.closest('.minggu-row').remove()"
                            class="mt-4 text-error hover:underline text-xs">Hapus</button>
                </div>
            @endif
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="tambahMinggu()"
                    class="px-4 py-2 border border-outline-variant rounded text-sm flex items-center gap-1 hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-sm">add</span> Tambah Minggu
            </button>
            <button type="submit"
                    class="px-5 py-2 bg-primary text-white rounded text-sm hover:bg-black transition-colors">
                Simpan Setup Minggu
            </button>
        </div>
    </form>
</div>
@endcan

@if($items->isEmpty())
    <div class="bg-surface-container-lowest border border-surface-variant rounded-lg p-10 text-center text-on-surface-variant">
        Belum ada item RAB. <a href="{{ route('rab.show', $proyek) }}" class="text-primary underline">Tambah item RAB</a> terlebih dahulu.
    </div>
@elseif($minggus->isEmpty())
    <div class="bg-amber-50 border border-amber-200 rounded-lg p-8 text-center text-amber-800">
        <span class="material-symbols-outlined text-4xl mb-2 block">calendar_month</span>
        <p class="font-semibold mb-1">Setup Minggu Belum Dilakukan</p>
        <p class="text-sm">Klik tombol <strong>Setup Minggu</strong> di atas untuk mendefinisikan minggu-minggu proyek (M1, M2, ...) sebelum mengisi data Kurva-S.</p>
    </div>
@else

{{-- ── Summary Cards ──────────────────────────────────────────────── --}}
@php
    $lastMk         = $minggus->last()->minggu_ke;
    $cumRLast       = $kumulatifRencana[$lastMk]   ?? 0;
    $cumALast       = $kumulatifRealisasi[$lastMk] ?? 0;
    $deviasiLast    = $deviasi[$lastMk]            ?? 0;
    // Cari minggu terakhir yang ada realisasi
    $lastRealisasiMk = null;
    foreach($minggus->reverse() as $m) {
        $mk = $m->minggu_ke;
        $ada = false;
        foreach($items as $item) {
            if(($bobotMap[$item->id][$mk]['realisasi'] ?? 0) > 0) { $ada = true; break; }
        }
        if($ada) { $lastRealisasiMk = $mk; break; }
    }
    $progresAktual = $lastRealisasiMk ? ($kumulatifRealisasi[$lastRealisasiMk] ?? 0) : 0;
    $progresRencana = $lastRealisasiMk ? ($kumulatifRencana[$lastRealisasiMk] ?? 0) : 0;
    $devAktual = $lastRealisasiMk ? ($deviasi[$lastRealisasiMk] ?? 0) : 0;
@endphp
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
        <p class="text-[10px] font-label-caps text-on-surface-variant mb-1">TOTAL MINGGU</p>
        <p class="text-2xl font-bold text-primary">{{ $totalMinggu }}</p>
        <p class="text-xs text-on-surface-variant mt-1">M1 — M{{ $lastMk }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
        <p class="text-[10px] font-label-caps text-on-surface-variant mb-1">RENCANA KUMULATIF</p>
        <p class="text-2xl font-bold">{{ number_format($progresRencana, 2) }}%</p>
        <p class="text-xs text-on-surface-variant mt-1">s/d minggu {{ $lastRealisasiMk ? "M{$lastRealisasiMk}" : '-' }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-5 rounded-lg">
        <p class="text-[10px] font-label-caps text-on-surface-variant mb-1">REALISASI KUMULATIF</p>
        <p class="text-2xl font-bold {{ $progresAktual >= $progresRencana ? 'text-green-700' : 'text-red-600' }}">
            {{ number_format($progresAktual, 2) }}%
        </p>
        <p class="text-xs text-on-surface-variant mt-1">s/d minggu {{ $lastRealisasiMk ? "M{$lastRealisasiMk}" : '-' }}</p>
    </div>
    <div class="{{ $devAktual >= 0 ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }} border p-5 rounded-lg">
        <p class="text-[10px] font-label-caps {{ $devAktual >= 0 ? 'text-green-800' : 'text-red-800' }} mb-1">DEVIASI</p>
        <p class="text-2xl font-bold {{ $devAktual >= 0 ? 'text-green-700' : 'text-red-600' }}">
            {{ $devAktual >= 0 ? '+' : '' }}{{ number_format($devAktual, 2) }}%
        </p>
        <p class="text-xs {{ $devAktual >= 0 ? 'text-green-700' : 'text-red-700' }} mt-1">
            {{ $devAktual >= 0 ? 'Di atas rencana' : 'Di bawah rencana' }}
        </p>
    </div>
</div>

{{-- ── Grafik Kurva-S ──────────────────────────────────────────────── --}}
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg p-6 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-headline-sm text-[14px]">Grafik Kurva-S</h3>
        <div class="flex gap-4 text-xs text-on-surface-variant">
            <span class="flex items-center gap-1.5">
                <span class="w-6 h-0.5 bg-primary inline-block"></span> Rencana Kumulatif
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-6 h-0.5 bg-red-500 inline-block"></span> Realisasi Kumulatif
            </span>
        </div>
    </div>
    <div class="relative h-64">
        <canvas id="kurva-s-chart"></canvas>
    </div>
</div>

{{-- ── Form Input Rencana / Realisasi (PM only) ───────────────────── --}}
@can('manage-rab')
<div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-4">
        <h3 class="font-semibold text-sm">Input Data Kurva-S</h3>
        <div class="flex gap-2 ml-auto">
            <button onclick="setTipe('rencana')" id="btn-tipe-rencana"
                    class="px-4 py-1.5 text-sm rounded-lg border transition-colors bg-primary text-white border-primary">
                Rencana
            </button>
            <button onclick="setTipe('realisasi')" id="btn-tipe-realisasi"
                    class="px-4 py-1.5 text-sm rounded-lg border transition-colors border-outline-variant text-on-surface-variant hover:bg-surface-container-low">
                Realisasi
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('rab.bobot.store', $proyek) }}" id="form-bobot" class="p-6">
        @csrf
        <input type="hidden" name="tipe" id="input-tipe" value="rencana"/>

        {{-- Pilih minggu --}}
        <div class="flex flex-wrap gap-2 mb-5">
            <label class="text-sm font-medium self-center text-on-surface-variant">Minggu:</label>
            @foreach($minggus as $m)
            <label class="cursor-pointer">
                <input type="radio" name="minggu_ke" value="{{ $m->minggu_ke }}"
                       {{ $loop->first ? 'checked' : '' }} class="peer sr-only"/>
                <span class="px-3 py-1.5 text-xs rounded-lg border transition-colors
                             peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary
                             {{ $m->is_libur ? 'bg-red-50 border-red-300 text-red-700' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
                    {{ $m->label ?: "M{$m->minggu_ke}" }}
                    @if($m->is_libur)<span class="ml-1 text-[9px]">LIBUR</span>@endif
                </span>
            </label>
            @endforeach
        </div>

        {{-- Tabel input per item --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm mb-4">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="px-4 py-2 text-left font-label-caps text-[10px] text-on-surface-variant">URAIAN PEKERJAAN</th>
                        <th class="px-4 py-2 text-center font-label-caps text-[10px] text-on-surface-variant w-24">BOBOT (%)</th>
                        <th class="px-4 py-2 text-center font-label-caps text-[10px] text-on-surface-variant w-48" id="th-tipe-label">
                            RENCANA MINGGU INI (%)
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant" id="tbody-input">
                    @foreach($items as $item)
                    <tr class="hover:bg-surface-container-low/40">
                        <td class="px-4 py-2.5">
                            <span class="font-medium">{{ $item->uraian_pekerjaan }}</span>
                            <span class="text-on-surface-variant text-xs block">{{ $item->kategori }}</span>
                        </td>
                        <td class="px-4 py-2.5 text-center text-on-surface-variant">{{ $item->bobot_persen }}%</td>
                        <td class="px-4 py-2.5">
                            <input type="number" step="0.01" min="0" max="100"
                                   name="bobot[{{ $item->id }}]"
                                   data-item-id="{{ $item->id }}"
                                   data-rencana="{{ json_encode($bobotMap[$item->id] ?? []) }}"
                                   placeholder="0.00"
                                   class="bobot-input w-full px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm text-center"/>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2.5 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-black transition-colors">
                Simpan Data
            </button>
        </div>
    </form>
</div>
@endcan

{{-- ── Tabel Kurva-S Horizontal ───────────────────────────────────── --}}
<div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-surface-variant">
        <h3 class="font-headline-sm text-[14px]">Tabel Kurva-S</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="text-xs border-collapse w-full" style="min-width: {{ 320 + $totalMinggu * 60 }}px">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="px-3 py-2 text-left font-label-caps text-[10px] text-on-surface-variant border border-surface-variant sticky left-0 bg-surface-container-low z-10 w-48">DESKRIPSI PEKERJAAN</th>
                    <th class="px-3 py-2 text-right font-label-caps text-[10px] text-on-surface-variant border border-surface-variant w-28">JUMLAH (Rp)</th>
                    <th class="px-3 py-2 text-center font-label-caps text-[10px] text-on-surface-variant border border-surface-variant w-16">BOBOT</th>
                    <th class="px-3 py-2 text-left font-label-caps text-[10px] text-on-surface-variant border border-surface-variant w-20">R/A</th>
                    @foreach($minggus as $m)
                    <th class="px-2 py-2 text-center font-label-caps text-[10px] border border-surface-variant w-14
                               {{ $m->is_libur ? 'bg-red-100 text-red-700' : 'text-on-surface-variant' }}">
                        {{ $m->label ?: "M{$m->minggu_ke}" }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                @php $bobot = $item->bobot_persen; @endphp

                {{-- Baris Rencana --}}
                <tr class="hover:bg-surface-container-low/30 transition-colors">
                    <td class="px-3 py-2 border border-surface-variant sticky left-0 bg-white z-10" rowspan="2">
                        <span class="font-semibold block">{{ $item->uraian_pekerjaan }}</span>
                        <span class="text-on-surface-variant">{{ $item->kategori }}</span>
                    </td>
                    <td class="px-3 py-2 text-right border border-surface-variant" rowspan="2">
                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>
                    <td class="px-3 py-2 text-center border border-surface-variant" rowspan="2">
                        {{ $bobot }}%
                    </td>
                    <td class="px-3 py-2 font-semibold border border-surface-variant text-primary">Rencana</td>
                    @foreach($minggus as $m)
                    @php $val = $bobotMap[$item->id][$m->minggu_ke]['rencana'] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant {{ $m->is_libur ? 'bg-red-50' : '' }}">
                        {{ $val > 0 ? number_format($val, 2).'%' : '' }}
                    </td>
                    @endforeach
                </tr>

                {{-- Baris Realisasi --}}
                <tr class="hover:bg-surface-container-low/30 transition-colors">
                    <td class="px-3 py-2 font-semibold border border-surface-variant text-red-600">Realisasi</td>
                    @foreach($minggus as $m)
                    @php $val = $bobotMap[$item->id][$m->minggu_ke]['realisasi'] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant {{ $m->is_libur ? 'bg-red-50' : '' }}
                               {{ $val > 0 ? 'text-red-600 font-medium' : '' }}">
                        {{ $val > 0 ? number_format($val, 2).'%' : '' }}
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>

            {{-- Footer: Total, Rencana Kumulatif, Realisasi Kumulatif, Deviasi --}}
            <tfoot>
                {{-- Total per minggu --}}
                <tr class="bg-surface-container-low font-bold border-t-2 border-outline-variant">
                    <td colspan="3" class="px-3 py-2 text-right border border-surface-variant sticky left-0 bg-surface-container-low z-10">TOTAL</td>
                    <td class="px-3 py-2 text-center border border-surface-variant text-[10px]">100%</td>
                    @foreach($minggus as $m)
                    <td class="px-2 py-2 border border-surface-variant {{ $m->is_libur ? 'bg-red-50' : '' }}"></td>
                    @endforeach
                </tr>

                {{-- Rencana per minggu --}}
                <tr class="bg-blue-50">
                    <td colspan="4" class="px-3 py-2 font-bold text-[11px] border border-surface-variant sticky left-0 bg-blue-50 z-10">RENCANA PEKERJAAN</td>
                    @foreach($minggus as $m)
                    @php $val = $perMinggu[$m->minggu_ke]['rencana'] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant {{ $m->is_libur ? 'bg-red-100' : '' }}">
                        {{ $val > 0 ? number_format($val, 2).'%' : '0.00%' }}
                    </td>
                    @endforeach
                </tr>

                {{-- Rencana kumulatif --}}
                <tr class="bg-blue-100">
                    <td colspan="4" class="px-3 py-2 font-bold text-[11px] border border-surface-variant sticky left-0 bg-blue-100 z-10">RENCANA KUMULATIF</td>
                    @foreach($minggus as $m)
                    @php $val = $kumulatifRencana[$m->minggu_ke] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant font-semibold {{ $m->is_libur ? 'bg-red-100' : '' }}">
                        {{ number_format($val, 2) }}%
                    </td>
                    @endforeach
                </tr>

                {{-- Realisasi per minggu --}}
                <tr class="bg-red-50">
                    <td colspan="4" class="px-3 py-2 font-bold text-red-700 text-[11px] border border-surface-variant sticky left-0 bg-red-50 z-10">REALISASI PEKERJAAN</td>
                    @foreach($minggus as $m)
                    @php $val = $perMinggu[$m->minggu_ke]['realisasi'] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant text-red-600 {{ $m->is_libur ? 'bg-red-100' : '' }}">
                        {{ $val > 0 ? number_format($val, 2).'%' : '0.00%' }}
                    </td>
                    @endforeach
                </tr>

                {{-- Realisasi kumulatif --}}
                <tr class="bg-red-100">
                    <td colspan="4" class="px-3 py-2 font-bold text-red-700 text-[11px] border border-surface-variant sticky left-0 bg-red-100 z-10">REALISASI KUMULATIF</td>
                    @foreach($minggus as $m)
                    @php $val = $kumulatifRealisasi[$m->minggu_ke] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant font-semibold text-red-600 {{ $m->is_libur ? 'bg-red-200' : '' }}">
                        {{ number_format($val, 2) }}%
                    </td>
                    @endforeach
                </tr>

                {{-- Deviasi --}}
                <tr class="bg-surface-container-low">
                    <td colspan="4" class="px-3 py-2 font-bold text-[11px] border border-surface-variant sticky left-0 bg-surface-container-low z-10">DEVIASI</td>
                    @foreach($minggus as $m)
                    @php $val = $deviasi[$m->minggu_ke] ?? 0; @endphp
                    <td class="px-2 py-2 text-center border border-surface-variant font-semibold
                               {{ $val < 0 ? 'text-red-600' : ($val > 0 ? 'text-green-700' : 'text-on-surface-variant') }}
                               {{ $m->is_libur ? 'bg-red-50' : '' }}">
                        {{ $val != 0 ? ($val > 0 ? '+' : '') . number_format($val, 2) . '%' : '0.00%' }}
                    </td>
                    @endforeach
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endif

{{-- ── Scripts ─────────────────────────────────────────────────────── --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
// ── Setup Minggu — tambah baris baru ──────────────────────────────
let mingguCount = {{ $minggus->count() ?: 1 }};

function tambahMinggu() {
    mingguCount++;
    const container = document.getElementById('minggu-rows');
    const idx = container.querySelectorAll('.minggu-row').length;
    const div = document.createElement('div');
    div.className = 'minggu-row flex flex-wrap items-center gap-3';
    div.innerHTML = `
        <span class="text-sm font-medium w-10 text-center">M${mingguCount}</span>
        <input type="hidden" name="minggu_ke[]" value="${mingguCount}"/>
        <div>
            <label class="block text-[10px] text-on-surface-variant mb-0.5">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai[]"
                   class="px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </div>
        <div>
            <label class="block text-[10px] text-on-surface-variant mb-0.5">Label (opsional)</label>
            <input type="text" name="label[]" value="M${mingguCount}" placeholder="M${mingguCount}"
                   class="w-20 px-3 py-1.5 bg-surface-container-low border border-outline-variant rounded text-sm"/>
        </div>
        <div class="flex items-center gap-1.5 mt-4">
            <input type="checkbox" name="is_libur[${idx}]" id="libur_${idx}" class="rounded border-outline-variant"/>
            <label for="libur_${idx}" class="text-xs text-on-surface-variant">Libur</label>
        </div>
        <button type="button" onclick="this.closest('.minggu-row').remove()"
                class="mt-4 text-error hover:underline text-xs">Hapus</button>
    `;
    container.appendChild(div);
}

// ── Toggle Rencana / Realisasi ────────────────────────────────────
let currentTipe = 'rencana';

function setTipe(tipe) {
    currentTipe = tipe;
    document.getElementById('input-tipe').value = tipe;

    const btnR = document.getElementById('btn-tipe-rencana');
    const btnA = document.getElementById('btn-tipe-realisasi');
    const thLabel = document.getElementById('th-tipe-label');

    if (tipe === 'rencana') {
        btnR.className = 'px-4 py-1.5 text-sm rounded-lg border transition-colors bg-primary text-white border-primary';
        btnA.className = 'px-4 py-1.5 text-sm rounded-lg border transition-colors border-outline-variant text-on-surface-variant hover:bg-surface-container-low';
        thLabel.textContent = 'RENCANA MINGGU INI (%)';
    } else {
        btnA.className = 'px-4 py-1.5 text-sm rounded-lg border transition-colors bg-red-600 text-white border-red-600';
        btnR.className = 'px-4 py-1.5 text-sm rounded-lg border transition-colors border-outline-variant text-on-surface-variant hover:bg-surface-container-low';
        thLabel.textContent = 'REALISASI MINGGU INI (%)';
    }

    updateInputValues();
}

// Update nilai input sesuai minggu yang dipilih dan tipe
document.querySelectorAll('input[name="minggu_ke"]').forEach(radio => {
    radio.addEventListener('change', updateInputValues);
});

function updateInputValues() {
    const mingguKe = parseInt(document.querySelector('input[name="minggu_ke"]:checked')?.value || 1);
    document.querySelectorAll('.bobot-input').forEach(input => {
        const itemData = JSON.parse(input.getAttribute('data-rencana') || '{}');
        const weekData = itemData[mingguKe] || {};
        input.value = weekData[currentTipe] > 0 ? weekData[currentTipe] : '';
        input.placeholder = '0.00';
    });
}

// Init
updateInputValues();

// ── Grafik Kurva-S ────────────────────────────────────────────────
@if($minggus->isNotEmpty())
const labels = @json($minggus->pluck('label')->map(fn($l, $i) => $l ?: 'M'.($i+1))->values());
const rencanaData    = @json(array_values($kumulatifRencana));
const realisasiData  = @json(array_values($kumulatifRealisasi));
const isLiburFlags   = @json($minggus->pluck('is_libur')->values());

const ctx = document.getElementById('kurva-s-chart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels,
        datasets: [
            {
                label: 'Rencana Kumulatif (%)',
                data: rencanaData,
                borderColor: '#1a1a2e',
                backgroundColor: 'rgba(26,26,46,0.08)',
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: '#1a1a2e',
                tension: 0.3,
                fill: false,
            },
            {
                label: 'Realisasi Kumulatif (%)',
                data: realisasiData,
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220,38,38,0.08)',
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: '#dc2626',
                borderDash: [4, 3],
                tension: 0.3,
                fill: false,
            },
        ],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'bottom', labels: { boxWidth: 16, font: { size: 11 } } },
            tooltip: {
                callbacks: {
                    label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y.toFixed(2)}%`,
                }
            }
        },
        scales: {
            x: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 10 } } },
            y: {
                min: 0, max: 100,
                ticks: { callback: v => v + '%', font: { size: 10 } },
                grid: { color: 'rgba(0,0,0,0.05)' },
            }
        }
    }
});
@endif
</script>
@endpush

@endsection
