{{-- Wrapper tabel standar. Pakai: <x-table :headers="['A','B']"> ...rows via slot... </x-table> --}}
@props(['headers' => []])
<div class="overflow-x-auto border border-outline-variant rounded-lg">
    <table class="w-full text-left">
        <thead class="bg-surface-container-low">
            <tr>
                @foreach($headers as $h)
                    <th class="font-label-caps text-label-caps uppercase px-4 py-3">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            {{ $slot }}
        </tbody>
    </table>
</div>
