<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="myTrips()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('myTrips.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('myTrips.subtitle')"></p>
        </div>

        <template x-if="trips.upcoming.length === 0 && trips.past.length === 0">
            <x-travel.empty-state icon="luggage" titleKey="myTrips.emptyTitle" descKey="myTrips.emptyDesc">
                <x-slot:action>
                    <a href="{{ route('packages') }}" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white" x-text="$t('myTrips.explore')"></a>
                </x-slot:action>
            </x-travel.empty-state>
        </template>

        <div class="space-y-10">
            {{-- Upcoming --}}
            <section x-show="trips.upcoming.length > 0">
                <h2 class="mb-4 text-lg font-semibold text-heading" x-text="$t('myTrips.upcoming')"></h2>
                <div class="space-y-4">
                    <template x-for="b in trips.upcoming" :key="b.id">
                        <div x-data="{ open: false }" class="surface-card rounded-2xl border">
                            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <span x-html="tvIcon(tvHelpers.typeIcon(b.type), 22)"></span>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-base font-semibold text-heading" x-text="b.title"></p>
                                    <p class="text-sm text-muted">
                                        <span x-text="$date(b.startDate)"></span> — <span x-text="$date(b.endDate)"></span>
                                        · <span x-text="$t('myTrips.code')"></span> <span x-text="b.code"></span>
                                    </p>
                                </div>
                                <x-travel.status-pill status="b.status" />
                                <button type="button" @click="open = !open" class="flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body hover:border-brand-300">
                                    <span x-html="tvIcon('compass', 14)"></span> <span x-text="$t('myTrips.viewVoucher')"></span>
                                </button>
                            </div>
                            <div x-show="open" x-collapse class="border-t border-themed p-5" x-data="{ get pkg() { return $store.travel.packageBySlug(b.refSlug); } }">
                                <template x-if="pkg">
                                    <x-travel.itinerary-timeline days="pkg.itinerary" />
                                </template>
                                <template x-if="!pkg">
                                    <x-travel.voucher-view booking="b" />
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Past --}}
            <section x-show="trips.past.length > 0">
                <h2 class="mb-4 text-lg font-semibold text-heading" x-text="$t('myTrips.past')"></h2>
                <div class="space-y-4">
                    <template x-for="b in trips.past" :key="b.id">
                        <div class="surface-card flex flex-col gap-4 rounded-2xl border p-5 opacity-90 sm:flex-row sm:items-center">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-800">
                                <span x-html="tvIcon(tvHelpers.typeIcon(b.type), 22)"></span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-base font-semibold text-heading" x-text="b.title"></p>
                                <p class="text-sm text-muted">
                                    <span x-text="$date(b.startDate)"></span> — <span x-text="$date(b.endDate)"></span>
                                    · <span x-text="$t('myTrips.code')"></span> <span x-text="b.code"></span>
                                </p>
                            </div>
                            <x-travel.status-pill status="b.status" />
                        </div>
                    </template>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            function myTrips() {
                return {
                    get trips() {
                        const list = tvHelpers.bookingsForClient($store.travel.bookings, 1);
                        return tvHelpers.splitTrips(list, tvHelpers.TODAY);
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
