<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated agency operational pages (mirrors travel/react src/pages/app):
 * bookings, packages & offers admin, clients, financial.
 */
class AppTravelController extends Controller
{
    public function bookings(): View
    {
        return view('pages.app.bookings', ['pageTitle' => 'Reservas']);
    }

    public function packages(): View
    {
        return view('pages.app.packages', ['pageTitle' => 'Pacotes & Ofertas']);
    }

    public function clients(): View
    {
        return view('pages.app.clients', ['pageTitle' => 'Clientes']);
    }

    public function financial(): View
    {
        return view('pages.app.financial', ['pageTitle' => 'Financeiro']);
    }
}
