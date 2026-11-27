<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data>
        {{-- Hero --}}
        <section class="relative overflow-hidden border-b border-themed">
            <div class="absolute inset-0 -z-10">
                <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=1600&h=600&fit=crop&q=70&auto=format" alt="" class="h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-b from-gray-950/70 to-gray-950/60"></div>
            </div>
            <div class="mx-auto max-w-3xl px-4 py-20 text-center text-white sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold sm:text-4xl" x-text="$t('about.title')"></h1>
                <p class="mx-auto mt-4 max-w-xl text-white/85" x-text="$t('about.subtitle')"></p>
            </div>
        </section>

        {{-- Mission --}}
        <section class="mx-auto max-w-4xl px-4 py-14 text-center sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
            <p class="mx-auto mt-3 max-w-2xl text-body" x-text="$t('about.missionText')"></p>
        </section>

        {{-- Values --}}
        <section class="border-y border-themed surface-card">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
                <h2 class="mb-8 text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @php($values = [
                        ['icon' => 'shield-check', 'k' => 'trust'],
                        ['icon' => 'heart', 'k' => 'care'],
                        ['icon' => 'sparkles', 'k' => 'passion'],
                    ])
                    @foreach ($values as $v)
                        <div class="surface-card rounded-2xl border p-6 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon :name="$v['icon']" :size="22" />
                            </span>
                            <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('about.values.{{ $v['k'] }}')"></h3>
                            <p class="mt-1 text-sm text-muted" x-text="$t('about.values.{{ $v['k'] }}Text')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
            <h2 class="mb-8 text-center text-2xl font-bold text-heading" x-text="$t('about.statsTitle')"></h2>
            <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                @php($stats = [
                    ['value' => '10+', 'key' => 'home.stats.destinations'],
                    ['value' => '25k', 'key' => 'home.stats.travelers'],
                    ['value' => '4.8', 'key' => 'home.stats.rating'],
                    ['value' => '24h', 'key' => 'home.stats.support'],
                ])
                @foreach ($stats as $s)
                    <div class="text-center">
                        <p class="text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $s['value'] }}</p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('{{ $s['key'] }}')"></p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layout.public>
