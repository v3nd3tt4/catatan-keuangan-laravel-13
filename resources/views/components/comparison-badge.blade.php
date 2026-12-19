@props(['comparison', 'goodWhenUp' => true])

@php
    $direction = $comparison['direction'];
    $isNew = $comparison['is_new'];
    $isGood = $direction === 'up' ? $goodWhenUp : ! $goodWhenUp;

    if ($direction === 'flat') {
        $classes = 'bg-gray-100 text-gray-600';
    } elseif ($isNew) {
        $classes = $goodWhenUp ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700';
    } else {
        $classes = $isGood ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700';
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
