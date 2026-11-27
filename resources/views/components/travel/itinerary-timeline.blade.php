@props([
    'days' => 'pkg.itinerary',  {{-- Alpine expression yielding an array of itinerary days --}}
])
{{-- Mirrors ItineraryTimeline.tsx — iterates `days` from the page scope. --}}
<ol class="relative space-y-6 border-l border-themed pl-6">
    <template x-for="d in {{ $days }}" :key="d.day">
        <li class="relative">
            <span class="absolute -left-[31px] flex h-6 w-6 items-center justify-center rounded-full bg-brand-500 text-[11px] font-bold text-white ring-4 ring-[var(--tx-card-bg)]" x-text="d.day"></span>
            <p class="text-xs font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400" x-text="$t('packages.day', { day: d.day })"></p>
            <h4 class="mt-0.5 text-base font-semibold text-heading" x-text="d.title"></h4>
            <p class="mt-1 text-sm text-muted" x-text="d.description"></p>
            <div class="mt-2 flex flex-wrap gap-1.5" x-show="d.tags.length > 0">
                <template x-for="tag in d.tags" :key="tag">
                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-50 px-2 py-0.5 text-xs text-muted dark:bg-gray-800">
                        <span x-html="tvIcon('compass', 11)"></span> <span x-text="$t('itineraryTags.' + tag)"></span>
                    </span>
                </template>
            </div>
        </li>
    </template>
</ol>
