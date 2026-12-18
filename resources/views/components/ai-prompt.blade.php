@props(['rows' => 2, 'context' => 'ai', 'hint' => null, 'name' => 'description', 'inputId' => 'description'])

<form
    method="POST"
    action="{{ route('ai.plan') }}"
    class="w-full"
    x-data="{ loading: false }"
    @submit="loading = true"
>
    @csrf

    <input type="hidden" name="context" value="{{ $context }}">

    <div class="flex flex-col gap-gutter-sm rounded-2xl border border-light-outline-variant bg-light-surface-container-low p-gutter-md transition focus-within:border-light-secondary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:focus-within:border-dark-secondary">
        <label for="{{ $inputId }}" class="sr-only">{{ __('Deskripsi tugas') }}</label>

        <div class="relative">
            <textarea
                id="{{ $inputId }}"
                name="{{ $name }}"
                rows="{{ $rows }}"
                maxlength="5000"
                required
                @keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); $el.closest('form').requestSubmit(); }"
                class="block w-full resize-none border-0 bg-transparent p-1 pr-12 font-body text-body-md leading-relaxed text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant"
                placeholder="{{ __('Ceritakan tugasmu...') }}"
            >{{ old($name) }}</textarea>

            <button
                type="submit"
                x-bind:disabled="loading"
                class="absolute bottom-0 right-0 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary text-light-on-secondary transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-light-secondary focus:ring-offset-2 focus:ring-offset-light-surface-container-low disabled:cursor-not-allowed disabled:opacity-50 dark:bg-dark-secondary-container dark:text-dark-on-secondary-container dark:focus:ring-dark-secondary dark:focus:ring-offset-dark-surface-container-low"
                aria-label="{{ __('Kirim rencana tugas') }}"
            >
                <span class="material-symbols-outlined text-title-md" x-show="!loading" aria-hidden="true">arrow_upward</span>
                <span class="material-symbols-outlined animate-spin text-title-md" x-show="loading" x-cloak aria-hidden="true">progress_activity</span>
                <span class="sr-only">Kirim rencana tugas</span>
            </button>
        </div>

        @if ($hint !== false)
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ $hint ?? __('Bima hanya membuat draft. Tidak ada tugas yang disimpan sampai kamu klik tambahkan.') }}
            </p>
        @endif
    </div>

    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</form>
