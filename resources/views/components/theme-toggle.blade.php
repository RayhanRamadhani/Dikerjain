@props(['variant' => 'segmented'])

@if ($variant === 'icon')
    <button
        type="button"
        x-data="{
            dark: document.documentElement.classList.contains('dark'),
            toggle() {
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                try {
                    localStorage.setItem('theme', this.dark ? 'dark' : 'light');
                    localStorage.setItem('dikerjain_theme', this.dark ? 'dark' : 'light');
                } catch (e) {}
            },
        }"
        x-on:click="toggle()"
        aria-label="Ganti tema tampilan"
        {{ $attributes->merge(['class' => 'inline-flex h-10 w-10 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant transition-colors duration-state-change hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface dark:focus-visible:ring-dark-primary']) }}
    >
        <span class="material-symbols-outlined text-title-md" x-text="dark ? 'dark_mode' : 'light_mode'" aria-hidden="true">light_mode</span>
    </button>
@elseif ($variant === 'pill')
    <button
        type="button"
        x-data="{
            dark: document.documentElement.classList.contains('dark'),
            toggle() {
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                try {
                    localStorage.setItem('theme', this.dark ? 'dark' : 'light');
                    localStorage.setItem('dikerjain_theme', this.dark ? 'dark' : 'light');
                } catch (e) {}
            },
        }"
        x-on:click="toggle()"
        aria-label="Ganti tema tampilan"
        {{ $attributes->merge(['class' => 'inline-flex items-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container px-gutter-md py-2 font-label text-label-md text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-low hover:text-light-on-surface dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high dark:hover:text-dark-on-surface']) }}
    >
        <span class="material-symbols-outlined text-title-md" x-text="dark ? 'dark_mode' : 'light_mode'" aria-hidden="true">light_mode</span>
        <span x-text="dark ? 'Mode Gelap' : 'Mode Terang'">Mode Terang</span>
    </button>
@else
    <div
        x-data="{
            dark: document.documentElement.classList.contains('dark'),
            setTheme(mode) {
                this.dark = mode === 'dark';
                document.documentElement.classList.toggle('dark', this.dark);
                try {
                    localStorage.setItem('theme', this.dark ? 'dark' : 'light');
                    localStorage.setItem('dikerjain_theme', this.dark ? 'dark' : 'light');
                } catch (e) {}
            },
        }"
        class="inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-low p-1 dark:border-dark-outline-variant dark:bg-dark-surface-container"
    >
        <button
            type="button"
            x-on:click="setTheme('light')"
            :class="! dark ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant'"
            aria-label="Aktifkan mode terang"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full transition-colors duration-state-change hover:text-light-on-surface dark:hover:text-dark-on-surface"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">light_mode</span>
        </button>
        <button
            type="button"
            x-on:click="setTheme('dark')"
            :class="dark ? 'bg-dark-surface-container-high text-dark-primary' : 'text-light-on-surface-variant'"
            aria-label="Aktifkan mode gelap"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full transition-colors duration-state-change hover:text-light-on-surface dark:hover:text-dark-on-surface"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dark_mode</span>
        </button>
    </div>
@endif
