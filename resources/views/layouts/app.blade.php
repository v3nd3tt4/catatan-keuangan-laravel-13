<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Finance App') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Theme -->
        @include('layouts.partials.theme-init')

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
        <div x-data="{ sidebarOpen: false, userMenuOpen: false }" class="min-h-screen bg-gray-50 dark:bg-gray-950">
            {{-- Desktop sidebar --}}
            <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 lg:flex">
                @include('layouts.partials.sidebar')
            </aside>

            {{-- Mobile sidebar backdrop --}}
            <div x-show="sidebarOpen"
                 x-cloak
                 x-transition.opacity
                 class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm dark:bg-black/60 lg:hidden"
                 @click="sidebarOpen = false"></div>

            {{-- Mobile sidebar drawer --}}
            <aside x-show="sidebarOpen"
                   x-cloak
                   @keydown.escape.window="sidebarOpen = false"
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-150"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col bg-white shadow-2xl dark:bg-gray-900 lg:hidden">
                <button type="button"
                        @click="sidebarOpen = false"
                        class="absolute right-3 top-3.5 z-10 inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                        aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
                @include('layouts.partials.sidebar')
            </aside>

            {{-- Main column --}}
            <div class="flex min-h-screen flex-col lg:pl-64">
                <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 border-b border-gray-200 bg-white/90 px-4 backdrop-blur dark:border-gray-800 dark:bg-gray-900/90 sm:px-6 lg:px-8">
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200 lg:hidden"
                            aria-label="Buka menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-2 lg:hidden">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-blue-500 text-sm shadow-sm">💰</span>
                        <span class="text-base font-bold tracking-tight text-gray-900 dark:text-white">Finance</span>
                    </a>

                    <div class="hidden text-sm text-gray-500 dark:text-gray-400 lg:block">
                        {{ now()->locale('id')->translatedFormat('l, j F Y') }}
                    </div>

                    <div class="flex-1"></div>

                    <x-theme-toggle />

                    {{-- User menu --}}
                    <div class="relative" @click.outside="userMenuOpen = false">
                        <button type="button"
                                @click="userMenuOpen = ! userMenuOpen"
                                class="flex items-center gap-2 rounded-xl p-1.5 pr-2 text-left transition hover:bg-gray-100 dark:hover:bg-gray-800 sm:gap-3 sm:pr-3"
                                :aria-expanded="userMenuOpen">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden min-w-0 sm:block">
                                <span class="block max-w-[10rem] truncate text-sm font-semibold text-gray-800 dark:text-gray-100">{{ auth()->user()->name }}</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->isAdmin() ? 'Admin' : 'Pengguna' }}</span>
                            </span>
                            <svg class="h-4 w-4 text-gray-400 transition dark:text-gray-500" :class="userMenuOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="userMenuOpen"
                             x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-60 origin-top-right rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg dark:border-gray-700 dark:bg-gray-800">
                            <div class="border-b border-gray-100 px-3 py-2.5 dark:border-gray-700">
                                <p class="truncate text-sm font-semibold text-gray-900 dark:text-white sm:hidden">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                                <svg class="h-4 w-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                </svg>
                                Profil
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main class="flex-1">
                    @isset($header)
                        <div class="border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                            <div class="px-4 py-5 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset

                    {{ $slot }}
                </main>
            </div>

            @include('layouts.partials.toasts')
        </div>
    </body>
</html>
