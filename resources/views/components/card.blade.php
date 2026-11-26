@props(['title' => null])
<div {{ $attributes->merge(['class' => 'bg-surface-container-lowest border border-outline-variant rounded-lg p-6']) }}>
    @if($title)
        <h4 class="font-headline-sm text-headline-sm mb-4">{{ $title }}</h4>
    @endif
    {{ $slot }}
</div>
