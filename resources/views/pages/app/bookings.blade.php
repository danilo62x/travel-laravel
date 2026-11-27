<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="bookingsPage()">
        <x-app.page-header title="bookings.title" subtitle="bookings.subtitle">
            <x-slot:action>
                <div class="flex gap-2">
                    <select x-model="$store.travel.filters.type" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                        <option value="" class="bg-white dark:bg-gray-dark" x-text="$t('bookings.allTypes')"></option>
                        <template x-for="tp in ['pacote','voo','hotel']" :key="tp">
                            <option :value="tp" class="bg-white dark:bg-gray-dark" x-text="$t('bookingTypes.' + tp)"></option>
                        </template>
                    </select>
                    <select x-model="$store.travel.filters.status" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                        <option value="" class="bg-white dark:bg-gray-dark" x-text="$t('bookings.allStatuses')"></option>
                        <template x-for="st in ['confirmada','pendente','concluida','cancelada']" :key="st">
                            <option :value="st" class="bg-white dark:bg-gray-dark" x-text="$t('bookingStatuses.' + st)"></option>
                        </template>
                    </select>
                </div>
            </x-slot:action>
        </x-app.page-header>

        {{-- Search --}}
        <div class="mb-4">
            <div class="relative max-w-sm">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input type="text" x-model="$store.travel.filters.query" @input="page = 1" :placeholder="$t('appNav.searchPlaceholder')"
                    class="h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body focus-ring" />
            </div>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-5 py-3" x-text="$t('bookings.code')"></th>
                            <th class="px-5 py-3" x-text="$t('bookings.type')"></th>
                            <th class="px-5 py-3" x-text="$t('bookings.client')"></th>
                            <th class="px-5 py-3" x-text="$t('bookings.dates')"></th>
                            <th class="px-5 py-3" x-text="$t('bookings.total')"></th>
                            <th class="px-5 py-3" x-text="$t('bookings.status')"></th>
                            <th class="px-5 py-3 text-right" x-text="$t('bookings.actions')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="b in paged.items" :key="b.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3 font-medium text-heading" x-text="b.code"></td>
                                <td class="px-5 py-3"><x-travel.type-pill type="b.type" /></td>
                                <td class="px-5 py-3">
                                    <p class="font-medium text-heading" x-text="($store.travel.clientById(b.clientId) || {}).name"></p>
                                    <p class="text-xs text-muted" x-text="($store.travel.destinationBySlug(b.destinationSlug) || {}).city"></p>
                                </td>
                                <td class="px-5 py-3 text-muted">
                                    <span x-text="$date(b.startDate)"></span> — <span x-text="$date(b.endDate)"></span>
                                </td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$currency(b.total)"></td>
                                <td class="px-5 py-3"><x-travel.status-pill status="b.status" /></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = b"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-2.5 text-xs font-medium text-body transition hover:border-brand-300">
                                        <span x-html="tvIcon('eye', 14)"></span> <span x-text="$t('bookings.view')"></span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="paged.items.length === 0">
                            <tr><td colspan="7" class="px-5 py-12 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="paged.pageCount > 1">
                <span class="text-muted" x-text="$t('common.results', { count: paged.total })"></span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="paged.page <= 1"
                        class="flex h-8 items-center rounded-lg border border-themed px-3 text-xs font-medium text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                    <span class="text-muted" x-text="`${paged.page} / ${paged.pageCount}`"></span>
                    <button type="button" @click="page = Math.min(paged.pageCount, page + 1)" :disabled="paged.page >= paged.pageCount"
                        class="flex h-8 items-center rounded-lg border border-themed px-3 text-xs font-medium text-body disabled:opacity-40" x-text="$t('common.next')"></button>
                </div>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-50" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null"></div>
            <aside x-show="selected" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-lg">
                <template x-if="selected">
                    <div class="flex h-full flex-col">
                        <div class="flex items-center justify-between border-b border-themed px-5 py-4">
                            <h2 class="text-base font-semibold text-heading" x-text="selected.code"></h2>
                            <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="flex-1 space-y-5 overflow-y-auto p-5">
                            <div class="flex items-center gap-3">
                                <x-travel.type-pill type="selected.type" />
                                <x-travel.status-pill status="selected.status" />
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-heading" x-text="selected.title"></h3>
                                <p class="text-sm text-muted" x-text="($store.travel.destinationBySlug(selected.destinationSlug) || {}).city"></p>
                            </div>
                            <dl class="space-y-2.5 text-sm">
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('bookings.client')"></dt><dd class="text-heading" x-text="($store.travel.clientById(selected.clientId) || {}).name"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('voucher.start')"></dt><dd class="text-heading" x-text="$date(selected.startDate)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('voucher.end')"></dt><dd class="text-heading" x-text="$date(selected.endDate)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('bookings.travelers')"></dt><dd class="text-heading" x-text="selected.travelers"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('bookings.total')"></dt><dd class="font-semibold text-heading" x-text="$currency(selected.total)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('bookings.paid')"></dt><dd class="text-heading" x-text="$currency(selected.paid)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('bookings.balance')"></dt><dd class="text-heading" x-text="$currency(Math.max(0, selected.total - selected.paid))"></dd></div>
                            </dl>
                            <div>
                                <p class="mb-2 text-sm font-medium text-muted" x-text="$t('bookings.changeStatus')"></p>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="st in ['confirmada','pendente','concluida','cancelada']" :key="st">
                                        <button type="button" @click="changeStatus(st)"
                                            class="rounded-lg border px-3 py-1.5 text-xs font-medium transition"
                                            :class="selected.status === st ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'border-themed text-body hover:border-brand-300'"
                                            x-text="$t('bookingStatuses.' + st)"></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function bookingsPage() {
                return {
                    page: 1,
                    selected: null,
                    get filtered() { return tvHelpers.filterBookings($store.travel.bookings, $store.travel.clients, $store.travel.filters); },
                    get paged() { return tvHelpers.paginate(this.filtered, this.page, 10); },
                    changeStatus(status) {
                        $store.travel.setBookingStatus(this.selected.id, status);
                        this.selected = { ...this.selected, status };
                        $store.ui.notifySuccess(this.$t('bookings.statusUpdated'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
