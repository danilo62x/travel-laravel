{{-- Renders a flight `f` from the surrounding x-for scope (mirrors FlightResultRow.tsx). --}}
<div class="surface-card flex flex-col gap-4 rounded-2xl border p-4 sm:flex-row sm:items-center">
    <div class="flex items-center gap-3 sm:w-44">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-icon name="plane" :size="20" />
        </span>
        <div>
            <p class="text-sm font-semibold text-heading" x-text="f.airline"></p>
            <p class="text-xs text-muted" x-text="f.airlineCode + ' · ' + $t('cabins.' + f.cabin)"></p>
        </div>
    </div>

    <div class="flex flex-1 items-center justify-between gap-2">
        <div class="text-center">
            <p class="text-lg font-bold text-heading" x-text="f.departTime"></p>
            <p class="text-xs text-muted" x-text="f.originCode"></p>
        </div>
        <div class="flex flex-1 flex-col items-center px-2">
            <span class="text-xs text-muted" x-text="tvHelpers.formatDuration(f.durationMin)"></span>
            <div class="my-1 flex w-full items-center">
                <span class="h-1.5 w-1.5 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                <span class="h-px flex-1 bg-gray-300 dark:bg-gray-600"></span>
                <span class="text-gray-400" x-html="tvIcon('plane', 14)"></span>
                <span class="h-px flex-1 bg-gray-300 dark:bg-gray-600"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-gray-300 dark:bg-gray-600"></span>
            </div>
            <span class="text-xs font-medium" :class="f.stops === 0 ? 'text-success-600' : 'text-muted'"
                x-text="f.stops === 0 ? $t('flights.direct') : $t('flights.stops', { count: f.stops })"></span>
        </div>
        <div class="text-center">
            <p class="text-lg font-bold text-heading" x-text="f.arriveTime"></p>
            <p class="text-xs text-muted" x-text="f.destinationCode"></p>
        </div>
    </div>

    <div class="flex items-center justify-between gap-3 border-t border-themed pt-3 sm:w-44 sm:flex-col sm:items-end sm:border-t-0 sm:pt-0">
        <div class="text-right">
            <p class="text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(f.price)"></p>
            <p class="text-xs text-muted" x-text="$t('baggage.' + f.baggage)"></p>
        </div>
        <button type="button" @click="selectFlight(f)"
            class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
            x-text="$t('flights.select')"></button>
    </div>
</div>
