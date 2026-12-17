@props(['quadrant', 'withLabel' => false])

@php
    $styles = match ($quadrant) {
        'Q1' => [
            'label' => 'Penting + mendesak',
            'classes' => 'bg-light-warning-container/60 text-light-on-warning-container dark:bg-dark-warning-container/60 dark:text-dark-on-warning-container',
        ],
        'Q2' => [
            'label' => 'Penting + tidak mendesak',
            'classes' => 'bg-light-secondary-container text-light-on-secondary-container dark:bg-dark-secondary-container dark:text-dark-on-secondary-container',
        ],
        'Q3' => [
            'label' => 'Tidak penting + mendesak',
            'classes' => 'bg-light-info-container text-light-on-info-container dark:bg-dark-info-container dark:text-dark-on-info-container',
        ],
        default => [
            'label' => 'Tidak penting + tidak mendesak',
            'classes' => 'bg-light-surface-container-high text-light-on-surface-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant',
        ],
    };
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-sm '.$styles['classes'],
        'title' => $styles['label'],
    ]) }}
>
    {{ $quadrant }}

    @if ($withLabel)
        <span class="ml-1 font-normal opacity-80">· {{ $styles['label'] }}</span>
    @endif
</span>
