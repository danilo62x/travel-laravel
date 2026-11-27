@props([
    'variant' => 'hero',  {{-- 'hero' | 'bar' --}}
])
{{-- Mirrors SearchWidget.tsx, bound to the tv-search Alpine store. --}}
@php($tabs = [
    ['type' => 'pacote', 'icon' => 'luggage', 'key' => 'search.tabs.packages'],
    ['type' => 'voo', 'icon' => 'plane', 'key' => 'search.tabs.flights'],
    ['type' => 'hotel', 'icon' => 'hotel', 'key' => 'search.tabs.hotels'],
])
<div x-data="{
        get today() { return tvHelpers.todayISO(); },
        handleIda(v) { const vo = v >= $store.search.volta ? tvHelpers.addDays(v, 7) : $store.search.volta; $store.search.setDates(v, vo); },
        handleVolta(v) { if (v > $store.search.ida) $store.search.setDates($store.search.ida, v); },
        submit() { window.location.href = '{{ route('search') }}'; },
    }"
    class="surface-card rounded-2xl border shadow-theme-lg {{ $variant === 'hero' ? 'p-4 sm:p-5' : 'p-4' }}">
    <div class="mb-4 flex gap-1 overflow-x-auto no-scrollbar">
        @foreach ($tabs as $tb)
            <button type="button" @click="$store.search.setTab('{{ $tb['type'] }}')"
                class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition"
                :class="$store.search.tab === '{{ $tb['type'] }}' ? 'bg-brand-500 text-white' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                <x-icon name="{{ $tb['icon'] }}" :size="16" />
                <span x-text="$t('{{ $tb['key'] }}')"></span>
            </button>
        @endforeach
    </div>

    <div class="grid gap-3 lg:grid-cols-[2fr_1fr_1fr_auto_auto] lg:items-end">
        <label class="block">
            <span class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                <x-icon name="map-pin" :size="14" /> <span x-text="$t('search.destination')"></span>
            </span>
            <select x-model="$store.search.destino" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                <option value="" class="bg-white dark:bg-gray-dark" x-text="$t('search.anyDestination')"></option>
                <template x-for="d in $store.travel.destinations" :key="d.slug">
                    <option :value="d.slug" class="bg-white dark:bg-gray-dark" x-text="`${d.city}, ${d.country}`"></option>
                </template>
            </select>
        </label>
        <label class="block">
            <span class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                <x-icon name="calendar" :size="14" /> <span x-text="$t('search.depart')"></span>
            </span>
            <input type="date" :min="today" :value="$store.search.ida" @input="handleIda($event.target.value)"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
        </label>
        <label class="block">
            <span class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                <x-icon name="calendar" :size="14" /> <span x-text="$t('search.return')"></span>
            </span>
            <input type="date" :min="$store.search.ida" :value="$store.search.volta" @input="handleVolta($event.target.value)"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
        </label>
        <label class="block">
            <span class="mb-1.5 flex items-center gap-1.5 text-xs font-medium text-muted">
                <x-icon name="users" :size="14" /> <span x-text="$t('search.travelers')"></span>
            </span>
            <select x-model.number="$store.search.viajantes" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                <template x-for="g in [1,2,3,4,5,6]" :key="g">
                    <option :value="g" class="bg-white dark:bg-gray-dark" x-text="$t('search.travelerCount', { count: g })"></option>
                </template>
            </select>
        </label>
        <button type="button" @click="submit()"
            class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="search" :size="16" /> <span x-text="$t('search.cta')"></span>
        </button>
    </div>
</div>
