@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Keuangan')
@section('back-url', route('keuangan.index'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <x-card title="Detail Transaksi">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 font-body-sm">
            <div><span class="text-on-surface-variant">Tanggal:</span> {{ \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d F Y') }}</div>
            <div><span class="text-on-surface-variant">Jenis:</span>
                <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ $transaksi->jenis === 'pemasukan' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">{{ $transaksi->jenis }}</span>
            </div>
            <div><span class="text-on-surface-variant">Kategori:</span> {{ $transaksi->kategori }}</div>
            <div><span class="text-on-surface-variant">Jumlah:</span> Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</div>
            <div><span class="text-on-surface-variant">Proyek:</span> {{ $transaksi->proyek->nama ?? '-' }}</div>
            <div><span class="text-on-surface-variant">Nama Toko/Perusahaan:</span> {{ $transaksi->nama_toko ?? '-' }}</div>
            <div><span class="text-on-surface-variant">Dicatat oleh:</span> {{ $transaksi->pembuat->name ?? '-' }}</div>
        </div>
        @if($transaksi->keterangan)
            <p class="mt-4 font-body-sm text-on-surface-variant">{{ $transaksi->keterangan }}</p>
        @endif
    </x-card>

    <x-card title="Foto Nota / Struk">
        @if($transaksi->foto_nota_path)
            <img src="{{ asset('storage/' . $transaksi->foto_nota_path) }}" alt="Foto nota" class="max-w-full rounded-lg border border-outline-variant"/>
            @if($transaksi->ocr_raw_text)
                <details class="mt-4">
                    <summary class="font-body-sm text-body-sm text-primary cursor-pointer">Lihat teks hasil OCR mentah</summary>
                    <pre class="mt-2 p-3 bg-surface-container-low rounded text-xs whitespace-pre-wrap">{{ $transaksi->ocr_raw_text }}</pre>
                </details>
            @endif
        @else
            <p class="font-body-sm text-on-surface-variant">Transaksi ini dicatat tanpa foto nota.</p>
        @endif
    </x-card>

    <div class="flex items-center justify-between">
        <a href="{{ route('keuangan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm font-bold hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Keuangan
        </a>
        @can('manage-keuangan')
        <div class="flex gap-2">
            <a href="{{ route('keuangan.edit', $transaksi) }}"><x-button variant="secondary">Edit</x-button></a>
            <form method="POST" action="{{ route('keuangan.destroy', $transaksi) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger">Hapus</x-button>
            </form>
        </div>
        @endcan
    </div>
</div>
@endsection
