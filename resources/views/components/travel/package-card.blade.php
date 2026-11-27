{{-- Renders a package `p` from the surrounding x-for scope (mirrors PackageCard.tsx). --}}
<a :href="`{{ url('/pacotes') }}/${p.slug}`"
    class="group surface-card flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-lg"
    x-data="{ get dest() { return $store.travel.destinationBySlug(p.destinationSlug); }, get hasOffer() { return p.oldPrice > p.price; } }">
    <div class="relative aspect-[16/10] overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img :src="tvHelpers.photoUrl(p.slug, 1, 640, 400)" :alt="p.title" loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <template x-if="hasOffer">
            <span class="absolute left-3 top-3 rounded-full bg-error-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('packages.offer')"></span>
        </template>
        <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-gray-950/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur">
            <span x-html="tvIcon('calendar', 12)"></span>
            <span x-text="$t('packages.durationShort', { days: p.durationDays, nights: p.durationNights })"></span>
        </span>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <p class="flex items-center gap-1 text-xs text-muted">
            <span x-html="tvIcon('map-pin', 13)"></span>
            <span x-text="dest ? `${dest.city}, ${dest.country}` : p.destinationSlug"></span>
        </p>
        <h3 class="mt-1 text-base font-semibold text-heading" x-text="p.title"></h3>
        <div class="mt-2">
            <x-travel.rating-stars value="p.rating" reviews="p.reviews" />
        </div>
        <div class="mt-auto flex items-end justify-between pt-4">
            <div>
                <template x-if="hasOffer">
                    <span class="block text-xs text-muted line-through" x-text="$currency(p.oldPrice)"></span>
                </template>
                <span class="text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(p.price)"></span>
                <span class="ml-1 text-xs text-muted" x-text="$t('packages.perPerson')"></span>
            </div>
            <span class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 transition-[gap] group-hover:gap-2">
                <span x-text="$t('packages.view')"></span> <span x-html="tvIcon('arrow-right', 15)"></span>
            </span>
        </div>
    </div>
</a>
