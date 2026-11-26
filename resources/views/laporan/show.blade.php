@extends('layouts.app')

@section('title', 'Detail Laporan Harian')
@section('page-title', 'Laporan Harian')
@section('back-url', route('laporan.index'))

@section('content')
<div class="w-full max-w-6xl mx-auto">
<!-- Actions Bar -->
<div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
<h2 class="text-h3 font-h3 text-on-surface">Preview Dokumen</h2>
<div class="flex gap-md">
<!-- Secondary Button (Print) -->
<a class="flex items-center gap-sm px-md py-sm rounded border border-primary text-primary font-label-md text-label-md hover:bg-surface-container transition-colors focus:ring-2 focus:ring-primary outline-none" href="{{ route('laporan.pdf', $laporan) }}">
<span class="material-symbols-outlined text-[18px]">download</span>
                        Unduh PDF
                    </a>
<a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm font-bold hover:bg-surface-container-low transition-colors">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Kembali ke Daftar
                    </a>
</div>
</div>
<!-- Printable Document Container (A4 Proportions approx) -->
<div class="w-full max-w-5xl mx-auto bg-surface-container-lowest border border-outline-variant shadow-[0px_4px_12px_rgba(0,0,0,0.08)] p-6 sm:p-8 lg:p-10 mb-xl flex flex-col gap-lg overflow-hidden" id="printable-document">
<!-- Document Header -->
<div class="flex justify-between items-center border-b-2 border-on-surface pb-md gap-4">
    <!-- Kiri: Logo + Info Perusahaan -->
    <div class="flex items-center gap-md">
        <div class="w-16 h-16 border border-outline-variant flex items-center justify-center overflow-hidden shrink-0">
            @if($logoData)<img class="w-full h-full object-contain" src="{{ $logoData }}" alt="Logo {{ $kop->nama ?? 'perusahaan' }}">@else<span class="material-symbols-outlined text-on-surface text-[32px]">domain</span>@endif
        </div>
        <div>
            <h3 class="font-h3 text-h3 text-on-surface uppercase">{{ $kop->nama ?? '-' }}</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $kop->alamat ?? '-' }}<br/>Telp: {{ $kop->telepon ?? '-' }} | Email: {{ $kop->email ?? '-' }}</p>
        </div>
    </div>
    <!-- Kanan: Judul Dokumen -->
    <div class="text-right shrink-0">
        <h1 class="font-h1 text-h1 text-on-surface leading-tight tracking-tight uppercase">Laporan<br/>Harian</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-sm border border-outline-variant px-sm py-xs rounded inline-block">No. Dok: LH-{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>
