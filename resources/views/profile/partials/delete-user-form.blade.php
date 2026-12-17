<section class="rounded-xl border border-light-error/40 bg-light-surface-container p-gutter-lg dark:border-dark-error/40 dark:bg-dark-surface-container lg:p-gutter-xl">
    <div class="flex max-w-xl flex-col gap-gutter-lg">
        <header class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-error dark:text-dark-error">
                {{ __('Hapus Akun') }}
            </h2>
            <p class="text-pretty font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ __('Setelah akun dihapus, semua sumber daya dan datanya akan dihapus permanen. Sebelum menghapus, unduh data yang ingin kamu simpan.') }}
            </p>
        </header>

        <div>
            <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                {{ __('Hapus Akun') }}
            </x-danger-button>
        </div>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="flex flex-col gap-gutter-lg p-gutter-lg sm:p-gutter-xl">
            @csrf
            @method('delete')

            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">
                    {{ __('Yakin ingin menghapus akun?') }}
                </h2>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Setelah akun dihapus, semua sumber daya dan datanya akan dihapus permanen. Masukkan password untuk mengonfirmasi.') }}
                </p>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="delete_account_password" class="sr-only">{{ __('Password') }}</label>
                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    placeholder="{{ __('Password') }}"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-error focus:outline-none focus:ring-1 focus:ring-light-error dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant dark:focus:border-dark-error dark:focus:ring-dark-error"
                >
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <footer class="flex items-center justify-end gap-gutter-md">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('Hapus Akun') }}
                </x-danger-button>
            </footer>
        </form>
    </x-modal>
</section>
