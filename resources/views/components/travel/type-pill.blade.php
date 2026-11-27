@props([
    'type' => null,
])
{{-- Booking type pill — reactive color/icon via tvHelpers, label via i18n bookingTypes.* --}}
<span x-data="{ tp: {{ $type }},
        get cls() { return ({
            brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
            success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
        })[tvHelpers.typeColor(tp)]; } }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="cls">
    <span x-html="tvIcon(tvHelpers.typeIcon(tp), 12)"></span>
    <span x-text="$t('bookingTypes.' + tp)"></span>
</span>
