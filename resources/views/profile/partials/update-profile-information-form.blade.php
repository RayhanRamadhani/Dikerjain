<section class="rounded-xl border border-light-outline-variant bg-light-surface-container p-gutter-lg dark:border-dark-outline-variant dark:bg-dark-surface-container lg:p-gutter-xl">
    <div class="flex max-w-xl flex-col gap-gutter-lg">
        <header class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                {{ __('Informasi Profil') }}
            </h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                {{ __('Perbarui informasi profil dan alamat email akunmu.') }}
            </p>
        </header>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('patch')

            <div class="flex flex-col gap-gutter-xs">
                <label for="name" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Nama') }}</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $user->name) }}"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="email" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ __('Email') }}</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="username"
                    class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant dark:focus:border-dark-primary dark:focus:ring-dark-primary"
                >
                <x-input-error :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="rounded-md border border-light-warning/30 bg-light-warning-container p-gutter-md font-body text-body-sm text-light-on-warning-container dark:border-dark-warning/30 dark:bg-dark-warning-container dark:text-dark-on-warning-container">
                        <p>
                            {{ __('Alamat emailmu belum terverifikasi.') }}
                            <button form="send-verification" class="font-semibold underline focus:outline-none focus:ring-2 focus:ring-light-warning dark:focus:ring-dark-warning">
                                {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium">
                                {{ __('Tautan verifikasi baru sudah dikirim ke alamat emailmu.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-gutter-md pt-gutter-xs">
                <x-primary-button>{{ __('Simpan') }}</x-primary-button>

                @if (session('status') === 'profile-updated')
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
