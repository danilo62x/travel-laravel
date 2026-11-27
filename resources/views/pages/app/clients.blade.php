<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="clientsPage()">
        <x-app.page-header title="clients.title" subtitle="clients.subtitle" />

        <div class="mb-4">
            <div class="relative max-w-sm">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="16" /></span>
                <input type="text" x-model="query" :placeholder="$t('appNav.searchPlaceholder')"
                    class="h-10 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body focus-ring" />
            </div>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-5 py-3" x-text="$t('clients.name')"></th>
                            <th class="px-5 py-3" x-text="$t('clients.contact')"></th>
                            <th class="px-5 py-3" x-text="$t('clients.country')"></th>
                            <th class="px-5 py-3" x-text="$t('clients.tier')"></th>
                            <th class="px-5 py-3" x-text="$t('clients.trips')"></th>
                            <th class="px-5 py-3 text-right" x-text="$t('clients.actions')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="c in filtered" :key="c.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-xs font-semibold text-white" x-text="tvHelpers.initials(c.name)"></span>
                                        <span class="font-medium text-heading" x-text="c.name"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted">
                                    <p x-text="c.email"></p>
                                    <p class="text-xs" x-text="c.phone"></p>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="c.country"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="{
                                            'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': tvHelpers.tierColor(c.tier) === 'success',
                                            'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': tvHelpers.tierColor(c.tier) === 'warning',
                                            'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300': tvHelpers.tierColor(c.tier) === 'gray',
                                        }" x-text="$t('tiers.' + c.tier)"></span>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="c.trips"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = c"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-2.5 text-xs font-medium text-body transition hover:border-brand-300">
                                        <span x-html="tvIcon('eye', 14)"></span> <span x-text="$t('clients.view')"></span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Client profile drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-50" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null"></div>
            <aside x-show="selected" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-lg">
                <template x-if="selected">
                    <div class="flex h-full flex-col">
                        <div class="flex items-center justify-between border-b border-themed px-5 py-4">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('clients.profile')"></h2>
                            <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="flex-1 space-y-6 overflow-y-auto p-5">
                            <div class="flex items-center gap-4">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-lg font-semibold text-white" x-text="tvHelpers.initials(selected.name)"></span>
                                <div>
                                    <p class="text-lg font-bold text-heading" x-text="selected.name"></p>
                                    <p class="text-sm text-muted" x-text="selected.email"></p>
                                </div>
                            </div>
                            <dl class="space-y-2.5 text-sm">
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('clients.country')"></dt><dd class="text-heading" x-text="selected.country"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('clients.tier')"></dt><dd class="text-heading" x-text="$t('tiers.' + selected.tier)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('clients.trips')"></dt><dd class="text-heading" x-text="selected.trips"></dd></div>
                            </dl>
                            <div x-show="selected.notes">
                                <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-muted" x-text="$t('clients.notes')"></p>
                                <p class="text-sm text-body" x-text="selected.notes"></p>
                            </div>
                            <div>
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-muted" x-text="$t('clients.tripsHistory')"></p>
                                <template x-if="clientTrips.length === 0">
                                    <p class="text-sm text-muted" x-text="$t('clients.noTrips')"></p>
                                </template>
                                <ul class="space-y-3">
                                    <template x-for="b in clientTrips" :key="b.id">
                                        <li class="flex items-center gap-3 rounded-lg border border-themed p-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                                <span x-html="tvIcon(tvHelpers.typeIcon(b.type), 16)"></span>
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-medium text-heading" x-text="b.title"></p>
                                                <p class="text-xs text-muted" x-text="$date(b.startDate)"></p>
                                            </div>
                                            <x-travel.status-pill status="b.status" />
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </template>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function clientsPage() {
                return {
                    query: '',
                    selected: null,
                    get filtered() {
                        const q = this.query.trim().toLowerCase();
                        if (!q) return $store.travel.clients;
                        return $store.travel.clients.filter(c => c.name.toLowerCase().includes(q) || c.email.toLowerCase().includes(q) || c.country.toLowerCase().includes(q));
                    },
                    get clientTrips() { return this.selected ? tvHelpers.bookingsForClient($store.travel.bookings, this.selected.id) : []; },
                };
            }
        </script>
    @endpush
</x-layout.app>
