@props([
    'value' => '0',        {{-- Alpine expression --}}
    'reviews' => null,     {{-- Alpine expression --}}
    'showValue' => true,
    'size' => 14,
])
{{-- Mirrors RatingStars.tsx — `value`/`reviews` are Alpine expressions. --}}
<span class="inline-flex items-center gap-1.5" x-data="{ get full() { return Math.round({{ $value }}); } }">
    <span class="inline-flex">
        <template x-for="i in 5" :key="i">
            <span :class="i <= full ? 'text-warning-400' : 'text-gray-300 dark:text-gray-600'" x-html="tvIcon('star', {{ $size }})"></span>
        </template>
    </span>
    @if ($showValue)
        <span class="text-sm font-medium text-heading" x-text="({{ $value }}).toFixed(1)"></span>
    @endif
    @if ($reviews !== null)
        <span class="text-xs text-muted" x-text="`(${{{ $reviews }}})`"></span>
    @endif
</span>
