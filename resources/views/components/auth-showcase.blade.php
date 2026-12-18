@props([
    'mascot' => 'biawak_task',
    'width' => 429,
    'height' => 480,
    'alt' => 'Maskot Dikerjain',
    'icon' => 'auto_awesome',
    'eyebrow' => 'Dikerjain',
    'title' => '',
    'description' => '',
])

<div class="relative flex h-full flex-col justify-between gap-gutter-md overflow-hidden rounded-2xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:min-h-[599px]">
    <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-light-secondary-container/70 blur-3xl dark:bg-dark-secondary-container/25" aria-hidden="true"></div>

    <div class="relative flex flex-col gap-gutter-sm">
        <span class="inline-flex w-fit items-center gap-gutter-xs rounded-full border border-light-secondary/20 bg-light-secondary-container px-gutter-md py-1 font-label text-label-md text-light-on-secondary-container dark:border-dark-secondary/30 dark:bg-dark-secondary-container/30 dark:text-dark-secondary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $icon }}</span>
            {{ $eyebrow }}
        </span>

        <h2 class="max-w-lg font-display text-headline-lg text-light-on-surface dark:text-dark-on-surface">
            {{ $title }}
        </h2>

        <p class="max-w-md font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
            {{ $description }}
        </p>
    </div>

    <div class="relative flex flex-1 items-center justify-center py-gutter-sm">
        <span class="absolute h-40 w-40 rounded-full bg-light-secondary-container/80 blur-3xl dark:bg-dark-secondary-container/25" aria-hidden="true"></span>
        <span class="absolute h-52 w-52 rounded-full border border-light-secondary/15 dark:border-dark-secondary/15" aria-hidden="true"></span>

        <x-mascot
            :name="$mascot"
            :alt="$alt"
            :priority="true"
            :width="$width"
            :height="$height"
            class="relative h-44 w-auto drop-shadow-[0_18px_36px_rgba(37,99,235,0.18)] sm:h-48 lg:h-52"
        />
    </div>

    <div class="relative flex flex-wrap gap-x-gutter-md gap-y-gutter-xs border-t border-light-outline-variant pt-gutter-sm dark:border-dark-outline-variant">
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
            <span class="material-symbols-outlined text-title-md text-light-success dark:text-dark-success" aria-hidden="true">check_circle</span>
            Prioritas jelas
        </span>
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
            <span class="material-symbols-outlined text-title-md text-light-secondary dark:text-dark-secondary" aria-hidden="true">checklist</span>
            Subtugas rapi
        </span>
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
            <span class="material-symbols-outlined text-title-md text-light-tertiary dark:text-dark-tertiary" aria-hidden="true">timer</span>
            Fokus terjaga
        </span>
    </div>
</div>
