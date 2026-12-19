@php
    $currentUser = auth()->user();
    $isAdmin = $currentUser->isAdmin();
@endphp

<div class="flex h-full flex-col">
    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-gray-100 px-5 dark:border-gray-800">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-blue-500 text-lg shadow-sm">
                💰
            </span>
            <span class="leading-tight">
                <span class="block text-lg font-bold tracking-tight text-gray-900 dark:text-white">Finance</span>
                <span class="block text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Catatan Keuangan</span>
            </span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-5" aria-label="Navigasi utama">
        <div>
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                {{ $isAdmin ? 'Menu Admin' : 'Menu Utama' }}
            </p>
            <div class="space-y-1">
                @if ($isAdmin)
                    <x-sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="dashboard">
                        Dashboard Admin
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('admin.users')" :active="request()->routeIs('admin.users*') || request()->routeIs('admin.user-transactions')" icon="users">
                        Kelola Pengguna
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('admin.transactions')" :active="request()->routeIs('admin.transactions')" icon="transactions">
                        Semua Transaksi
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('admin.categories')" :active="request()->routeIs('admin.categories')" icon="categories">
                        Kategori
                    </x-sidebar-link>
                @else
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">
                        Dashboard
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('transactions.index')" :active="request()->routeIs('transactions.*')" icon="transactions">
                        Transaksi
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('categories.index')" :active="request()->routeIs('categories.*')" icon="categories">
                        Kategori
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('report.index')" :active="request()->routeIs('report.index')" icon="report">
                        Laporan
                    </x-sidebar-link>
                    <x-sidebar-link :href="route('report.by-category')" :active="request()->routeIs('report.by-category')" icon="report-category">
                        Laporan per Kategori
                    </x-sidebar-link>
                @endif
            </div>
        </div>

        <div>
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Akun</p>
            <div class="space-y-1">
                <x-sidebar-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')" icon="user">
                    Profil
                </x-sidebar-link>
            </div>
        </div>
    </nav>

    {{-- User summary --}}
    <div class="border-t border-gray-100 p-4 dark:border-gray-800">
        <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-3 dark:bg-gray-800/60">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                {{ mb_strtoupper(mb_substr($currentUser->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $currentUser->name }}</p>
                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $currentUser->email }}</p>
            </div>
            <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $isAdmin ? 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' }}">
                {{ $isAdmin ? 'Admin' : 'User' }}
            </span>
        </div>
    </div>
</div>
