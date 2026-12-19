<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">Edit Transaksi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 dark:ring-1 dark:ring-gray-800 rounded-lg shadow-sm p-8">
                <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Tipe Transaksi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Tipe Transaksi</label>
                        <select id="transaction-type" name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('type') border-red-500 @enderror">
                            <option value="income" {{ old('type', $transaction->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="expense" {{ old('type', $transaction->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Kategori</label>
                        <select id="category-select" name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" data-type="{{ $category->type }}" {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->type === 'income' ? 'Masuk' : 'Keluar' }})
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label class="block text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Jumlah (Rp)</label>
                        <input type="number" name="amount" step="0.01" value="{{ old('amount', $transaction->amount) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('amount') border-red-500 @enderror">
                        @error('amount')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Tanggal</label>
                        <input type="date" name="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('date') border-red-500 @enderror">
                        @error('date')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Keterangan (Opsional)</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $transaction->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 pt-6">
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium transition">
                            Perbarui Transaksi
                        </button>
                        <a href="{{ route('transactions.index') }}" class="px-6 py-2 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('transaction-type');
            const categorySelect = document.getElementById('category-select');

            function filterCategories(resetSelection = false) {
                const selectedType = typeSelect.value;

                if (resetSelection) {
                    categorySelect.value = '';
                }

                Array.from(categorySelect.options).forEach(function (option) {
                    if (!option.value) {
                        return;
                    }

                    const optionType = option.getAttribute('data-type');
                    const shouldShow = !selectedType || optionType === selectedType;
                    option.hidden = !shouldShow;
                    option.disabled = !shouldShow;
                });

                if (resetSelection) {
                    categorySelect.value = '';
                }
            }

            typeSelect.addEventListener('change', function () {
                filterCategories(true);
            });

            const initialCategoryId = '{{ old('category_id', $transaction->category_id) }}';
            if (initialCategoryId) {
                categorySelect.value = initialCategoryId;
            }

            filterCategories(false);
        });
    </script>
</x-app-layout>
