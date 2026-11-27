{{-- Renders a hotel `h` from the surrounding x-for scope (mirrors HotelResultCard.tsx). --}}
<div class="surface-card flex flex-col overflow-hidden rounded-2xl border sm:flex-row"
    x-data="{ get dest() { return $store.travel.destinationBySlug(h.destinationSlug); } }">
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-gray-100 dark:bg-gray-800 sm:aspect-auto sm:w-64 sm:shrink-0">
        <img :src="tvHelpers.photoUrl(h.slug, 1, 500, 350)" :alt="h.name" loading="lazy" class="h-full w-full object-cover" />
    </div>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <span class="inline-flex text-warning-400">
                    <template x-for="i in h.stars" :key="i"><span x-html="tvIcon('star', 13)"></span></template>
                </span>
                <h3 class="mt-1 text-base font-semibold text-heading" x-text="h.name"></h3>
                <p class="flex items-center gap-1 text-xs text-muted">
                    <span x-html="tvIcon('map-pin', 13)"></span>
                    <span x-text="dest ? `${dest.city}, ${dest.country}` : h.destinationSlug"></span>
                </p>
            </div>
            <x-travel.rating-stars value="h.rating" reviews="h.reviews" :show-value="false" :size="13" />
        </div>

        <div class="mt-3 flex flex-wrap gap-2">
            <template x-for="a in h.amenities.slice(0, 5)" :key="a">
                <span class="inline-flex items-center gap-1 rounded-lg bg-gray-50 px-2 py-1 text-xs text-muted dark:bg-gray-800">
                    <span x-html="tvIcon(tvHelpers.amenityIcon(a), 12)"></span> <span x-text="$t('hotelAmenities.' + a)"></span>
                </span>
            </template>
        </div>

        <div class="mt-auto flex items-end justify-between pt-4">
            <div>
                <span class="text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(h.nightly)"></span>
                <span class="ml-1 text-xs text-muted" x-text="$t('hotels.perNight')"></span>
            </div>
            <button type="button" @click="selectHotel(h)"
                class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('hotels.select')"></button>
        </div>
    </div>
</div>
