<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{ region: 'all', get items() { return this.region === 'all' ? $store.travel.destinations : $store.travel.destinations.filter(d => d.region === this.region); } }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('destinations.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('destinations.subtitle')"></p>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            <template x-for="r in ['all','nacional','americas','europa','asia']" :key="r">
                <button type="button" @click="region = r"
                    class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition"
                    :class="region === r ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                    x-text="$t('destinations.regions.' + r)"></button>
            </template>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="d in items" :key="d.slug">
                <x-travel.destination-card />
            </template>
        </div>
    </div>
</x-layout.public>
