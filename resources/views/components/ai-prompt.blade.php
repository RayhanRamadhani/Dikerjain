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

    <div class="rounded-3xl border border-gray-300 bg-white p-3 shadow-sm transition focus-within:border-violet-400 focus-within:ring-2 focus-within:ring-violet-500/20 dark:border-white/10 dark:bg-gray-900 dark:shadow-black/20 dark:focus-within:border-violet-500/60">
        <label for="{{ $inputId }}" class="sr-only">{{ __('Deskripsi tugas') }}</label>

        <textarea
            id="{{ $inputId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            maxlength="5000"
            required
            @keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); $el.closest('form').requestSubmit(); }"
            class="block w-full resize-none border-0 bg-transparent px-2 py-2 text-sm leading-relaxed text-gray-900 placeholder:text-gray-400 focus:ring-0 dark:text-gray-100 dark:placeholder:text-gray-500"
            placeholder="{{ __('Ceritakan tugasmu...') }}"
        >{{ old($name) }}</textarea>

        <div class="flex items-center justify-between gap-3 px-1">
            <p class="hidden text-xs text-gray-500 sm:block dark:text-gray-400">
                {{ $hint ?? __('AI hanya membuat draft. Tidak ada tugas yang disimpan sampai kamu klik tambahkan.') }}
            </p>

            <button
                type="submit"
                x-bind:disabled="loading"
                class="ms-auto inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-violet-600 text-white transition hover:bg-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-50 dark:bg-violet-500 dark:focus:ring-offset-gray-900 dark:hover:bg-violet-400"
                aria-label="{{ __('Kirim rencana tugas') }}"
            >
                <svg x-show="!loading" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                </svg>

                <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" />
                    <path class="opacity-90" fill="currentColor" d="M12 3a9 9 0 0 1 9 9h-3a6 6 0 0 0-6-6V3Z" />
                </svg>

                <span class="sr-only">{{ __('Kirim') }}</span>
            </button>
        </div>
    </div>

    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</form>
