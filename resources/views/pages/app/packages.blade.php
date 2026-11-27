<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="packagesAdmin()">
        <x-app.page-header title="packagesAdmin.title" subtitle="packagesAdmin.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('packagesAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-5 py-3" x-text="$t('packagesAdmin.name')"></th>
                            <th class="px-5 py-3" x-text="$t('packagesAdmin.destination')"></th>
                            <th class="px-5 py-3" x-text="$t('packagesAdmin.duration')"></th>
                            <th class="px-5 py-3" x-text="$t('packagesAdmin.price')"></th>
                            <th class="px-5 py-3" x-text="$t('packagesAdmin.rating')"></th>
                            <th class="px-5 py-3 text-right" x-text="$t('packagesAdmin.actions')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="p in $store.travel.packages" :key="p.slug">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="tvHelpers.photoUrl(p.slug, 1, 80, 80)" class="h-10 w-10 rounded-lg object-cover" :alt="p.title" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="p.title"></p>
                                            <template x-if="p.oldPrice > p.price">
                                                <span class="text-xs font-medium text-error-500" x-text="$t('packages.offer')"></span>
                                            </template>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="($store.travel.destinationBySlug(p.destinationSlug) || {}).city || p.destinationSlug"></td>
                                <td class="px-5 py-3 text-muted" x-text="$t('packages.durationShort', { days: p.durationDays, nights: p.durationNights })"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$currency(p.price)"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1 text-sm text-body">
                                        <span class="text-warning-400" x-html="tvIcon('star', 14)"></span> <span x-text="p.rating.toFixed(1)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="openEdit(p)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-body hover:border-brand-300"><x-icon name="edit" :size="14" /></button>
                                        <button type="button" @click="remove(p)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-error-500 hover:border-error-300"><x-icon name="trash" :size="14" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div x-show="modalOpen" x-transition class="surface-card relative w-full max-w-lg rounded-2xl border shadow-theme-lg">
                <div class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="editing ? $t('packagesAdmin.edit') : $t('packagesAdmin.create')"></h2>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4 p-5">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.name')"></span>
                        <input type="text" required x-model="form.title" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.destination')"></span>
                        <select x-model="form.destinationSlug" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            <template x-for="d in $store.travel.destinations" :key="d.slug">
                                <option :value="d.slug" class="bg-white dark:bg-gray-dark" x-text="`${d.city}, ${d.country}`"></option>
                            </template>
                        </select>
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.price')"></span>
                            <input type="number" min="0" required x-model.number="form.price" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.oldPrice')"></span>
                            <input type="number" min="0" x-model.number="form.oldPrice" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.days')"></span>
                            <input type="number" min="1" required x-model.number="form.durationDays" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.nights')"></span>
                            <input type="number" min="0" required x-model.number="form.durationNights" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </label>
                        <label class="block col-span-2">
                            <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('packagesAdmin.rating')"></span>
                            <input type="number" min="0" max="5" step="0.1" x-model.number="form.rating" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="h-10 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function packagesAdmin() {
                const empty = () => ({ title: '', destinationSlug: ($store.travel.destinations[0] || {}).slug || '', price: 0, oldPrice: 0, durationDays: 5, durationNights: 4, rating: 4.5 });
                return {
                    modalOpen: false,
                    editing: null,
                    form: {},
                    openCreate() { this.editing = null; this.form = empty(); this.modalOpen = true; },
                    openEdit(p) { this.editing = p; this.form = { title: p.title, destinationSlug: p.destinationSlug, price: p.price, oldPrice: p.oldPrice, durationDays: p.durationDays, durationNights: p.durationNights, rating: p.rating }; this.modalOpen = true; },
                    save() {
                        if (this.editing) {
                            $store.travel.updatePackage(this.editing.slug, this.form);
                            $store.ui.notifySuccess(this.$t('packagesAdmin.updated'));
                        } else {
                            const slug = this.form.title.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '') + '-' + Date.now().toString().slice(-4);
                            $store.travel.addPackage({ ...this.form, slug, reviews: 0, photos: 5, featured: false, includes: ['flight', 'hotel'], itinerary: [] });
                            $store.ui.notifySuccess(this.$t('packagesAdmin.created'));
                        }
                        this.modalOpen = false;
                    },
                    remove(p) {
                        if (!confirm(this.$t('packagesAdmin.confirmDelete'))) return;
                        $store.travel.removePackage(p.slug);
                        $store.ui.notifySuccess(this.$t('packagesAdmin.deleted'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
