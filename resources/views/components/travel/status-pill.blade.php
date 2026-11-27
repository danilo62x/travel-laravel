@props([
    'status' => null,
])
{{-- Booking status pill — reactive color via tvHelpers.statusColor, label via i18n. --}}
<span x-data="{ s: {{ $status }},
        get cls() { return ({
            success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
            error: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
            gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
            brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
        })[tvHelpers.statusColor(s)]; },
        get dotCls() { return ({
            success: 'bg-success-500', warning: 'bg-warning-500', error: 'bg-error-500', gray: 'bg-gray-400', brand: 'bg-brand-500',
        })[tvHelpers.statusColor(s)]; } }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="cls">
    <span class="h-1.5 w-1.5 rounded-full" :class="dotCls"></span>
    <span x-text="$t('bookingStatuses.' + s)"></span>
</span>