</div>
<!-- Section 1: General Info -->
<div class="grid grid-cols-2 gap-x-xl gap-y-sm font-body-sm text-body-sm">
<div class="flex border-b border-outline-variant pb-xs">
<span class="w-[120px] font-semibold text-on-surface">Nama Proyek</span>
<span class="text-on-surface-variant">: {{ $laporan->proyek->nama }}</span>
</div>
<div class="flex border-b border-outline-variant pb-xs">
<span class="w-[120px] font-semibold text-on-surface">Hari / Tanggal</span>
<span class="text-on-surface-variant">: {{ $laporan->tanggal->translatedFormat('l, d F Y') }}</span>
</div>
<div class="flex border-b border-outline-variant pb-xs">
<span class="w-[120px] font-semibold text-on-surface">Lokasi</span>
<span class="text-on-surface-variant">: {{ $laporan->proyek->lokasi ?? '-' }}</span>
</div>
<div class="flex border-b border-outline-variant pb-xs">
<span class="w-[120px] font-semibold text-on-surface">Dibuat Oleh</span>
<span class="text-on-surface-variant">: {{ $laporan->pembuat->name ?? '-' }}</span>
</div>
<div class="flex col-span-2 border-b border-outline-variant pb-xs items-center gap-md">
<span class="w-[120px] font-semibold text-on-surface shrink-0">Kondisi Cuaca</span>
<div class="flex items-center gap-lg">
<span class="flex items-center gap-xs"><span class="material-symbols-outlined text-[16px]">wb_sunny</span> {{ $laporan->cuaca ?? '-' }}</span>
</div>
</div>
</div>
<!-- Two Column Layout for Data Density -->
<div class="grid grid-cols-2 gap-lg">
<!-- Section 2: Tenaga Kerja -->
<div class="border border-outline-variant rounded">
<div class="bg-surface-container px-md py-sm border-b border-outline-variant">
<h4 class="font-label-md text-label-md text-on-surface uppercase">A. Tenaga Kerja</h4>
</div>
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-lowest text-on-surface-variant border-b border-outline-variant">
<tr>
<th class="px-md py-xs font-table-header text-table-header">Kualifikasi</th>
<th class="px-md py-xs font-table-header text-table-header w-20 text-center">Jml (Org)</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">
@forelse($laporan->tenaga_kerja ?? [] as $row)
<tr><td class="px-md py-xs">{{ $row['jabatan'] ?? '-' }}</td><td class="px-md py-xs text-center">{{ $row['jumlah'] ?? 0 }}</td></tr>
@empty
<tr><td class="px-md py-xs">Seluruh Tenaga Kerja Lapangan</td><td class="px-md py-xs text-center">{{ $laporan->jumlah_tenaga_kerja }}</td></tr>
@endforelse
</tbody>
<tfoot class="bg-surface-container-low font-semibold border-t border-outline-variant">
<tr><td class="px-md py-xs text-right">Total:</td><td class="px-md py-xs text-center">{{ $laporan->jumlah_tenaga_kerja }}</td></tr>
</tfoot>
</table>
</div>
<!-- Section 3: Peralatan -->
<div class="border border-outline-variant rounded">
<div class="bg-surface-container px-md py-sm border-b border-outline-variant">
<h4 class="font-label-md text-label-md text-on-surface uppercase">B. Peralatan</h4>
</div>
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-lowest text-on-surface-variant border-b border-outline-variant">
<tr>
<th class="px-md py-xs font-table-header text-table-header">Jenis Alat</th>
<th class="px-md py-xs font-table-header text-table-header w-20 text-center">Jml</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">
@forelse($laporan->peralatan ?? [] as $row)
<tr><td class="px-md py-xs">{{ $row['nama'] ?? '-' }}</td><td class="px-md py-xs text-center">{{ $row['jumlah'] ?? 0 }}</td></tr>
@empty
<tr><td class="px-md py-xs text-on-surface-variant italic" colspan="2">Belum ada data peralatan.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
<!-- Section 4: Material Diterima -->
<div class="border border-outline-variant rounded">
<div class="bg-surface-container px-md py-sm border-b border-outline-variant">
<h4 class="font-label-md text-label-md text-on-surface uppercase">C. Penerimaan Material</h4>
</div>
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-lowest text-on-surface-variant border-b border-outline-variant">
<tr>
<th class="px-md py-xs font-table-header text-table-header w-12">No</th>
<th class="px-md py-xs font-table-header text-table-header">Nama Material</th>
<th class="px-md py-xs font-table-header text-table-header w-32">Volume</th>
<th class="px-md py-xs font-table-header text-table-header w-32">Satuan</th>
<th class="px-md py-xs font-table-header text-table-header">No. Surat Jalan</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">
@forelse($laporan->bahan ?? [] as $row)
<tr><td class="px-md py-xs">{{ $loop->iteration }}</td><td class="px-md py-xs">{{ $row['nama'] ?? '-' }}</td><td class="px-md py-xs">{{ $row['status'] ?? '-' }}</td><td class="px-md py-xs">{{ $row['satuan'] ?? '-' }}</td><td class="px-md py-xs">-</td></tr>
@empty
<tr><td class="px-md py-xs text-on-surface-variant italic" colspan="5">Belum ada data penerimaan material.</td></tr>
@endforelse
</tbody>
</table>
</div>
<!-- Section 5: Uraian Pekerjaan -->
<div class="border border-outline-variant rounded">
<div class="bg-surface-container px-md py-sm border-b border-outline-variant">
<h4 class="font-label-md text-label-md text-on-surface uppercase">D. Uraian Pekerjaan / Progress</h4>
</div>
<div class="p-md font-body-sm text-body-sm space-y-md">
<div>
<p class="font-semibold text-on-surface mb-xs">Progress Hari Ini:</p>
<p class="text-on-surface-variant whitespace-pre-line">{{ $laporan->progress_hari_ini ?? '-' }}</p>
</div>
@if($laporan->kendala)
<div>
<p class="font-semibold text-on-surface mb-xs">Kendala:</p>
<p class="text-on-surface-variant whitespace-pre-line">{{ $laporan->kendala }}</p>
</div>
@endif
@if($laporan->catatan)
<div>
<p class="font-semibold text-on-surface mb-xs">Catatan / Tindak Lanjut:</p>
<p class="text-on-surface-variant whitespace-pre-line">{{ $laporan->catatan }}</p>
</div>
@endif
@if($laporan->pekerjaan_diperiksa)
<div><p class="font-semibold text-on-surface mb-xs">Pekerjaan yang Diperiksa:</p><p class="text-on-surface-variant whitespace-pre-line">{{ $laporan->pekerjaan_diperiksa }}</p></div>
@endif
@if($laporan->instruksi)
<div><p class="font-semibold text-on-surface mb-xs">Instruksi yang Diberikan:</p><p class="text-on-surface-variant whitespace-pre-line">{{ $laporan->instruksi }}</p></div>
@endif
</div>
</div>
<!-- Section 6: Detail pekerjaan dan lampiran -->
<div class="border border-outline-variant rounded">
<div class="bg-surface-container px-md py-sm border-b border-outline-variant"><h4 class="font-label-md text-label-md text-on-surface uppercase">E. Pekerjaan dan Lampiran</h4></div>
<div class="p-md space-y-md">
@forelse($laporan->pekerjaan ?? [] as $work)
<div class="border-b border-outline-variant pb-md">
<p class="font-semibold">{{ $loop->iteration }}. {{ $work['uraian'] ?? '-' }}</p>
<p class="text-on-surface-variant">{{ $work['hasil'] ?? '-' }}</p>
@if(!empty($work['foto']))
<div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-2">
@foreach($work['foto'] as $fotoPath)<img class="aspect-video w-full object-cover border border-outline-variant" src="{{ asset('storage/' . $fotoPath) }}" alt="Lampiran pekerjaan">@endforeach
</div>
@endif
</div>
@empty
<p class="text-on-surface-variant italic">Belum ada rincian pekerjaan.</p>
@endforelse
</div>
</div>
<!-- Section 6: Dokumentasi (Photo Grid) -->
<div class="border border-outline-variant rounded">
<div class="bg-surface-container px-md py-sm border-b border-outline-variant">
<h4 class="font-label-md text-label-md text-on-surface uppercase">E. Dokumentasi Lapangan</h4>
</div>
<div class="p-md grid grid-cols-2 gap-md">
@forelse($laporan->foto ?? [] as $fotoPath)
<div class="border border-outline-variant p-sm flex flex-col gap-xs">
<div class="aspect-video w-full bg-surface-container-high rounded overflow-hidden">
<img class="w-full h-full object-cover" src="{{ asset('storage/' . $fotoPath) }}"/>
</div>
</div>
@empty
<p class="col-span-2 text-on-surface-variant italic text-body-sm">Belum ada foto dokumentasi yang diunggah untuk laporan ini.</p>
@endforelse
</div>
</div>
<!-- Section 7: Signatures -->
<div class="mt-lg pt-lg flex justify-between items-end font-body-sm text-body-sm text-center px-xl">
    <div class="flex flex-col items-center">
        <p class="mb-4">Dibuat Oleh,<br/><span class="font-semibold">Pelaksana Lapangan</span></p>
        <div class="w-36 h-20 border border-dashed border-outline-variant mb-2 flex items-center justify-center overflow-hidden rounded">
            @if($laporan->ttd_dibuat_path)
                <img src="{{ asset('storage/' . $laporan->ttd_dibuat_path) }}" class="max-h-full max-w-full object-contain" alt="TTD Dibuat">
            @else
                <span class="text-[10px] text-on-surface-variant italic">Belum ada TTD</span>
            @endif
        </div>
        <p class="font-semibold underline">{{ $laporan->pembuat->name ?? '-' }}</p>
    </div>
    <div class="flex flex-col items-center">
        <p class="mb-4">Diperiksa Oleh,<br/><span class="font-semibold">Project Manager</span></p>
        <div class="w-36 h-20 border border-dashed border-outline-variant mb-2 flex items-center justify-center overflow-hidden rounded">
            @if($laporan->ttd_diperiksa_path)
                <img src="{{ asset('storage/' . $laporan->ttd_diperiksa_path) }}" class="max-h-full max-w-full object-contain" alt="TTD Diperiksa">
            @else
                <span class="text-[10px] text-on-surface-variant italic">Belum ada TTD</span>
            @endif
        </div>
        <p class="font-semibold underline">{{ $laporan->diperiksa_oleh ?? '-' }}</p>
    </div>
</div>
</div> <!-- End Printable Document -->
<!-- 3. Footer -->
<footer class="py-md mt-auto border-t border-outline-variant bg-background w-full">
<p class="font-label-md text-label-md text-on-surface-variant">TukangAja · Laporan Harian</p>
</footer>
</div>
@endsection
