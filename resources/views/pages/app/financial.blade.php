<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="financialPage()">
        <x-app.page-header title="financial.title" subtitle="financial.subtitle" />

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-travel.kpi-card icon="dollar" accent="brand" labelKey="financial.revenue" value="$currency(m.revenue)" />
            <x-travel.kpi-card icon="check-circle" accent="success" labelKey="financial.received" value="$currency(received)" />
            <x-travel.kpi-card icon="clock" accent="warning" labelKey="financial.pending" value="$currency(m.pending)" />
            <x-travel.kpi-card icon="trending-up" accent="info" labelKey="financial.commission" value="$currency(Math.round(m.revenue * 0.1))" />
        </div>

        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            {{-- Revenue by type --}}
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('financial.byTypeTitle')"></h3>
                <div class="mt-4" x-ref="donut"></div>
            </div>

            {{-- Recent payments --}}
            <div class="surface-card overflow-hidden rounded-2xl border xl:col-span-2">
                <div class="border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('financial.paymentsTitle')"></h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-themed text-xs uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3" x-text="$t('financial.client')"></th>
                                <th class="px-5 py-3" x-text="$t('financial.booking')"></th>
                                <th class="px-5 py-3" x-text="$t('financial.amount')"></th>
                                <th class="px-5 py-3" x-text="$t('financial.status')"></th>
                                <th class="px-5 py-3" x-text="$t('financial.date')"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-themed">
                            <template x-for="b in payments" :key="b.id">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                    <td class="px-5 py-3 font-medium text-heading" x-text="($store.travel.clientById(b.clientId) || {}).name"></td>
                                    <td class="px-5 py-3 text-muted" x-text="b.code"></td>
                                    <td class="px-5 py-3 font-medium text-heading" x-text="$currency(b.paid)"></td>
                                    <td class="px-5 py-3"><x-travel.status-pill status="b.status" /></td>
                                    <td class="px-5 py-3 text-muted" x-text="$date(b.createdAt)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function financialPage() {
                return {
                    donutChart: null,
                    get m() { return tvHelpers.computeMetrics($store.travel.bookings); },
                    get received() { return tvHelpers.received($store.travel.bookings); },
                    get payments() { return tvHelpers.recentBookings($store.travel.bookings.filter(b => b.paid > 0), 10); },
                    init() {
                        this.$nextTick(() => this.renderDonut());
                        this.$watch('$store.ui.darkMode', () => this.rebuild());
                        this.$watch('$store.ui.lang', () => this.rebuild());
                    },
                    rebuild() { if (this.donutChart) { this.donutChart.destroy(); this.donutChart = null; } this.renderDonut(); },
                    revByType() {
                        const out = { pacote: 0, voo: 0, hotel: 0 };
                        for (const b of $store.travel.bookings) { if (b.status === 'cancelada') continue; out[b.type] += b.total; }
                        return out;
                    },
                    renderDonut() {
                        const base = tvChart.base();
                        const types = tvHelpers.TYPES;
                        const rev = this.revByType();
                        this.donutChart = new ApexCharts(this.$refs.donut, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            colors: ['#465fff', '#12b76a', '#f79009'],
                            series: types.map(c => rev[c]),
                            labels: types.map(c => this.$t('bookingTypes.' + c)),
                            legend: { ...base.legend, position: 'bottom' },
                            dataLabels: { enabled: true },
                            stroke: { width: 0 },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            tooltip: { ...base.tooltip, y: { formatter: v => tvHelpers.formatCurrency(v) } },
                        });
                        this.donutChart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
