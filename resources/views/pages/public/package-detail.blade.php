<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="packageDetail(@js($slug))" x-init="init()">

        {{-- ── Not found ────────────────────────────────────────────────── --}}
        <template x-if="!pkg">
            <div class="py-20 text-center">
                <h1 class="text-xl font-bold text-heading" x-text="$t('packages.notFound')"></h1>
                <a href="{{ route('packages') }}" class="mt-4 inline-flex h-10 items-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white" x-text="$t('packages.backToPackages')"></a>
            </div>
        </template>

        <template x-if="pkg">
            <div>
                {{-- Breadcrumb --}}
                <nav class="mb-4 flex items-center gap-1.5 text-sm text-muted">
                    <a href="{{ route('packages') }}" class="hover:text-brand-600" x-text="$t('nav.packages')"></a>
                    <x-icon name="chevron-right" :size="14" />
                    <span class="font-medium text-heading" x-text="pkg.title"></span>
                </nav>

                {{-- Gallery --}}
                <div class="grid gap-3 sm:grid-cols-4 sm:grid-rows-2">
                    <div class="overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-800 sm:col-span-2 sm:row-span-2">
                        <img :src="tvHelpers.photoUrl(pkg.slug, 1, 800, 600)" :alt="pkg.title" class="h-full w-full object-cover" />
                    </div>
                    <template x-for="i in [2,3,4,5]" :key="i">
                        <div class="hidden overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-800 sm:block" :class="i > pkg.photos ? 'sm:hidden' : ''">
                            <img :src="tvHelpers.photoUrl(pkg.slug, i, 400, 300)" :alt="pkg.title" class="h-full w-full object-cover" loading="lazy" />
                        </div>
                    </template>
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_340px]">
                    <div class="space-y-8">
                        <div>
                            <p class="flex items-center gap-1 text-sm text-muted">
                                <span x-html="tvIcon('map-pin', 14)"></span>
                                <span x-text="dest ? `${dest.city}, ${dest.country}` : pkg.destinationSlug"></span>
                            </p>
                            <h1 class="mt-1 text-2xl font-bold text-heading" x-text="pkg.title"></h1>
                            <div class="mt-2 flex flex-wrap items-center gap-4">
                                <x-travel.rating-stars value="pkg.rating" reviews="pkg.reviews" />
                                <span class="inline-flex items-center gap-1 text-sm text-muted">
                                    <span x-html="tvIcon('calendar', 14)"></span>
                                    <span x-text="$t('packages.duration', { days: pkg.durationDays, nights: pkg.durationNights })"></span>
                                </span>
                            </div>
                        </div>

                        {{-- Includes --}}
                        <section class="surface-card rounded-2xl border p-6">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('packages.includes')"></h2>
                            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                                <template x-for="inc in pkg.includes" :key="inc">
                                    <li class="flex items-center gap-2 text-sm text-body">
                                        <span class="text-success-500" x-html="tvIcon('check-circle', 18)"></span>
                                        <span x-text="$t('includes.' + inc)"></span>
                                    </li>
                                </template>
                            </ul>
                        </section>

                        {{-- Itinerary --}}
                        <section class="surface-card rounded-2xl border p-6">
                            <h2 class="mb-5 text-base font-semibold text-heading" x-text="$t('packages.itinerary')"></h2>
                            <x-travel.itinerary-timeline days="pkg.itinerary" />
                        </section>
                    </div>

                    {{-- Booking box --}}
                    <aside class="lg:sticky lg:top-24 lg:self-start">
                        <div class="surface-card rounded-2xl border p-6 shadow-theme-md">
                            <div class="flex items-end gap-2">
                                <template x-if="pkg.oldPrice > pkg.price">
                                    <span class="text-sm text-muted line-through" x-text="$currency(pkg.oldPrice)"></span>
                                </template>
                            </div>
                            <p>
                                <span class="text-3xl font-bold text-brand-600 dark:text-brand-400" x-text="$currency(pkg.price)"></span>
                                <span class="text-sm text-muted" x-text="$t('packages.perPerson')"></span>
                            </p>

                            <label class="mt-5 block">
                                <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('search.travelers')"></span>
                                <select x-model.number="travelers" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                                    <template x-for="g in [1,2,3,4,5,6]" :key="g">
                                        <option :value="g" class="bg-white dark:bg-gray-dark" x-text="$t('search.travelerCount', { count: g })"></option>
                                    </template>
                                </select>
                            </label>

                            <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                                <span class="text-sm font-medium text-muted" x-text="$t('checkout.total')"></span>
                                <span class="text-xl font-bold text-heading" x-text="$currency(pkg.price * travelers)"></span>
                            </div>

                            <button type="button" @click="reserve()"
                                class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                                <x-icon name="luggage" :size="18" /> <span x-text="$t('packages.reserve')"></span>
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function packageDetail(slug) {
                return {
                    slug,
                    travelers: 2,
                    get pkg() { return $store.travel.packageBySlug(this.slug); },
                    get dest() { return this.pkg ? $store.travel.destinationBySlug(this.pkg.destinationSlug) : null; },
                    init() {
                        if (this.pkg) document.title = this.pkg.title + ' — Viagens — Voos, Hotéis & Pacotes';
                    },
                    reserve() {
                        const p = this.pkg;
                        const s = $store.search;
                        $store.booking.start({
                            type: 'pacote', refSlug: p.slug, title: p.title, destinationSlug: p.destinationSlug,
                            startDate: s.ida, endDate: tvHelpers.addDays(s.ida, p.durationDays),
                            travelers: this.travelers, unitPrice: p.price, total: p.price * this.travelers,
                        });
                        window.location.href = '{{ route('checkout') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
