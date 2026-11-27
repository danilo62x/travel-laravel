<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public travel site (mirrors travel/react src/pages/public): home, package
 * list + detail, destinations, my-trips, checkout, about.
 * Search lives in SearchController.
 */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.public.home', ['pageTitle' => null]);
    }

    public function packages(): View
    {
        return view('pages.public.packages', ['pageTitle' => 'Pacotes']);
    }

    public function packageDetail(string $slug): View
    {
        return view('pages.public.package-detail', ['pageTitle' => 'Pacote', 'slug' => $slug]);
    }

    public function destinations(): View
    {
        return view('pages.public.destinations', ['pageTitle' => 'Destinos']);
    }

    public function myTrips(): View
    {
        return view('pages.public.my-trips', ['pageTitle' => 'Minhas viagens']);
    }

    public function checkout(): View
    {
        return view('pages.public.checkout', ['pageTitle' => 'Checkout']);
    }

    public function about(): View
    {
        return view('pages.public.about', ['pageTitle' => 'Sobre']);
    }
}
