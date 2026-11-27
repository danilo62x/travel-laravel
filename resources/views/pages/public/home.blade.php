<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- ── Hero with search widget ──────────────────────────────────────── --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&h=900&fit=crop&q=70&auto=format" alt="" class="h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-gray-950/70 via-gray-950/50 to-gray-950/70"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 pt-16 pb-24 sm:px-6 lg:px-8 lg:pt-24">
            <div class="max-w-2xl text-white">
                <h1 class="text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mt-4 text-base text-white/85 sm:text-lg" x-text="$t('home.heroSubtitle')"></p>
            </div>
            <div class="mt-8">
                <x-travel.search-widget variant="hero" />
            </div>
        </div>
    </section>

    {{-- ── Stats strip ──────────────────────────────────────────────────── --}}
    <section class="border-b border-themed surface-card">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 md:grid-cols-4 lg:px-8" x-data>
            @php($stats = [
                ['icon' => 'globe', 'value' => '10+', 'key' => 'home.stats.destinations'],
                ['icon' => 'users', 'value' => '25k', 'key' => 'home.stats.travelers'],
                ['icon' => 'star', 'value' => '4.8', 'key' => 'home.stats.rating'],
                ['icon' => 'message-circle', 'value' => '24h', 'key' => 'home.stats.support'],
            ])
            @foreach ($stats as $s)
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon :name="$s['icon']" :size="20" />
                    </span>
                    <div>
                        <p class="text-xl font-bold text-heading">{{ $s['value'] }}</p>
                        <p class="text-xs text-muted" x-text="$t('{{ $s['key'] }}')"></p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ── Featured destinations ────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ get items() { return $store.travel.destinations.filter(d => d.featured).slice(0, 6); } }">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold text-heading" x-text="$t('home.featuredDestinations')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('home.featuredDestinationsSub')"></p>
            </div>
            <a href="{{ route('destinations') }}" class="hidden text-sm font-medium text-brand-600 hover:text-brand-700 sm:block" x-text="$t('common.viewAll')"></a>
        </div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="d in items" :key="d.slug">
                <x-travel.destination-card />
            </template>
        </div>
    </section>

    {{-- ── Popular packages ─────────────────────────────────────────────── --}}
    <section class="border-y border-themed surface-card">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ get items() { return $store.travel.packages.filter(p => p.featured).slice(0, 6); } }">
            <div class="mb-8 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-heading" x-text="$t('home.popularPackages')"></h2>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.popularPackagesSub')"></p>
                </div>
                <a href="{{ route('packages') }}" class="hidden text-sm font-medium text-brand-600 hover:text-brand-700 sm:block" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="p in items" :key="p.slug">
                    <x-travel.package-card />
                </template>
            </div>
        </div>
    </section>

    {{-- ── Offers ───────────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ get items() { return $store.travel.packages.filter(p => p.oldPrice > p.price).slice(0, 3); } }">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-heading" x-text="$t('home.offers')"></h2>
            <p class="mt-1 text-sm text-muted" x-text="$t('home.offersSub')"></p>
        </div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="p in items" :key="p.slug">
                <x-travel.package-card />
            </template>
        </div>
    </section>

    {{-- ── Testimonials ─────────────────────────────────────────────────── --}}
    <section class="border-t border-themed surface-card">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ items: ['t1', 't2', 't3'] }">
            <h2 class="mb-8 text-center text-2xl font-bold text-heading" x-text="$t('home.testimonials')"></h2>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <template x-for="t in items" :key="t">
                    <div class="surface-card rounded-2xl border p-6">
                        <div class="flex gap-0.5 text-warning-400">
                            <template x-for="i in 5" :key="i"><span x-html="tvIcon('star', 16)"></span></template>
                        </div>
                        <p class="mt-4 text-sm text-body" x-text="'“' + $t('testimonials.' + t) + '”'"></p>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- ── CTA ──────────────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-brand-500 px-6 py-12 text-center text-white sm:px-12">
            <h2 class="text-2xl font-bold sm:text-3xl" x-text="$t('home.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-white/85" x-text="$t('home.ctaSubtitle')"></p>
            <a href="{{ route('register') }}"
                class="mt-6 inline-flex h-11 items-center justify-center rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-white/90"
                x-text="$t('home.ctaButton')"></a>
        </div>
    </section>
</x-layout.public>
