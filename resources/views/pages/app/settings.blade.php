<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{ tab: 'profile', notif: { email: true, push: false, marketing: true } }">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        {{-- Tabs --}}
        <div class="mb-6 flex gap-1 border-b border-themed">
            @php($tabs = ['profile', 'agency', 'notifications'])
            @foreach ($tabs as $tb)
                <button type="button" @click="tab = '{{ $tb }}'"
                    class="-mb-px border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === '{{ $tb }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'"
                    x-text="$t('settings.tabs.{{ $tb }}')"></button>
            @endforeach
        </div>

        {{-- Profile --}}
        <div x-show="tab === 'profile'" class="surface-card max-w-2xl rounded-2xl border p-6">
            <form @submit.prevent="$store.ui.notifySuccess($t('settings.saved'))" class="grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.name')"></span>
                    <input type="text" :value="$store.auth.user?.name" @input="$store.auth.updateProfile({ name: $event.target.value })" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.email')"></span>
                    <input type="email" :value="$store.auth.user?.email" @input="$store.auth.updateProfile({ email: $event.target.value })" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.phone')"></span>
                    <input type="text" :value="$store.auth.user?.phone" @input="$store.auth.updateProfile({ phone: $event.target.value })" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.role')"></span>
                    <input type="text" :value="$store.auth.user?.role" disabled class="w-full rounded-lg border border-themed bg-gray-50 px-3 py-2.5 text-sm text-muted dark:bg-gray-900" />
                </label>
                <div class="sm:col-span-2">
                    <button type="submit" class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </form>
        </div>

        {{-- Agency --}}
        <div x-show="tab === 'agency'" class="surface-card max-w-2xl rounded-2xl border p-6" x-cloak>
            <form @submit.prevent="$store.ui.notifySuccess($t('settings.saved'))" class="grid gap-4 sm:grid-cols-2">
                <label class="block sm:col-span-2">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.agencyName')"></span>
                    <input type="text" value="Viagens Tetiserp" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.agencyCnpj')"></span>
                    <input type="text" value="12.345.678/0001-90" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.currency')"></span>
                    <select class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                        <option class="bg-white dark:bg-gray-dark">BRL</option>
                        <option class="bg-white dark:bg-gray-dark">USD</option>
                        <option class="bg-white dark:bg-gray-dark">EUR</option>
                    </select>
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-1.5 block text-xs font-medium text-muted" x-text="$t('settings.agencyAddress')"></span>
                    <input type="text" value="Av. Paulista, 1000 — São Paulo, SP" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </label>
                <div class="sm:col-span-2">
                    <button type="submit" class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </form>
        </div>

        {{-- Notifications --}}
        <div x-show="tab === 'notifications'" class="surface-card max-w-2xl rounded-2xl border p-6" x-cloak>
            <div class="space-y-4">
                @php($prefs = [
                    ['key' => 'email', 'title' => 'settings.notifEmail', 'desc' => 'settings.notifEmailDesc'],
                    ['key' => 'push', 'title' => 'settings.notifPush', 'desc' => 'settings.notifPushDesc'],
                    ['key' => 'marketing', 'title' => 'settings.notifMarketing', 'desc' => 'settings.notifMarketingDesc'],
                ])
                @foreach ($prefs as $p)
                    <div class="flex items-center justify-between rounded-lg border border-themed p-4">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('{{ $p['title'] }}')"></p>
                            <p class="text-xs text-muted" x-text="$t('{{ $p['desc'] }}')"></p>
                        </div>
                        <button type="button" @click="notif.{{ $p['key'] }} = !notif.{{ $p['key'] }}; $store.ui.notifySuccess($t('settings.saved'))"
                            class="relative h-6 w-11 rounded-full transition" :class="notif.{{ $p['key'] }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="notif.{{ $p['key'] }} ? 'translate-x-5' : ''"></span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.app>
