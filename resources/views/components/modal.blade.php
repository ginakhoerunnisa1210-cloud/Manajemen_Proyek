{{-- Generic modal shell, dipanggil via Alpine.js: window.dispatchEvent(new CustomEvent('open-modal', {detail: 'id'})) --}}
<div x-data="{ show: false }"
     x-on:open-modal.window="show = true"
     x-show="show"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
    <div x-on:click.outside="show = false"
         class="bg-surface-container-lowest border border-outline-variant rounded-lg shadow-lg max-w-lg w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-headline-sm text-headline-sm">Konfirmasi</h3>
            <button x-on:click="show = false" class="text-on-surface-variant">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div id="modal-content-slot">
            {{ $slot ?? '' }}
        </div>
    </div>
</div>
