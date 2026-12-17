{{-- Dropdown link component retained for compatibility. --}}
<a {{ $attributes->merge(['class' => 'flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-low dark:text-dark-on-surface dark:hover:bg-dark-surface-container-high']) }}>
    {{ $slot }}
</a>
