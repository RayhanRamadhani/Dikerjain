<x-app-layout>
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl sm:px-gutter-lg lg:px-gutter-xl">
        <header class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">
                    {{ __('Profil') }}
                </h1>
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    {{ __('Kelola informasi akun dan keamananmu.') }}
                </p>
            </div>

            <x-mascot name="biawak_helmet" class="hidden h-24 w-auto shrink-0 drop-shadow-[0_12px_24px_rgba(37,99,235,0.16)] sm:block" width="458" height="480" />
        </header>

        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
        @include('profile.partials.delete-user-form')
    </div>
</x-app-layout>
