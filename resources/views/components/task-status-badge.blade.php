@props(['status'])

@php
    [$label, $classes] = match ($status) {
        'doing' => ['Dikerjakan', 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300'],
        'done' => ['Selesai', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'],
        default => ['Belum', 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold '.$classes]) }}>
    {{ $label }}
</span>
