<div
    x-data="{
        actionUrl: '',
        taskTitle: '',
    }"
    x-on:open-delete-task.window="
        actionUrl = $event.detail.url;
        taskTitle = $event.detail.title;
        $dispatch('open-modal', 'delete-task-modal');
    "
>
    <x-modal name="delete-task-modal" maxWidth="md" focusable>
        <form method="POST" :action="actionUrl" class="flex flex-col gap-gutter-lg p-gutter-xl">
            @csrf
            @method('DELETE')

            <div class="flex items-start gap-gutter-md">
                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-light-error-container text-light-error dark:bg-dark-error-container dark:text-dark-error">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">delete_forever</span>
                </span>

                <div class="flex min-w-0 flex-1 flex-col gap-1">
                    <h2 class="font-headline text-title-lg text-light-on-surface dark:text-dark-on-surface">
                        {{ __('Hapus Tugas?') }}
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        {{ __('Tindakan ini tidak dapat dibatalkan. Tugas berikut beserta seluruh subtugas dan catatan waktunya akan dihapus permanen:') }}
                    </p>
                </div>

                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'delete-task-modal')"
                    class="rounded-full p-1 text-light-on-surface-variant transition-colors hover:bg-light-surface-container-high dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container-high"
                    aria-label="{{ __('Tutup') }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                <p class="truncate font-title text-title-sm font-semibold text-light-on-surface dark:text-dark-on-surface" x-text="taskTitle"></p>
            </div>

            <div class="flex items-center justify-end gap-gutter-sm">
                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'delete-task-modal')"
                    class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container-high dark:border-dark-outline-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface dark:hover:bg-dark-surface-container-highest"
                >
                    {{ __('Batal') }}
                </button>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-1.5 rounded-full bg-light-error px-gutter-lg py-2.5 font-label text-label-lg text-light-on-error transition-opacity duration-state-change hover:opacity-90 dark:bg-dark-error dark:text-dark-on-error"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                    {{ __('Ya, Hapus Tugas') }}
                </button>
            </div>
        </form>
    </x-modal>
</div>
