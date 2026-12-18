@props([
    'name',
    'alt' => '',
    'priority' => false,
])

<img
    src="{{ asset('images/mascots/'.$name.'.webp') }}"
    alt="{{ $alt }}"
    @if ($alt === '') aria-hidden="true" @endif
    loading="{{ $priority ? 'eager' : 'lazy' }}"
    @if ($priority) fetchpriority="high" @endif
    decoding="async"
    draggable="false"
    {{ $attributes->merge(['class' => 'pointer-events-none select-none']) }}
>
