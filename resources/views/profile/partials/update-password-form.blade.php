<section class="rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
    <div class="flex max-w-xl flex-col gap-gutter-lg">
        <header class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                {{ __('Perbarui Password') }}
            </h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ __('Pastikan akunmu memakai password yang panjang dan acak agar tetap aman.') }}
            </p>
        </header>

        <form method="post" action="{{ route('password.update') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('put')

            <div class="flex flex-col gap-gutter-xs">
                <label for="update_password_current_password" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Password Saat Ini') }}</label>
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <x-input-error :messages="$errors->updatePassword->get('current_password')" />
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="update_password_password" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Password Baru') }}</label>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <x-input-error :messages="$errors->updatePassword->get('password')" />
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="update_password_password_confirmation" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Konfirmasi Password') }}</label>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
            </div>

            <div class="flex items-center gap-gutter-md pt-gutter-xs">
                <x-primary-button>{{ __('Simpan') }}</x-primary-button>

                @if (session('status') === 'password-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="font-body text-body-sm text-light-success dark:text-dark-success"
                    >{{ __('Tersimpan.') }}</p>
                @endif
            </div>
        </form>
    </div>
</section>
