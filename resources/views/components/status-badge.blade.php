@props(['status'])
@php
$map = [
    'selesai' => 'bg-success-container text-success',
    'berjalan' => 'bg-blue-100 text-blue-700',
    'proses' => 'bg-blue-100 text-blue-700',
    'tertunda' => 'bg-warning-container text-warning',
    'ditangguhkan' => 'bg-warning-container text-warning',
    'terlambat' => 'bg-error-container text-error',
];
$cls = $map[strtolower($status)] ?? 'bg-surface-container-high text-on-surface-variant';
@endphp
<span class="{{ $cls }} font-label-caps text-label-caps uppercase px-2 py-1 rounded">{{ $status }}</span>
