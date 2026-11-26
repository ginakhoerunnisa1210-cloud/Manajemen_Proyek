@extends('layouts.app')

@section('title', 'Identitas Perusahaan')
@section('page-title', 'Pengaturan')

@section('content')
<div class="max-w-[1440px] mx-auto">
<div class="mb-lg">
<h1 class="text-h1 font-h1 text-on-surface mb-xs">Pengaturan Identitas Perusahaan</h1>
<p class="text-body-md font-body-md text-on-surface-variant">Kelola informasi perusahaan yang akan ditampilkan pada kop surat Laporan Harian.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
<!-- Form Section -->
<div class="lg:col-span-2 bg-surface-container-lowest border border-outline-variant rounded-lg p-lg">
<form class="space-y-lg" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
@csrf
@method('PUT')
<!-- Logo Upload -->
<div class="space-y-sm">
<label class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant block">Logo Perusahaan</label>
<label class="border-2 border-dashed border-outline-variant rounded-lg p-lg flex flex-col items-center justify-center hover:bg-surface-container-low transition-colors cursor-pointer group">
<div class="w-24 h-24 mb-md rounded bg-surface-container flex items-center justify-center border border-outline-variant overflow-hidden group-hover:border-primary-container transition-colors">
@if($pengaturan->logo_path)
<img id="logo-preview-upload" alt="Current Logo Preview" class="w-full h-full object-contain p-2" src="{{ asset('storage/' . $pengaturan->logo_path) }}?v={{ \Illuminate\Support\Str::random(6) }}"/>
@else
<img id="logo-preview-upload" alt="Current Logo Preview" class="w-full h-full object-contain p-2 hidden" src=""/>
<span id="logo-placeholder" class="material-symbols-outlined text-outline text-[32px]">domain</span>
@endif
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary-container transition-colors mb-xs">upload</span>
<p class="text-body-md font-body-md text-primary-container">Klik untuk mengunggah logo baru</p>
<p class="text-body-sm font-body-sm text-on-surface-variant mt-xs">PNG, JPG up to 2MB.</p>
<input type="file" name="logo" accept="image/*" id="logo-input" class="hidden"/>
</label>
</div>
<!-- Company Details -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-md">
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant block" for="nama_perusahaan">Nama Perusahaan</label>
<input name="nama_perusahaan" class="w-full h-10 px-md border border-outline-variant rounded bg-surface-container-lowest text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent transition-shadow" id="nama_perusahaan" type="text" value="{{ old('nama_perusahaan', $pengaturan->nama_perusahaan) }}" required/>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant block" for="npwp">NPWP</label>
<input name="npwp" class="w-full h-10 px-md border border-outline-variant rounded bg-surface-container-lowest text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent transition-shadow" id="npwp" type="text" value="{{ old('npwp', $pengaturan->npwp) }}"/>
</div>
<div class="space-y-xs md:col-span-2">
<label class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant block" for="alamat">Alamat Lengkap</label>
<textarea name="alamat" class="w-full p-md border border-outline-variant rounded bg-surface-container-lowest text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent transition-shadow resize-none" id="alamat" rows="3">{{ old('alamat', $pengaturan->alamat) }}</textarea>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant block" for="telepon">Nomor Telepon</label>
<input name="telepon" class="w-full h-10 px-md border border-outline-variant rounded bg-surface-container-lowest text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent transition-shadow" id="telepon" type="tel" value="{{ old('telepon', $pengaturan->telepon) }}"/>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant block" for="email">Email</label>
<input name="email" class="w-full h-10 px-md border border-outline-variant rounded bg-surface-container-lowest text-body-md font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent transition-shadow" id="email" type="email" value="{{ old('email', $pengaturan->email) }}"/>
</div>
</div>
<!-- Actions -->
<div class="pt-md border-t border-outline-variant flex justify-end gap-md">
<a href="{{ url()->previous() }}" class="px-lg h-10 rounded text-primary-container font-label-md text-label-md hover:bg-surface-container-low transition-colors flex items-center">Batal</a>
<button class="px-lg h-10 rounded bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-colors shadow-sm" type="submit">Simpan Perubahan</button>
</div>
</form>
</div>
<!-- Live Preview Section -->
<div class="lg:col-span-1 space-y-md">
<div class="bg-surface-container-highest rounded-t-lg p-md border border-outline-variant border-b-0 flex items-center justify-between">
<span class="text-label-md font-label-md text-on-surface uppercase text-on-surface-variant">Live Preview (Kop Surat)</span>
<button type="button" id="toggle-preview" onclick="toggleLivePreview()" class="w-8 h-8 rounded-lg hover:bg-surface-container-high flex items-center justify-center transition-colors cursor-pointer" title="Tampilkan/Sembunyikan Preview">
<span id="toggle-preview-icon" class="material-symbols-outlined text-on-surface-variant text-[20px]">visibility</span>
</button>
</div>
<!-- The Document Preview -->
<div id="live-preview-content">
<div class="bg-surface-container-lowest border border-outline-variant p-lg shadow-[0px_4px_12px_rgba(0,0,0,0.08)] relative">
<!-- Header Preview -->
<div class="flex items-start gap-md border-b-2 border-on-surface pb-md mb-md">
<div class="w-20 h-20 shrink-0 border border-outline-variant p-1 bg-surface-container-lowest flex items-center justify-center">
@if($pengaturan->logo_path)
<img id="logo-preview-kop" alt="Logo Preview" class="w-full h-full object-contain" src="{{ asset('storage/' . $pengaturan->logo_path) }}?v={{ \Illuminate\Support\Str::random(6) }}"/>
@else
<img id="logo-preview-kop" alt="Logo Preview" class="w-full h-full object-contain hidden" src=""/>
<span id="logo-placeholder-kop" class="material-symbols-outlined text-outline text-[28px]">domain</span>
@endif
</div>
<div class="flex-1 text-center">
<h2 class="text-h3 font-h3 text-on-surface mb-xs uppercase">{{ $pengaturan->nama_perusahaan }}</h2>
<p class="text-[10px] leading-[14px] text-on-surface-variant max-w-[250px] mx-auto">
                                        {{ $pengaturan->alamat ?? '-' }}<br/>
                                        Telp: {{ $pengaturan->telepon ?? '-' }} | Email: {{ $pengaturan->email ?? '-' }}<br/>
                                        NPWP: {{ $pengaturan->npwp ?? '-' }}
                                    </p>
