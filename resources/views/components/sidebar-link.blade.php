@props(['active'])

@php
$classes = ($active ?? false)
    ? 'flex items-center justify-between rounded-full bg-light-primary-container px-gutter-md py-3 font-label text-light-primary transition-colors duration-state-change dark:bg-dark-surface-container-high dark:text-dark-primary'
    : 'flex items-center justify-between rounded-full px-gutter-md py-3 font-label text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-low hover:text-light-on-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-on-surface';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    <span class="flex items-center gap-gutter-sm">
        {{ $icon ?? '' }}
        <span class="font-label text-label-lg">{{ $slot }}</span>
    </span>
</a>
