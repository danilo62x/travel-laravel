<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data>
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('packages.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('packages.subtitle')"></p>
        </div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="p in $store.travel.packages" :key="p.slug">
                <x-travel.package-card />
            </template>
        </div>
    </div>
</x-layout.public>
