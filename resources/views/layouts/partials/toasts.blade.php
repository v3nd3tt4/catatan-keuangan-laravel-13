@php
    $toasts = [];

    if (session('success')) {
        $toasts[] = [
            'type' => 'success',
            'message' => session('success'),
            'action' => session('undo_url') ? ['url' => session('undo_url'), 'label' => 'Batalkan'] : null,
            'duration' => session('undo_url') ? 10000 : 4500,
        ];
    }

    if (session('error')) {
        $toasts[] = [
            'type' => 'error',
            'message' => session('error'),
            'action' => null,
            'duration' => 6000,
        ];
    }

    if (session('warning')) {
        $toasts[] = [
            'type' => 'warning',
            'message' => session('warning'),
            'action' => null,
            'duration' => 6000,
        ];
    }
@endphp

@if (count($toasts) > 0)
    <div class="pointer-events-none fixed bottom-4 left-4 right-4 z-[60] flex flex-col items-end gap-3 sm:bottom-6 sm:left-auto sm:right-6"
         aria-live="polite"
         aria-atomic="true">
        @foreach ($toasts as $toast)
            @php
                $styles = match ($toast['type']) {
                    'success' => [
                        'border' => 'border-emerald-200 dark:border-emerald-500/30',
                        'iconBg' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400',
                        'path' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    ],
                    'error' => [
                        'border' => 'border-rose-200 dark:border-rose-500/30',
                        'iconBg' => 'bg-rose-100 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400',
                        'path' => 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    ],
                    default => [
                        'border' => 'border-amber-200 dark:border-amber-500/30',
                        'iconBg' => 'bg-amber-100 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400',
                        'path' => 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z',
                    ],
                };
            @endphp

            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, {{ $toast['duration'] }})"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-y-2 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-y-0 opacity-100"
                 x-transition:leave-end="translate-y-2 opacity-0"
                 class="pointer-events-auto w-full overflow-hidden rounded-xl border bg-white shadow-lg dark:bg-gray-900 sm:w-96 {{ $styles['border'] }}"
                 role="status">
                <div class="flex items-start gap-3 p-4">
                    <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $styles['iconBg'] }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $styles['path'] }}" />
                        </svg>
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium leading-5 text-gray-900 dark:text-gray-100">{{ $toast['message'] }}</p>

                        @if ($toast['action'])
                            <form method="POST" action="{{ $toast['action']['url'] }}" class="mt-2">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-500/25">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                                    </svg>
                                    {{ $toast['action']['label'] }}
                                </button>
                            </form>
                        @endif
                    </div>

                    <button type="button"
                            @click="show = false"
                            class="-m-1 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:text-gray-500 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                            aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endif
