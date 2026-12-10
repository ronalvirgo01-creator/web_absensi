@props(['status'])

@php
    $classes = match ($status) {
        'Pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'Disetujui' => 'bg-green-100 text-green-800 border-green-200',
        'Ditolak' => 'bg-red-100 text-red-800 border-red-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $status }}
</span>
