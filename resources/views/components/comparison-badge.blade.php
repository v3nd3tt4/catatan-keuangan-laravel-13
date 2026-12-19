@props(['comparison', 'goodWhenUp' => true])

@php
    $direction = $comparison['direction'];
    $isNew = $comparison['is_new'];
    $isGood = $direction === 'up' ? $goodWhenUp : ! $goodWhenUp;

    if ($direction === 'flat') {
        $classes = 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300';
    } elseif ($isNew) {
        $classes = $goodWhenUp
            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'
            : 'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300';
    } else {
        $classes = $isGood
            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'
            : 'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300';
    }
@endphp

<span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold sm:text-xs {{ $classes }}"
      title="Dibandingkan bulan lalu">
    @if ($direction === 'up')
        <span aria-hidden="true">↑</span>
    @elseif ($direction === 'down')
        <span aria-hidden="true">↓</span>
    @else
        <span aria-hidden="true">→</span>
    @endif

    @if ($isNew)
        Baru
    @else
        {{ number_format(abs($comparison['percent']), 1, ',', '.') }}%
    @endif
</span>
