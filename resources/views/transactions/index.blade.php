<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">Daftar Transaksi</h2>
            <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
                + Tambah Transaksi
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-lg shadow-sm">
                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $transactions->total() }} transaksi
                        @if ($search !== '')
                            <span class="text-gray-400 dark:text-gray-500">untuk "{{ $search }}"</span>
                        @endif
                    </p>

                    <form
                        method="GET"
                        action="{{ route('transactions.index') }}"
                        class="flex items-center gap-2 w-full sm:w-auto"
                        x-data="{ keyword: @js($search), applied: @js($search) }"
                        @input.debounce.500ms="if (keyword !== applied) $el.submit()"
                    >
                        <div class="relative flex-1 sm:flex-none sm:w-72">
                            <input
                                type="search"
                                name="search"
                                x-model="keyword"
                                value="{{ $search }}"
                                placeholder="Cari keterangan, kategori, atau tipe..."
                                class="w-full ps-9 pe-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500"
                            />
                        </div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('transactions.index') }}" class="px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 transition dark:text-gray-400 dark:hover:text-gray-200">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Mobile card list --}}
                <div class="divide-y divide-gray-100 dark:divide-gray-800 md:hidden">
                    @forelse($transactions as $transaction)
                        <article class="space-y-3 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" style="background-color: {{ $transaction->category->color }}20; color: {{ $transaction->category->color }}">
                                            {{ $transaction->category->name }}
                                        </span>
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $transaction->type === 'income' ? 'bg-green-100 text-green-800 dark:bg-green-500/15 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-500/15 dark:text-red-300' }}">
                                            {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                        </span>
                                    </div>
                                    <p class="mt-2 break-words text-sm text-gray-700 dark:text-gray-200">{{ $transaction->description ?? '-' }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-bold {{ $transaction->type === 'income' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">{{ $transaction->date->format('d M Y') }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                                <a href="{{ route('transactions.edit', $transaction) }}" class="inline-flex items-center rounded-lg border border-indigo-200 px-3 py-1.5 text-sm font-medium text-indigo-600 transition hover:bg-indigo-50 dark:border-indigo-500/30 dark:text-indigo-400 dark:hover:bg-indigo-500/10">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center rounded-lg border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50 dark:border-red-500/30 dark:text-red-400 dark:hover:bg-red-500/10">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                            @if ($search !== '')
                                Tidak ada transaksi yang cocok dengan pencarian "{{ $search }}"
                            @else
                                Belum ada transaksi
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Desktop table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200 dark:bg-gray-800/60 dark:border-gray-800">
                            <tr>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 dark:text-gray-100">Tanggal</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 dark:text-gray-100">Kategori</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 dark:text-gray-100">Tipe</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-900 dark:text-gray-100">Keterangan</th>
                                <th class="text-right py-4 px-6 text-sm font-semibold text-gray-900 dark:text-gray-100">Jumlah</th>
                                <th class="text-center py-4 px-6 text-sm font-semibold text-gray-900 dark:text-gray-100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition dark:border-gray-800 dark:hover:bg-gray-800/50">
                                    <td class="py-4 px-6 text-sm text-gray-600 dark:text-gray-300">{{ $transaction->date->format('d M Y') }}</td>
                                    <td class="py-4 px-6 text-sm">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" style="background-color: {{ $transaction->category->color }}20; color: {{ $transaction->category->color }}">
                                            {{ $transaction->category->name }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-sm">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $transaction->type === 'income' ? 'bg-green-100 text-green-800 dark:bg-green-500/15 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-500/15 dark:text-red-300' }}">
                                            {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-sm text-gray-600 dark:text-gray-300">{{ $transaction->description ?? '-' }}</td>
                                    <td class="py-4 px-6 text-sm font-semibold text-right {{ $transaction->type === 'income' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6 text-center space-x-2">
                                        <a href="{{ route('transactions.edit', $transaction) }}" class="inline-block px-3 py-1 text-sm font-medium text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Edit</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-sm font-medium text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-gray-500 dark:text-gray-400">
                                        @if ($search !== '')
                                            Tidak ada transaksi yang cocok dengan pencarian "{{ $search }}"
                                        @else
                                            Belum ada transaksi
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($transactions->hasPages())
                <div class="mt-6">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
