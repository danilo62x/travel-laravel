<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated agency area — dashboard + settings. Operational pages
 * (bookings, packages admin, clients, financial) live in AppTravelController.
 * (mirrors travel/react src/pages/app)
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Dashboard']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
