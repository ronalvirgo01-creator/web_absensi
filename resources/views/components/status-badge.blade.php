@props(['status'])

@php
    $classes = match ($status) {
        'Hadir' => 'bg-green-100 text-green-800 border-green-200',
        'Terlambat' => 'bg-amber-100 text-amber-800 border-amber-200',
        'Izin' => 'bg-sky-100 text-sky-800 border-sky-200',
        'Sakit' => 'bg-purple-100 text-purple-800 border-purple-200',
        'Alpha' => 'bg-red-100 text-red-800 border-red-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $status }}
</span>
