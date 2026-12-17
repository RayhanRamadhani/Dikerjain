@props(['status'])

@php
    [$label, $classes] = match ($status) {
        'doing' => ['Dikerjakan', 'bg-light-warning-container text-light-on-warning-container dark:bg-dark-warning-container dark:text-dark-on-warning-container'],
        'done' => ['Selesai', 'bg-light-success-container text-light-on-success-container dark:bg-dark-success-container dark:text-dark-on-success-container'],
        default => ['Belum', 'bg-light-surface-container-high text-light-on-surface-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant'],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm '.$classes]) }}>
    {{ $label }}
</span>
