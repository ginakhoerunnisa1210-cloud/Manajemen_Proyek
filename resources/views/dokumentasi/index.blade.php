@extends('layouts.app')

@section('title', 'Dokumentasi Proyek')
@section('page-title', 'Dokumentasi')

@section('content')
<div class="p-4 md:p-8 space-y-8">
<!-- Filters & Search Bar -->
<section class="flex flex-col md:flex-row gap-4 items-center justify-between">
<form method="GET" class="flex gap-2 w-full md:w-auto">
<select name="proyek_id" onchange="this.form.submit()" class="px-4 py-2 bg-white border border-surface-variant rounded-lg">
    <option value="">Semua Proyek</option>
    @foreach($proyeks as $p)
        <option value="{{ $p->id }}" {{ request('proyek_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
    @endforeach
</select>
<select name="kategori" onchange="this.form.submit()" class="px-4 py-2 bg-white border border-surface-variant rounded-lg">
    <option value="">Semua Kategori</option>
    <option value="laporan_harian" {{ request('kategori') === 'laporan_harian' ? 'selected' : '' }}>📋 Laporan Harian</option>
    <option value="Struktur" {{ request('kategori') === 'Struktur' ? 'selected' : '' }}>Struktur</option>
    <option value="MEP" {{ request('kategori') === 'MEP' ? 'selected' : '' }}>MEP</option>
    <option value="Finishing" {{ request('kategori') === 'Finishing' ? 'selected' : '' }}>Finishing</option>
</select>
</form>
</section>
<!-- Upload Form Toggle -->
@can('manage-dokumentasi')
<div class="flex justify-end gap-2">
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.outside="open = false"
            class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors text-sm font-bold">
        <span class="material-symbols-outlined text-[18px]">download</span>EXPORT
        <span class="material-symbols-outlined text-[16px]">expand_more</span>
    </button>
    <div x-show="open" x-transition
         class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px] py-1">
        <a href="{{ route('dokumentasi.export', request()->only('proyek_id','kategori')) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
        </a>
        <a href="{{ route('dokumentasi.export-pdf', request()->only('proyek_id','kategori')) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
            <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
        </a>
    </div>
</div>
<button onclick="document.getElementById('form-upload-dok').classList.toggle('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#222] transition-colors">
<span class="material-symbols-outlined text-[20px]">upload</span>
<span class="font-body-sm">Unggah Dokumentasi</span>
</button>
</div>
<div id="form-upload-dok" class="hidden bg-white border border-surface-variant rounded-lg p-6">
    <form method="POST" action="{{ route('dokumentasi.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        @csrf
        <x-form-group name="proyek_id" label="Proyek">
            <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required>
                @foreach($proyeks as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </x-form-group>
        <x-form-group name="judul" label="Judul">
            <input name="judul" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </x-form-group>
        <x-form-group name="kategori" label="Kategori">
            <input name="kategori" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" placeholder="Struktur / MEP / Finishing"/>
        </x-form-group>
        <x-form-group name="tanggal" label="Tanggal">
            <input type="date" name="tanggal" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" value="{{ now()->toDateString() }}"/>
        </x-form-group>
        <x-form-group name="file" label="File (Foto/Dokumen)">
            <input type="file" name="file" accept="image/*,.pdf" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
            <img id="dokumentasi-preview" class="hidden mt-3 h-24 w-24 object-cover border border-surface-variant rounded" alt="Pratinjau gambar dokumentasi"/>
        </x-form-group>
        <div class="md:col-span-5">
            <x-button type="submit">Unggah</x-button>
        </div>
    </form>
</div>
@endcan

<!-- Gallery Grid (dinamis dari tabel dokumentasis) -->
<section class="space-y-6">
<div class="flex items-center justify-between border-b border-surface-variant pb-4">
<h3 class="font-headline-sm text-headline-sm uppercase tracking-wider">Galeri Dokumentasi</h3>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
@forelse($dokumens as $d)
@php
    $filePath = ltrim(str_replace('storage/', '', $d->file_path ?? ''), '/');
    // Ambil hanya nama file untuk serve lewat route controller (bypass symlink)
    $filename = basename($filePath);
    $fileUrl = route('dokumentasi.file', $filename);
    $isImage = in_array(strtolower(pathinfo($filePath, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp','svg']);
@endphp
<div class="group relative aspect-square bg-surface-container overflow-hidden rounded-lg">
    @if($isImage)
    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110 cursor-pointer"
         src="{{ $fileUrl }}" alt="{{ $d->judul }}" loading="lazy"
         onclick="openLightbox('{{ $fileUrl }}', '{{ e($d->judul) }}')"
         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden')"/>
    <div class="hidden w-full h-full flex-col items-center justify-center bg-surface-container-high text-center p-4">
        <span class="material-symbols-outlined text-[48px] text-on-surface-variant">broken_image</span>
        <span class="text-xs text-on-surface-variant mt-2">File gambar tidak ditemukan</span>
    </div>
    @else
    <div class="w-full h-full flex items-center justify-center bg-surface-container-high">
        <span class="material-symbols-outlined text-[48px] text-on-surface-variant">description</span>
    </div>
    @endif
    @if($d->kategori === 'laporan_harian')
    <div class="absolute bottom-0 left-0 right-0 bg-primary/80 text-white text-[9px] font-bold px-2 py-0.5 text-center pointer-events-none z-10">
        📋 LAPORAN HARIAN
    </div>
    @endif
    <!-- Hover overlay with info -->
    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-3 pointer-events-none">
        <p class="text-white text-[12px] font-bold">{{ $d->judul }}</p>
        <p class="text-white/80 text-[10px]">{{ $d->proyek->nama ?? '-' }} • {{ optional($d->tanggal)->translatedFormat('d M Y') ?? '-' }}</p>
    </div>
    @if($isImage)
    <!-- Zoom button (always visible on hover) -->
    <button onclick="openLightbox('{{ $fileUrl }}', '{{ e($d->judul) }}')"
            class="absolute top-2 left-2 w-9 h-9 bg-black/60 text-white rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hover:bg-black/80"
            title="Lihat Foto">
        <span class="material-symbols-outlined text-[20px]">zoom_in</span>
    </button>
    @endif
    @can('manage-dokumentasi')
    <!-- Edit & Delete buttons -->
    <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
        <a href="{{ route('dokumentasi.edit', $d) }}"
           class="w-9 h-9 bg-black/60 text-white rounded-lg flex items-center justify-center hover:bg-primary transition-colors"
           title="Edit">
            <span class="material-symbols-outlined text-[20px]">edit</span>
        </a>
        <form method="POST" action="{{ route('dokumentasi.destroy', $d) }}"
              onsubmit="return confirm('Hapus dokumentasi &quot;{{ e($d->judul) }}&quot;?')">
            @csrf @method('DELETE')
            <button type="submit"
                    class="w-9 h-9 bg-black/60 text-white rounded-lg flex items-center justify-center hover:bg-error transition-colors"
                    title="Hapus">
                <span class="material-symbols-outlined text-[20px]">delete</span>
            </button>
        </form>
    </div>
    @endcan
</div>
@empty
<p class="col-span-full text-center text-on-surface-variant py-10">Belum ada dokumentasi yang diunggah.</p>
@endforelse
</div>
<div>{{ $dokumens->links() }}</div>
</section>
</div>

<!-- Lightbox Modal dengan Zoom In/Out -->
<div id="lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80" onclick="closeLightbox()">
    <div class="relative max-w-[90vw] max-h-[90vh] flex flex-col items-center" onclick="event.stopPropagation()">
        <!-- Toolbar -->
        <div class="flex items-center gap-2 mb-3 bg-white/10 backdrop-blur rounded-lg px-3 py-2">
            <button onclick="zoomIn()" class="w-10 h-10 text-white rounded-lg hover:bg-white/20 flex items-center justify-center transition-colors" title="Zoom In">
                <span class="material-symbols-outlined">zoom_in</span>
            </button>
            <button onclick="zoomOut()" class="w-10 h-10 text-white rounded-lg hover:bg-white/20 flex items-center justify-center transition-colors" title="Zoom Out">
                <span class="material-symbols-outlined">zoom_out</span>
            </button>
            <button onclick="resetZoom()" class="w-10 h-10 text-white rounded-lg hover:bg-white/20 flex items-center justify-center transition-colors" title="Reset">
                <span class="material-symbols-outlined">restart_alt</span>
            </button>
            <div class="w-px h-6 bg-white/30"></div>
            <button onclick="closeLightbox()" class="w-10 h-10 text-white rounded-lg hover:bg-white/20 flex items-center justify-center transition-colors" title="Tutup">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Image container (scrollable for zoom) -->
        <div id="lightbox-container" class="overflow-auto max-h-[80vh] max-w-[90vw] rounded-lg">
            <img id="lightbox-img" src="" alt="" class="max-w-none transition-transform duration-200" style="transform-origin: center;"/>
        </div>
        <!-- Caption -->
        <p id="lightbox-caption" class="text-white text-sm mt-3 text-center font-medium"></p>
    </div>
</div>

<script>
// ── Upload preview ──────────────────────────────────────────────
document.querySelector('input[name="file"]')?.addEventListener('change', function (event) {
    const preview = document.getElementById('dokumentasi-preview');
    const file = event.target.files?.[0];
    if (!preview || !file || !file.type.startsWith('image/')) {
        preview?.classList.add('hidden');
        return;
    }
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
});

// ── Lightbox dengan Zoom ────────────────────────────────────────
let lightboxZoom = 1;
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const lightboxCaption = document.getElementById('lightbox-caption');
const lightboxContainer = document.getElementById('lightbox-container');

function openLightbox(url, caption) {
    lightboxZoom = 1;
    lightboxImg.src = url;
    lightboxImg.style.transform = 'scale(' + lightboxZoom + ')';
    lightboxCaption.textContent = caption;
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    lightboxImg.src = '';
    document.body.style.overflow = '';
}

function zoomIn() {
    lightboxZoom = Math.min(lightboxZoom + 0.25, 5);
    lightboxImg.style.transform = 'scale(' + lightboxZoom + ')';
}

function zoomOut() {
    lightboxZoom = Math.max(lightboxZoom - 0.25, 0.25);
    lightboxImg.style.transform = 'scale(' + lightboxZoom + ')';
}

function resetZoom() {
    lightboxZoom = 1;
    lightboxImg.style.transform = 'scale(1)';
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
    if (e.key === '+' || e.key === '=') zoomIn();
    if (e.key === '-') zoomOut();
});
</script>
@endsection
