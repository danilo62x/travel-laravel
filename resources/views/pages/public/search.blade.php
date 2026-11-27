<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="searchPage()" x-init="init()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('search.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('search.subtitle')"></p>
        </div>

        <x-travel.search-widget variant="bar" />

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[260px_1fr]">
            {{-- ── Filters ─────────────────────────────────────────────── --}}
            <aside class="surface-card h-fit rounded-2xl border p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-heading">
                        <x-icon name="sliders" :size="16" /> <span x-text="$t('filters.title')"></span>
                    </h2>
                    <button type="button" @click="resetFilters()" class="text-xs font-medium text-brand-600 hover:text-brand-700" x-text="$t('filters.clear')"></button>
                </div>

                <div class="space-y-5">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('filters.maxPrice')"></span>
                        <select x-model.number="filters.maxPrice" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                            <option :value="0" class="bg-white dark:bg-gray-dark" x-text="$t('filters.anyPrice')"></option>
                            <template x-for="v in [2000, 5000, 10000, 20000]" :key="v">
                                <option :value="v" class="bg-white dark:bg-gray-dark" x-text="$t('filters.upTo') + ' ' + tvHelpers.formatNumber(v)"></option>
                            </template>
                        </select>
                    </label>

                    {{-- flights: stops --}}
                    <label class="block" x-show="$store.search.tab === 'voo'">
                        <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('filters.stops')"></span>
                        <select x-model="filters.stops" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                            <option value="any" class="bg-white dark:bg-gray-dark" x-text="$t('filters.any')"></option>
                            <option value="direct" class="bg-white dark:bg-gray-dark" x-text="$t('filters.direct')"></option>
                        </select>
                    </label>

                    {{-- hotels/packages: min stars/rating --}}
                    <label class="block" x-show="$store.search.tab !== 'voo'">
                        <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$store.search.tab === 'hotel' ? $t('filters.minStars') : $t('filters.minRating')"></span>
                        <select x-model.number="filters.minStars" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                            <option :value="0" class="bg-white dark:bg-gray-dark" x-text="$t('filters.any')"></option>
                            <template x-for="v in [3, 4, 5]" :key="v">
                                <option :value="v" class="bg-white dark:bg-gray-dark" x-text="v + '+'"></option>
                            </template>
                        </select>
                    </label>

                    {{-- packages: max duration --}}
                    <label class="block" x-show="$store.search.tab === 'pacote'">
                        <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('filters.maxDuration')"></span>
                        <select x-model.number="filters.maxDuration" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                            <option :value="0" class="bg-white dark:bg-gray-dark" x-text="$t('filters.any')"></option>
                            <template x-for="v in [4, 6, 8]" :key="v">
                                <option :value="v" class="bg-white dark:bg-gray-dark" x-text="$t('filters.upToDays', { days: v })"></option>
                            </template>
                        </select>
                    </label>
                </div>
            </aside>

            {{-- ── Results ─────────────────────────────────────────────── --}}
            <div>
                <p class="mb-4 text-sm text-muted">
                    <span x-text="$t('common.results', { count: count })"></span>
                </p>

                <template x-if="count === 0">
                    <x-travel.empty-state icon="search" titleKey="search.emptyTitle" descKey="search.emptyDesc" />
                </template>

                {{-- packages --}}
                <div x-show="$store.search.tab === 'pacote' && count > 0" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <template x-for="p in results.packages" :key="p.slug">
                        <x-travel.package-card />
                    </template>
                </div>

                {{-- flights --}}
                <div x-show="$store.search.tab === 'voo' && count > 0" class="space-y-4">
                    <template x-for="f in results.flights" :key="f.id">
                        <x-travel.flight-row />
                    </template>
                </div>

                {{-- hotels --}}
                <div x-show="$store.search.tab === 'hotel' && count > 0" class="space-y-4">
                    <template x-for="h in results.hotels" :key="h.id">
                        <x-travel.hotel-card />
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function searchPage() {
                return {
                    filters: { maxPrice: 0, minStars: 0, stops: 'any', maxDuration: 0 },
                    init() {
                        // pre-select destination from ?destino=
                        const params = new URLSearchParams(window.location.search);
                        const destino = params.get('destino');
                        if (destino) $store.search.setDestino(destino);
                    },
                    get results() {
                        return tvHelpers.filterResults(
                            $store.search.tab,
                            { packages: $store.travel.packages, hotels: $store.travel.hotels, flights: $store.travel.flights, destinations: $store.travel.destinations },
                            $store.search.destino,
                            this.filters
                        );
                    },
                    get count() {
                        const r = this.results;
                        return r.packages.length + r.flights.length + r.hotels.length;
                    },
                    resetFilters() {
                        this.filters = { maxPrice: 0, minStars: 0, stops: 'any', maxDuration: 0 };
                    },
                    selectFlight(f) {
                        const s = $store.search;
                        $store.booking.start({
                            type: 'voo', refSlug: f.originCode + '-' + f.destinationCode,
                            title: `${f.originCode} → ${f.destinationCode} (${f.airline})`,
                            destinationSlug: ($store.travel.destinations.find(d => d.city === f.destination) || {}).slug || '',
                            startDate: s.ida, endDate: s.volta, travelers: s.viajantes,
                            unitPrice: f.price, total: f.price * s.viajantes,
                        });
                        window.location.href = '{{ route('checkout') }}';
                    },
                    selectHotel(h) {
                        const s = $store.search;
                        const nights = Math.max(1, tvHelpers.nights(s.ida, s.volta));
                        $store.booking.start({
                            type: 'hotel', refSlug: h.slug, title: h.name, destinationSlug: h.destinationSlug,
                            startDate: s.ida, endDate: s.volta, travelers: s.viajantes,
                            unitPrice: h.nightly, total: h.nightly * nights,
                        });
                        window.location.href = '{{ route('checkout') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
