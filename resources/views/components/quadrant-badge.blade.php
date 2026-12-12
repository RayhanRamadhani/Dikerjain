@props(['quadrant', 'withLabel' => false])

@php
    $styles = match ($quadrant) {
        'Q1' => [
            'label' => 'Penting + mendesak',
            'classes' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
        ],
        'Q2' => [
            'label' => 'Penting + tidak mendesak',
            'classes' => 'bg-violet-100 text-violet-700 dark:bg-violet-500/20 dark:text-violet-300',
        ],
        'Q3' => [
            'label' => 'Tidak penting + mendesak',
            'classes' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300',
        ],
        default => [
            'label' => 'Tidak penting + tidak mendesak',
            'classes' => 'bg-slate-100 text-slate-600 dark:bg-slate-700/50 dark:text-slate-300',
        ],
    };
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold '.$styles['classes'],
        'title' => $styles['label'],
    ]) }}
>
    {{ $quadrant }}

    @if ($withLabel)
        <span class="ml-1 font-medium opacity-80">· {{ $styles['label'] }}</span>
    @endif
</span>
