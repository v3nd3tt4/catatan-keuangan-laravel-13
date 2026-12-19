<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Banner Greeting Hero Card -->
            <!-- Banner Greeting Hero Card (Option 1: Midnight Navy) -->
            <div class="relative overflow-hidden rounded-2xl p-6 sm:p-8 text-white shadow-lg"
                 style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #0284c7 100%);">

                <!-- Soft Background Glow -->
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-blue-500/10 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                    <!-- Ucapan Selamat & Info User -->
                    <div class="space-y-1.5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-white/10 text-xs sm:text-sm font-medium text-blue-200">
                            <span>👋</span> Selamat Datang Kembali
                        </div>
                        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                            {{ auth()->user()->name }}
                        </h1>
                        <p class="text-slate-300 text-xs sm:text-sm max-w-md leading-relaxed">
                            Ringkasan total akumulasi keuangan Anda sejauh ini.
                        </p>
                    </div>

                    <!-- Total Pemasukan & Pengeluaran MENYAMPING (Flex Row) -->
                    <div class="flex items-center gap-3 sm:gap-4 bg-white/5 p-3.5 sm:p-4 rounded-xl">

                        <!-- Box Total Pemasukan -->
                        <div class="flex items-center space-x-3 pr-3 sm:pr-4 border-r border-white/10">
                            <div class="p-2 sm:p-2.5 bg-emerald-500/20 rounded-lg text-emerald-400 shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-[10px] sm:text-xs text-slate-400 font-medium uppercase tracking-wider block">
                                    Total Pemasukan
                                </span>
                                <p class="text-sm sm:text-base md:text-lg font-bold text-emerald-400 truncate">
                                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Box Total Pengeluaran -->
                        <div class="flex items-center space-x-3">
                            <div class="p-2 sm:p-2.5 bg-rose-500/20 rounded-lg text-rose-400 shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-[10px] sm:text-xs text-slate-400 font-medium uppercase tracking-wider block">
                                    Total Pengeluaran
                                </span>
                                <p class="text-sm sm:text-base md:text-lg font-bold text-rose-400 truncate">
                                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                <!-- Month Income -->
                <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-xl shadow-sm p-4 sm:p-6 border-t-4 border-green-500">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 font-medium">Pemasukan (Bulan Ini)</div>
                        <x-comparison-badge :comparison="$monthComparison['income']" />
                    </div>
                    <div class="mt-2 text-lg sm:text-2xl font-bold text-gray-900 dark:text-white truncate">Rp {{ number_format($monthIncome, 0, ',', '.') }}</div>
                    <p class="mt-1 text-[11px] sm:text-xs text-gray-400 dark:text-gray-500">Bulan lalu: Rp {{ number_format($previousMonthIncome, 0, ',', '.') }}</p>
                </div>

                <!-- Month Expense -->
                <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-xl shadow-sm p-4 sm:p-6 border-t-4 border-red-500">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 font-medium">Pengeluaran (Bulan Ini)</div>
                        <x-comparison-badge :comparison="$monthComparison['expense']" :good-when-up="false" />
                    </div>
                    <div class="mt-2 text-lg sm:text-2xl font-bold text-gray-900 dark:text-white truncate">Rp {{ number_format($monthExpense, 0, ',', '.') }}</div>
                    <p class="mt-1 text-[11px] sm:text-xs text-gray-400 dark:text-gray-500">Bulan lalu: Rp {{ number_format($previousMonthExpense, 0, ',', '.') }}</p>
                </div>

                <!-- Month Balance -->
                <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-xl shadow-sm p-4 sm:p-6 border-t-4 {{ $monthBalance >= 0 ? 'border-blue-500' : 'border-orange-500' }}">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 font-medium">Saldo (Bulan Ini)</div>
                        <x-comparison-badge :comparison="$monthComparison['balance']" />
                    </div>
                    <div class="mt-2 text-lg sm:text-2xl font-bold {{ $monthBalance >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} truncate">
                        {{ $monthBalance >= 0 ? '+' : '-' }} &nbsp;
                        Rp {{ number_format(abs($monthBalance), 0, ',', '.') }}
                    </div>
                    <p class="mt-1 text-[11px] sm:text-xs text-gray-400 dark:text-gray-500">Bulan lalu: Rp {{ number_format($previousMonthBalance, 0, ',', '.') }}</p>
                </div>

                <!-- Today Expense -->
                <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-xl shadow-sm p-4 sm:p-6 border-t-4 border-indigo-500">
                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 font-medium">Pengeluaran Hari Ini</div>
                    <div class="mt-2 text-lg sm:text-2xl font-bold text-red-600 dark:text-red-400 truncate">
                        {{ $todayTransactions >= 0 ? '-' : '+' }} &nbsp;
                        Rp {{ number_format(abs($todayTransactions), 0, ',', '.') }}
                    </div>
                    <p class="mt-1 text-[11px] sm:text-xs text-gray-400 dark:text-gray-500">Akumulasi hari ini</p>
                </div>
            </div>

            <!-- Cashflow Chart -->
            <div id="grafik" class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-xl shadow-sm p-5 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Arus Kas</h3>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $periodLabel }} · perbandingan pemasukan dan pengeluaran</p>
                    </div>

                    <div class="inline-flex self-start rounded-xl bg-gray-100 dark:bg-gray-800 p-1 sm:self-auto">
                        @foreach (['week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun'] as $key => $label)
                            <a href="{{ route('dashboard', ['period' => $key]) }}#grafik"
                               class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ $period === $key ? 'bg-white text-indigo-700 shadow-sm dark:bg-gray-700 dark:text-indigo-300' : 'text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm">
                    <span class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-400">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Pemasukan
                        <strong class="font-semibold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($periodSummary['income'], 0, ',', '.') }}</strong>
                    </span>
                    <span class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-400">
                        <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                        Pengeluaran
                        <strong class="font-semibold text-rose-600 dark:text-rose-400">Rp {{ number_format($periodSummary['expense'], 0, ',', '.') }}</strong>
                    </span>
                </div>

                @if ($periodSummary['income'] == 0 && $periodSummary['expense'] == 0)
                    <div class="mt-6 rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-10 text-center text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800/50 dark:text-gray-400">
                        Belum ada transaksi pada {{ strtolower($periodLabel) }}.
                    </div>
                @else
                    <div class="relative mt-6">
                        <div class="pointer-events-none absolute inset-x-0 top-0 bottom-6 flex flex-col justify-between" aria-hidden="true">
                            @for ($line = 0; $line < 5; $line++)
                                <div class="border-t border-dashed border-gray-100 dark:border-gray-800"></div>
                            @endfor
                        </div>

                        <div class="relative flex h-56 items-end gap-1 overflow-x-auto pb-1 sm:gap-2">
                            @foreach ($chart['labels'] as $index => $label)
                                @php
                                    $incomeValue = $chart['income'][$index];
                                    $expenseValue = $chart['expense'][$index];
                                    $incomeHeight = $incomeValue > 0 ? max(4, round(($incomeValue / $chart['max']) * 190)) : 0;
                                    $expenseHeight = $expenseValue > 0 ? max(4, round(($expenseValue / $chart['max']) * 190)) : 0;
                                @endphp

                                <div class="flex h-full min-w-[12px] flex-1 flex-col items-center justify-end gap-1.5"
                                     title="{{ $chart['tooltips'][$index] }} — Pemasukan: Rp {{ number_format($incomeValue, 0, ',', '.') }} | Pengeluaran: Rp {{ number_format($expenseValue, 0, ',', '.') }}">
                                    <div class="flex w-full flex-1 items-end justify-center gap-0.5 sm:gap-1">
                                        <div class="w-full max-w-[8px] rounded-t bg-emerald-500/85 transition-all duration-300 hover:bg-emerald-500 sm:max-w-[10px]"
                                             style="height: {{ $incomeHeight }}px"></div>
                                        <div class="w-full max-w-[8px] rounded-t bg-rose-500/85 transition-all duration-300 hover:bg-rose-500 sm:max-w-[10px]"
                                             style="height: {{ $expenseHeight }}px"></div>
                                    </div>
                                    <span class="h-4 text-[10px] font-medium text-gray-400 dark:text-gray-500">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Charts and Recent Transactions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
                    <div class="space-y-3">
                        <a href="{{ route('transactions.create') }}" class="block w-full px-4 py-3 bg-indigo-600 text-white rounded-lg text-center font-medium hover:bg-indigo-700 transition">
                            + Tambah Transaksi
                        </a>
                        <a href="{{ route('categories.create') }}" class="block w-full px-4 py-3 border-2 border-indigo-600 text-indigo-600 rounded-lg text-center font-medium hover:bg-indigo-50 transition dark:text-indigo-400 dark:hover:bg-indigo-500/10">
                            + Tambah Kategori
                        </a>
                        <a href="{{ route('categories.index') }}" class="block w-full px-4 py-3 border-2 border-gray-200 text-gray-700 rounded-lg text-center font-medium hover:bg-gray-50 transition dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                            ⚙️ Kelola Kategori
                        </a>
                        <a href="{{ route('report.index') }}" class="block w-full px-4 py-3 border-2 border-gray-200 text-gray-700 rounded-lg text-center font-medium hover:bg-gray-50 transition dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                            📊 Lihat Laporan
                        </a>
                    </div>
                </div>

                <!-- Top Categories -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Kategori Terbanyak</h3>
                        <a href="{{ route('report.by-category') }}" class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Lihat Semua →</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($topCategories as $category)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition dark:bg-gray-800/60 dark:hover:bg-gray-800">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 rounded-full" style="background-color: {{ $category['color'] }}"></div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $category['name'] }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $category['count'] }} transaksi</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">Rp {{ number_format($category['total'], 0, ',', '.') }}</div>
                                    <div class="mt-1 flex items-center justify-end space-x-2">
                                        <span class="inline-block px-2 py-1 text-xs font-medium rounded {{ $category['type'] === 'income' ? 'bg-green-100 text-green-800 dark:bg-green-500/15 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-500/15 dark:text-red-300' }}">
                                            {{ $category['type'] === 'income' ? 'Masuk' : 'Keluar' }}
                                        </span>
                                        <a href="{{ route('categories.edit', $category['id']) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-xs font-medium">Edit</a>
                                        <form method="POST" action="{{ route('categories.destroy', $category['id']) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 text-xs font-medium bg-transparent border-0 p-0">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500 dark:text-gray-400">Belum ada kategori</div>
                        @endforelse <!-- ✔️ SUDAH DIPERBAIKI -->
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Transaksi Terbaru</h3>
                    <a href="{{ route('transactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-900 dark:text-gray-100">Tanggal</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-900 dark:text-gray-100">Kategori</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-gray-900 dark:text-gray-100">Keterangan</th>
                                <th class="text-right py-3 px-4 text-sm font-semibold text-gray-900 dark:text-gray-100">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition dark:border-gray-800 dark:hover:bg-gray-800/50">
                                    <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-300">{{ $transaction->date->format('d M Y') }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color: {{ $transaction->category->color }}20; color: {{ $transaction->category->color }}">
                                            {{ $transaction->category->name }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-300">{{ $transaction->description ?? '-' }}</td>
                                    <td class="py-3 px-4 text-sm font-semibold text-right {{ $transaction->type === 'income' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 px-4 text-center text-gray-500 dark:text-gray-400">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
