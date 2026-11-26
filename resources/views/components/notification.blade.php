{{-- Notification / flash message component, dipakai global lewat layout --}}
@if(session('success'))
<div class="mb-4 flex items-center gap-3 bg-success-container border border-success text-success px-4 py-3 rounded-lg font-body-sm text-body-sm">
    <span class="material-symbols-outlined text-[20px]">check_circle</span>
    <span class="flex-1">{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div class="mb-4 flex items-center gap-3 bg-error-container border border-error text-error px-4 py-3 rounded-lg font-body-sm text-body-sm">
    <span class="material-symbols-outlined text-[20px]">error</span>
    <span class="flex-1">{{ session('error') }}</span>
</div>
@endif

@if($errors->any())
<div class="mb-4 bg-error-container border border-error text-error px-4 py-3 rounded-lg font-body-sm text-body-sm">
    <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
    <ul class="list-disc list-inside">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif
