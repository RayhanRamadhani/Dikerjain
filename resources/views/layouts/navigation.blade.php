<nav class="fixed inset-x-0 top-0 z-40 h-16 border-b border-gray-200/80 bg-white/90 backdrop-blur dark:border-white/10 dark:bg-gray-950/90">
    <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
        <!-- Logo & Sidebar Toggle -->
        <div class="flex items-center gap-1 sm:gap-2">
            <button
                type="button"
                @click="sidebarOpen = ! sidebarOpen"
                class="flex items-center gap-2 rounded-md px-2 py-1.5 transition duration-150 ease-in-out hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:hover:bg-gray-800 dark:focus:ring-offset-gray-900"
                aria-label="Buka atau tutup menu"
            >
                <x-application-logo class="block h-8 w-auto fill-current text-indigo-600 dark:text-indigo-400" />
                <span class="text-base font-semibold tracking-tight text-gray-900 dark:text-gray-100">
                    {{ config('app.name', 'Dikerjain') }}
                </span>
            </button>

            <button
                type="button"
                @click="sidebarOpen = ! sidebarOpen"
                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-500 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200 dark:focus:ring-offset-gray-900"
                aria-label="Buka atau tutup menu"
            >
                <svg :class="sidebarOpen ? '' : 'rotate-180'" class="h-5 w-5 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
        </div>

        <!-- Profile Dropdown -->
        <div class="flex items-center">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-2 rounded-full px-2 py-1.5 text-sm font-medium text-gray-600 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white dark:focus:ring-offset-gray-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-600 text-sm font-semibold text-white dark:bg-indigo-500">
                            {{ mb_substr(Auth::user()->name, 0, 1) }}
                        </span>
                        <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                        <svg class="hidden h-4 w-4 fill-current sm:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-b border-gray-200 px-4 py-3 dark:border-white/10 sm:hidden">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                    </div>

                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>
