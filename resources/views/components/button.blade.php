@props(['variant' => 'primary', 'type' => 'button'])
@php
$classes = match($variant) {
    'primary' => 'bg-primary text-on-primary hover:bg-[#222222]',
    'secondary' => 'bg-transparent border border-outline-variant text-on-surface hover:bg-surface-container-low',
    'danger' => 'bg-error text-on-error hover:opacity-90',
    default => 'bg-primary text-on-primary',
};
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => "px-4 py-2 rounded font-body-sm text-body-sm font-medium transition-colors $classes"]) }}>
    {{ $slot }}
</button>
