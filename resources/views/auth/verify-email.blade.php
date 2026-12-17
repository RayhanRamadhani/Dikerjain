<x-guest-layout>
    <div class="mb-gutter-lg flex flex-col items-center text-center">
        <span class="mb-gutter-md inline-flex h-14 w-14 items-center justify-center rounded-full bg-light-primary-container text-light-primary dark:bg-dark-surface-container-high dark:text-dark-primary">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">mark_email_unread</span>
        </span>
        <h1 class="mb-gutter-xs font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Cek emailmu</h1>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
            Kami sudah mengirim tautan verifikasi ke
            <strong class="font-semibold text-light-on-surface dark:text-dark-on-surface">{{ auth()->user()->email }}</strong>.
            Klik tautan tersebut untuk mulai memakai Dikerjain.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-gutter-md flex items-start gap-gutter-sm rounded-lg border border-light-success/30 bg-light-success-container px-gutter-md py-3 font-body text-body-sm text-light-on-success-container dark:border-dark-success/30 dark:bg-dark-success-container dark:text-dark-on-success-container">
            <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-md" aria-hidden="true">check_circle</span>
            <span>Tautan verifikasi baru sudah dikirim ke email yang kamu daftarkan.</span>
        </div>
    @endif

    <div class="flex flex-col gap-gutter-md">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full py-3.5">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                Kirim ulang email verifikasi
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-gutter-md py-2 font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary dark:text-dark-on-surface-variant dark:hover:text-dark-on-surface dark:focus-visible:ring-dark-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
