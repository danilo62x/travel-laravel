@props([
    'icon' => 'search',
    'titleKey' => '',
    'descKey' => null,
])
<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-themed px-6 py-16 text-center" x-data>
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
        <x-icon :name="$icon" :size="26" />
    </span>
    <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('{{ $titleKey }}')"></h3>
    @if ($descKey)
        <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('{{ $descKey }}')"></p>
    @endif
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
