<x-guest-layout>
    <x-slot name="showcase">
        <x-auth-showcase
            mascot="biawak_ruler"
            :width="440"
            icon="auto_awesome"
            eyebrow="Mulai dari satu tugas"
            title="Bikin hari lebih ringan, satu centang demi satu centang."
            description="Daftar gratis dan biarkan Bima bantu memecah tugas besar jadi langkah kecil yang jelas."
            alt="Maskot biawak memegang penggaris"
        />
    </x-slot>

    <div class="mb-gutter-lg">
        <h1 class="mb-gutter-xs font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Buat akun Dikerjain</h1>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Mulai susun prioritas dan fokusmu hari ini.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-gutter-md">
        @csrf

        <div class="flex flex-col gap-1.5">
            <label for="name" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkapmu" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="email" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="flex flex-col gap-1.5" x-data="{ show: false }">
            <label for="password" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Password</label>
            <div class="relative">
                <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
                <button type="button" @click="show = ! show" aria-label="Tampilkan atau sembunyikan password" class="absolute right-2 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full text-light-on-surface-variant hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface dark:focus-visible:ring-dark-primary">
                    <span class="material-symbols-outlined text-title-md" x-text="show ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="mt-gutter-sm w-full py-3.5">
            Daftar
        </x-primary-button>
    </form>

    <div class="mt-gutter-lg border-t border-light-outline-variant pt-gutter-md text-center dark:border-dark-outline-variant">
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="ml-1 font-label text-label-lg text-light-primary hover:underline dark:text-dark-primary">Masuk</a>
        </p>
    </div>
</x-guest-layout>
