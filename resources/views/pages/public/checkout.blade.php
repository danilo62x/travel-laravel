<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="checkoutPage()" x-init="init()">
        {{-- ── Empty state ──────────────────────────────────────────────── --}}
        <template x-if="!$store.booking.type && !confirmed">
            <div class="mx-auto max-w-3xl px-4 py-20">
                <x-travel.empty-state icon="ticket" titleKey="checkout.empty">
                    <x-slot:action>
                        <a href="{{ route('search') }}" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white" x-text="$t('checkout.startSearch')"></a>
                    </x-slot:action>
                </x-travel.empty-state>
            </div>
        </template>

        {{-- ── Confirmation + voucher ───────────────────────────────────── --}}
        <template x-if="confirmed">
            <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15">
                        <x-icon name="check-circle" :size="32" />
                    </span>
                    <h1 class="mt-5 text-2xl font-bold text-heading" x-text="$t('checkout.confirmedTitle')"></h1>
                    <p class="mt-2 text-sm text-muted" x-text="$t('checkout.confirmedSubtitle')"></p>
                </div>
                <div class="mt-8">
                    <x-travel.voucher-view booking="confirmed.booking" travelerNames="confirmed.names" />
                </div>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('my-trips') }}" class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('checkout.viewTrips')"></a>
                    <a href="{{ route('home') }}" class="flex h-11 items-center justify-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('checkout.backHome')"></a>
                </div>
            </div>
        </template>

        {{-- ── Checkout form ────────────────────────────────────────────── --}}
        <template x-if="$store.booking.type && !confirmed">
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-bold text-heading" x-text="$t('checkout.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('checkout.subtitle')"></p>

                <form @submit.prevent="submit()" class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">
                    <div class="space-y-8">
                        {{-- Travelers --}}
                        <section class="surface-card rounded-2xl border p-6">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('checkout.travelersData')"></h2>
                            <div class="mt-5 space-y-6">
                                <template x-for="i in $store.booking.travelers" :key="i">
                                    <div>
                                        <p class="mb-3 text-sm font-medium text-muted" x-text="$t('checkout.traveler', { n: i })"></p>
                                        <div class="grid gap-4 sm:grid-cols-2">
                                            <label class="block">
                                                <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('checkout.fullName')"></span>
                                                <input type="text" required x-model="travelerNames[i-1]" placeholder="Marina Alves"
                                                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                                            </label>
                                            <label class="block">
                                                <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('checkout.document')"></span>
                                                <input type="text" required x-model="travelerDocs[i-1]" placeholder="000.000.000-00"
                                                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                                            </label>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </section>

                        {{-- Payment --}}
                        <section class="surface-card rounded-2xl border p-6">
                            <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                <x-icon name="credit-card" :size="18" /> <span x-text="$t('checkout.payment')"></span>
                            </h2>
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                <label class="block sm:col-span-2">
                                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('checkout.cardName')"></span>
                                    <input type="text" required x-model="card.name" placeholder="MARINA ALVES" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                                </label>
                                <label class="block sm:col-span-2">
                                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('checkout.cardNumber')"></span>
                                    <input type="text" required inputmode="numeric" minlength="12" x-model="card.number" placeholder="0000 0000 0000 0000" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('checkout.cardExpiry')"></span>
                                    <input type="text" required x-model="card.expiry" placeholder="MM/AA" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('checkout.cardCvv')"></span>
                                    <input type="text" required inputmode="numeric" minlength="3" maxlength="4" x-model="card.cvv" placeholder="123" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                                </label>
                            </div>
                        </section>
                    </div>

                    {{-- Summary --}}
                    <aside class="lg:sticky lg:top-24 lg:self-start">
                        <div class="surface-card rounded-2xl border p-6 shadow-theme-md" x-data="{ get dest() { return $store.travel.destinationBySlug($store.booking.destinationSlug); } }">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('checkout.summary')"></h2>
                            <div class="mt-4 flex items-start gap-3 border-b border-themed pb-4">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <span x-html="tvIcon(tvHelpers.typeIcon($store.booking.type), 20)"></span>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-heading" x-text="$store.booking.title"></p>
                                    <p class="text-xs text-muted" x-show="dest" x-text="dest ? `${dest.city}, ${dest.country}` : ''"></p>
                                    <div class="mt-1"><x-travel.type-pill type="$store.booking.type" /></div>
                                </div>
                            </div>
                            <dl class="mt-4 space-y-2.5 text-sm">
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('voucher.start')"></dt><dd class="text-heading" x-text="$date($store.booking.startDate)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('voucher.end')"></dt><dd class="text-heading" x-text="$date($store.booking.endDate)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('checkout.unitPrice')"></dt><dd class="text-heading" x-text="$currency($store.booking.unitPrice)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('checkout.travelers')"></dt><dd class="text-heading" x-text="$store.booking.travelers"></dd></div>
                            </dl>
                            <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                                <span class="text-sm font-medium text-muted" x-text="$t('checkout.total')"></span>
                                <span class="text-xl font-bold text-brand-600 dark:text-brand-400" x-text="$currency($store.booking.total)"></span>
                            </div>
                            <button type="submit" :disabled="submitting"
                                class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:opacity-60">
                                <template x-if="submitting"><span x-text="$t('checkout.processing')"></span></template>
                                <template x-if="!submitting"><span class="flex items-center gap-2"><x-icon name="lock" :size="16" /> <span x-text="$t('checkout.confirm')"></span></span></template>
                            </button>
                        </div>
                    </aside>
                </form>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function checkoutPage() {
                return {
                    confirmed: null,
                    submitting: false,
                    travelerNames: [],
                    travelerDocs: [],
                    card: { name: '', number: '', expiry: '', cvv: '' },
                    init() {},
                    submit() {
                        this.submitting = true;
                        const d = $store.booking;
                        const names = [];
                        for (let i = 0; i < d.travelers; i++) names.push(this.travelerNames[i] || '');
                        const booking = $store.travel.addBooking({
                            type: d.type, clientId: 1, refSlug: d.refSlug, title: d.title,
                            destinationSlug: d.destinationSlug, startDate: d.startDate, endDate: d.endDate,
                            travelers: d.travelers, status: 'confirmada', total: d.total, paid: d.total,
                        });
                        d.confirm(booking.code);
                        $store.ui.notifySuccess($t('checkout.success'));
                        this.confirmed = { booking, names };
                        d.reset();
                        this.submitting = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
