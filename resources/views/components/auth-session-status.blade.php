@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'flex items-start gap-gutter-sm rounded-lg border border-light-success/30 bg-light-success-container px-gutter-md py-3 font-body text-body-sm text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container']) }}>
        <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-md" aria-hidden="true">check_circle</span>
        <span>{{ $status }}</span>
    </div>
@endif
