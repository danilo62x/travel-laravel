{{-- Shared <head> contents + window.TV bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Viagens — Voos, Hotéis &amp; Pacotes</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors travel/react src/data + stores).
    window.TV = {
        today: @json(\App\Support\TvData::TODAY),
        destinations: @json(\App\Support\TvData::destinations()),
        packages: @json(\App\Support\TvData::packages()),
        flights: @json(\App\Support\TvData::flights()),
        hotels: @json(\App\Support\TvData::hotels()),
        bookings: @json(\App\Support\TvData::bookings()),
        clients: @json(\App\Support\TvData::clients()),
        revenueSeries: @json(\App\Support\TvData::revenueSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
