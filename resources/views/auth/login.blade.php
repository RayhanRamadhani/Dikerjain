<x-guest-layout>
    <x-slot name="showcase">
        <x-auth-showcase
            mascot="biawak_task"
            :width="429"
            icon="task_alt"
            eyebrow="Selamat datang kembali"
            title="Lanjutkan progresmu, satu langkah kecil."
            description="Masuk untuk melihat prioritas, subtugas, dan sesi fokus yang sudah kamu susun."
            alt="Maskot biawak memegang papan checklist"
        />
    </x-slot>

    <div class="mb-gutter-lg">
        <h1 class="mb-gutter-xs font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Masuk ke Dikerjain</h1>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Lanjutkan mengelola tugas dan prioritasmu.</p>
    </div>

    <x-auth-session-status class="mb-gutter-md" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
        @csrf

        <div class="flex flex-col gap-1.5">
            <label for="email" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20"
            >
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="flex flex-col gap-1.5" x-data="{ show: false }">
            <label for="password" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Password</label>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20"
                >
                <button type="button" @click="show = ! show" aria-label="Tampilkan atau sembunyikan password" class="absolute right-2 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full text-light-on-surface-variant hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface dark:focus-visible:ring-dark-primary">
                    <span class="material-symbols-outlined text-title-md" x-text="show ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between gap-gutter-sm pt-1">
            <label for="remember_me" class="inline-flex cursor-pointer select-none items-center gap-gutter-sm">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded-sm border-light-outline bg-light-surface-container-low text-light-primary focus:ring-light-primary dark:border-dark-outline dark:bg-dark-surface-container-low dark:text-dark-primary dark:focus:ring-dark-primary">
                <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="rounded-sm font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:text-dark-primary dark:focus-visible:ring-dark-primary">
                    Lupa password?
                </a>
            @endif
        </div>

        <x-primary-button class="mt-gutter-sm w-full py-3.5">
            Masuk
        </x-primary-button>
    </form>

    <div class="mt-gutter-lg border-t border-light-outline-variant pt-gutter-md text-center dark:border-dark-outline-variant">
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
            Belum punya akun?
            <a href="{{ route('register') }}" class="ml-1 font-label text-label-lg text-light-primary hover:underline dark:text-dark-primary">Daftar</a>
        </p>
    </div>
</x-guest-layout>