</div>
</div>
<!-- Fake Document Content -->
<div class="text-center mb-md">
<h3 class="text-body-md font-body-md font-bold text-on-surface underline">LAPORAN HARIAN PROYEK</h3>
</div>
<div class="grid grid-cols-2 gap-sm mb-lg">
<div class="h-4 bg-surface-container-low rounded w-3/4"></div>
<div class="h-4 bg-surface-container-low rounded w-1/2 justify-self-end"></div>
<div class="h-4 bg-surface-container-low rounded w-2/3"></div>
<div class="h-4 bg-surface-container-low rounded w-3/4 justify-self-end"></div>
</div>
<div class="space-y-sm">
<div class="h-8 bg-surface-container border border-outline-variant rounded"></div>
<div class="h-8 bg-surface-container border border-outline-variant rounded"></div>
<div class="h-8 bg-surface-container border border-outline-variant rounded"></div>
</div>
<!-- Decorative Corner Fold Effect -->
<div class="absolute top-0 right-0 w-8 h-8 bg-gradient-to-bl from-surface-container-high to-surface-container-lowest border-l border-b border-outline-variant opacity-50"></div>
</div>
<p class="text-body-sm font-body-sm text-on-surface-variant text-center px-md">
                            Preview ini mensimulasikan tampilan header pada dokumen cetak A4.
                        </p>
</div>
</div>
</div>
</div>
@endsection
@push('scripts')
<script>
// ── Logo live preview ──────────────────────────────────────────
// Update kedua preview (kotak upload & kop surat) secara instan saat
// user memilih file logo, tanpa perlu submit & reload halaman.
document.getElementById('logo-input')?.addEventListener('change', function(event) {
    const file = event.target.files?.[0];
    if (!file || !file.type.startsWith('image/')) return;

    const url = URL.createObjectURL(file);
    const previewUpload = document.getElementById('logo-preview-upload');
    const previewKop     = document.getElementById('logo-preview-kop');
    const placeholderUp  = document.getElementById('logo-placeholder');
    const placeholderKop = document.getElementById('logo-placeholder-kop');

    if (previewUpload) {
        previewUpload.src = url;
        previewUpload.classList.remove('hidden');
    }
    if (placeholderUp) placeholderUp.classList.add('hidden');

    if (previewKop) {
        previewKop.src = url;
        previewKop.classList.remove('hidden');
    }
    if (placeholderKop) placeholderKop.classList.add('hidden');
});

// ── Toggle Live Preview ─────────────────────────────────────────
function toggleLivePreview() {
    const content = document.getElementById('live-preview-content');
    const icon    = document.getElementById('toggle-preview-icon');
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.textContent = 'visibility';
    } else {
        content.classList.add('hidden');
        icon.textContent = 'visibility_off';
    }
}
</script>
@endpush
