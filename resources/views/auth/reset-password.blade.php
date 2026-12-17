<x-guest-layout>
    <div class="mb-gutter-lg">
        <h1 class="mb-gutter-xs font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Buat password baru</h1>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Atur password baru yang kuat agar akunmu tetap aman.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-gutter-md">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="flex flex-col gap-1.5">
            <label for="email" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Password Baru</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password baru" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline transition-colors duration-state-change focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 dark:border-dark-outline-variant dark:bg-dark-surface-container-low dark:text-dark-on-surface dark:placeholder:text-dark-outline dark:focus:border-dark-primary dark:focus:ring-dark-primary/20">
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="mt-gutter-sm w-full py-3.5">
            Simpan password baru
        </x-primary-button>
    </form>

    <div class="mt-gutter-lg border-t border-light-outline-variant pt-gutter-md text-center dark:border-dark-outline-variant">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline dark:text-dark-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            Kembali ke halaman masuk
        </a>
    </div>
</x-guest-layout>
