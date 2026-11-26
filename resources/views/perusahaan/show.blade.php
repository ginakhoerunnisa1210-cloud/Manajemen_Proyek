@extends('layouts.app')

@section('title', $perusahaan->nama)
@section('page-title', 'Perusahaan / Partner')
@section('back-url', route('perusahaan.index'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <x-card :title="$perusahaan->nama">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 font-body-sm">
            <div><span class="text-on-surface-variant">PIC:</span> {{ $perusahaan->pic ?? '-' }}</div>
            <div><span class="text-on-surface-variant">Telepon:</span> {{ $perusahaan->telepon ?? '-' }}</div>
            <div><span class="text-on-surface-variant">Email:</span> {{ $perusahaan->email ?? '-' }}</div>
            <div><span class="text-on-surface-variant">Alamat:</span> {{ $perusahaan->alamat ?? '-' }}</div>
        </div>
        @if($perusahaan->keterangan)
            <p class="mt-4 font-body-sm text-on-surface-variant">{{ $perusahaan->keterangan }}</p>
        @endif

        @can('manage-perusahaan')
        <div class="flex gap-2 mt-6">
            <a href="{{ route('perusahaan.edit', $perusahaan) }}"><x-button variant="secondary">Edit</x-button></a>
            <form method="POST" action="{{ route('perusahaan.destroy', $perusahaan) }}" onsubmit="return confirm('Hapus perusahaan/partner ini?')">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger">Hapus</x-button>
            </form>
        </div>
        @endcan
    </x-card>

    <x-card title="Proyek Terkait">
        <x-table :headers="['Nama Proyek', 'Status', 'Nilai Kontrak']">
            @forelse($perusahaan->proyeks as $proyek)
                <tr>
                    <td class="px-4 py-3"><a href="{{ route('proyek.show', $proyek) }}" class="text-primary hover:underline">{{ $proyek->nama }}</a></td>
                    <td class="px-4 py-3"><x-status-badge :status="$proyek->status"/></td>
                    <td class="px-4 py-3">Rp {{ number_format($proyek->nilai_kontrak, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-6 text-center text-on-surface-variant">Belum ada proyek yang terhubung ke perusahaan ini.</td></tr>
            @endforelse
        </x-table>
    </x-card>
</div>
@endsection
