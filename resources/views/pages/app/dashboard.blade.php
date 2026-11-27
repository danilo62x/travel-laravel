<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
        <p class="mt-1 text-sm text-muted" x-data x-text="$t('dashboard.welcome', { name: ($store.auth.user?.name || '').split(' ')[0] })"></p>
    </div>

    <div x-data="dashboardPage()">
        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-travel.kpi-card icon="ticket" accent="brand" labelKey="dashboard.kpis.bookings" value="m.bookings" hint="$t('dashboard.kpis.bookingsHint')" trend="up" trendValue="8%" />
            <x-travel.kpi-card icon="dollar" accent="success" labelKey="dashboard.kpis.revenue" value="$currency(m.revenue)" hint="$t('dashboard.kpis.revenueHint')" trend="up" trendValue="12%" />
            <x-travel.kpi-card icon="trending-up" accent="info" labelKey="dashboard.kpis.avgTicket" value="$currency(m.avgTicket)" />
            <x-travel.kpi-card icon="globe" accent="warning" labelKey="dashboard.kpis.destinations" value="m.destinations" hint="$t('dashboard.kpis.pending') + ': ' + $currency(m.pending)" />
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.revenueTitle')"></h3>
                <div class="mt-4" x-ref="area"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.typeTitle')"></h3>
                <div class="mt-4" x-ref="donut"></div>
            </div>
        </div>

        {{-- Popular destinations + recent bookings --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.popularTitle')"></h3>
                    <a href="{{ route('destinations') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <ul class="mt-4 space-y-4">
                    <template x-for="p in popular" :key="p.slug">
                        <li>
                            <div class="flex items-center justify-between text-sm">
                                <span class="flex items-center gap-1.5 font-medium text-body">
                                    <span class="text-brand-500" x-html="tvIcon('map-pin', 14)"></span>
                                    <span x-text="($store.travel.destinationBySlug(p.slug) || {}).city || p.slug"></span>
                                </span>
                                <span class="text-muted" x-text="p.bookings"></span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full bg-brand-500" :style="`width: ${(p.bookings / maxPopular) * 100}%`"></div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentTitle')"></h3>
                    <a href="{{ route('app.bookings') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.viewBookings')"></a>
                </div>
                <template x-if="recent.length === 0">
                    <p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noBookings')"></p>
                </template>
                <ul class="mt-4 divide-y divide-themed" x-show="recent.length > 0">
                    <template x-for="b in recent" :key="b.id">
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <span x-html="tvIcon(tvHelpers.typeIcon(b.type), 16)"></span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="($store.travel.clientById(b.clientId) || {}).name"></p>
                                <p class="truncate text-xs text-muted" x-text="(($store.travel.destinationBySlug(b.destinationSlug) || {}).city || b.destinationSlug) + ' · ' + b.code"></p>
                            </div>
                            <span class="hidden sm:block"><x-travel.type-pill type="b.type" /></span>
                            <x-travel.status-pill status="b.status" />
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    areaChart: null,
                    donutChart: null,
                    get m() { return tvHelpers.computeMetrics($store.travel.bookings); },
                    get popular() { return tvHelpers.popularDestinations($store.travel.bookings, 5); },
                    get recent() { return tvHelpers.recentBookings($store.travel.bookings, 6); },
                    get maxPopular() { return Math.max(1, ...this.popular.map(p => p.bookings)); },
                    init() {
                        this.$nextTick(() => { this.renderArea(); this.renderDonut(); });
                        this.$watch('$store.ui.darkMode', () => this.rebuild());
                        this.$watch('$store.ui.lang', () => this.rebuild());
                    },
                    rebuild() {
                        if (this.areaChart) { this.areaChart.destroy(); this.areaChart = null; }
                        if (this.donutChart) { this.donutChart.destroy(); this.donutChart = null; }
                        this.renderArea(); this.renderDonut();
                    },
                    renderArea() {
                        const base = tvChart.base();
                        const series = tvHelpers.revenueSeries(window.TV.revenueSeries);
                        this.areaChart = new ApexCharts(this.$refs.area, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 320, stacked: false },
                            colors: ['#465fff', '#12b76a'],
                            series: [
                                { name: this.$t('dashboard.bookingsLabel'), data: series.map(s => s.bookings) },
                                { name: this.$t('dashboard.revenueLabel'), data: series.map(s => s.revenue) },
                            ],
                            xaxis: { categories: series.map(s => s.label) },
                            yaxis: [
                                { title: { text: this.$t('dashboard.bookingsLabel') }, labels: { formatter: v => `${Math.round(v)}` } },
                                { opposite: true, title: { text: this.$t('dashboard.revenueLabel') }, labels: { formatter: v => tvHelpers.formatCompact(v) } },
                            ],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, position: 'top' },
                        });
                        this.areaChart.render();
                    },
                    renderDonut() {
                        const base = tvChart.base();
                        const types = tvHelpers.TYPES;
                        const counts = tvHelpers.byType($store.travel.bookings);
                        this.donutChart = new ApexCharts(this.$refs.donut, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            colors: ['#465fff', '#12b76a', '#f79009'],
                            series: types.map(c => counts[c]),
                            labels: types.map(c => this.$t('bookingTypes.' + c)),
                            legend: { ...base.legend, position: 'bottom' },
                            dataLabels: { enabled: true },
                            stroke: { width: 0 },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                        });
                        this.donutChart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
