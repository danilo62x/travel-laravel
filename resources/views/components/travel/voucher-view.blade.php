@props([
    'booking' => 'b',          {{-- Alpine expression yielding a booking object --}}
    'travelerNames' => 'null', {{-- Alpine expression yielding string[] or null --}}
])
{{-- Mirrors VoucherView.tsx — `booking`/`travelerNames` are Alpine expressions. --}}
<div class="surface-card overflow-hidden rounded-2xl border shadow-theme-lg"
    x-data="{ b: {{ $booking }}, names: {{ $travelerNames }}, get dest() { return $store.travel.destinationBySlug(this.b.destinationSlug); } }">
    <div class="flex items-center justify-between bg-brand-500 px-6 py-5 text-white">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15">
                <x-icon name="ticket" :size="22" />
            </span>
            <div>
                <p class="text-xs uppercase tracking-wider opacity-80" x-text="$t('voucher.title')"></p>
                <p class="text-lg font-bold" x-text="b.code"></p>
            </div>
        </div>
        <x-travel.type-pill type="b.type" />
    </div>

    <div class="space-y-5 p-6">
        <div>
            <h3 class="text-lg font-bold text-heading" x-text="b.title"></h3>
            <p class="flex items-center gap-1 text-sm text-muted" x-show="dest">
                <span x-html="tvIcon('map-pin', 14)"></span> <span x-text="dest ? `${dest.city}, ${dest.country}` : ''"></span>
            </p>
        </div>

        <div class="grid grid-cols-2 gap-4 border-y border-dashed border-themed py-4 sm:grid-cols-4">
            @php($fields = [
                ['icon' => 'calendar', 'label' => 'voucher.start', 'val' => '$date(b.startDate)'],
                ['icon' => 'calendar', 'label' => 'voucher.end', 'val' => '$date(b.endDate)'],
                ['icon' => 'users', 'label' => 'voucher.travelers', 'val' => 'String(b.travelers)'],
                ['icon' => 'check-circle', 'label' => 'voucher.status', 'val' => "\$t('bookingStatuses.' + b.status)"],
            ])
            @foreach ($fields as $f)
                <div class="flex items-start gap-2">
                    <x-icon :name="$f['icon']" :size="16" class="mt-0.5 text-brand-500" />
                    <div>
                        <p class="text-xs text-muted" x-text="$t('{{ $f['label'] }}')"></p>
                        <p class="text-sm font-semibold text-heading" x-text="{{ $f['val'] }}"></p>
                    </div>
                </div>
            @endforeach
        </div>

        <div x-show="names && names.length > 0">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-muted" x-text="$t('voucher.travelerList')"></p>
            <ul class="space-y-1 text-sm text-body">
                <template x-for="(n, i) in (names || [])" :key="i">
                    <li class="flex items-center gap-2">
                        <span class="text-muted" x-html="tvIcon('user', 14)"></span> <span x-text="n"></span>
                    </li>
                </template>
            </ul>
        </div>

        <div class="flex items-center justify-between rounded-xl bg-gray-50 px-4 py-3 dark:bg-gray-900">
            <span class="text-sm font-medium text-muted" x-text="$t('voucher.total')"></span>
            <span class="text-xl font-bold text-heading" x-text="$currency(b.total)"></span>
        </div>
    </div>
</div>
