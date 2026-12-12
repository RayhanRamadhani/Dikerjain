<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="border border-gray-200 bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:border-white/10 dark:bg-gray-900">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="border border-gray-200 bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:border-white/10 dark:bg-gray-900">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="border border-gray-200 bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:border-white/10 dark:bg-gray-900">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
