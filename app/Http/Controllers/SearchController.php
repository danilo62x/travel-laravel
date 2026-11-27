<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public flight/hotel/package search results (mirrors travel/react
 * src/pages/public/SearchPage.tsx). Filtering happens client-side via
 * window.tvHelpers + the tv-search Alpine store.
 */
class SearchController extends Controller
{
    public function index(): View
    {
        return view('pages.public.search', ['pageTitle' => 'Buscar']);
    }
}
