@props(['label' => null, 'name' => null])
<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block font-label-caps text-label-caps uppercase text-on-surface-variant mb-1">{{ $label }}</label>
    @endif
    {{ $slot }}
    @error($name)
        <p class="text-error font-body-sm text-body-sm mt-1">{{ $message }}</p>
    @enderror
</div>
