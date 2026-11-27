<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppTravelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public travel site ──────────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/buscar', [SearchController::class, 'index'])->name('search');
Route::get('/pacotes', [SiteController::class, 'packages'])->name('packages');
Route::get('/pacotes/{slug}', [SiteController::class, 'packageDetail'])->name('packages.show');
Route::get('/destinos', [SiteController::class, 'destinations'])->name('destinations');
Route::get('/minhas-viagens', [SiteController::class, 'myTrips'])->name('my-trips');
Route::get('/checkout', [SiteController::class, 'checkout'])->name('checkout');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (agency/admin — auth-gated, mock) ───────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/reservas', [AppTravelController::class, 'bookings'])->name('app.bookings');
    Route::get('/app/pacotes', [AppTravelController::class, 'packages'])->name('app.packages');
    Route::get('/app/clientes', [AppTravelController::class, 'clients'])->name('app.clients');
    Route::get('/app/financeiro', [AppTravelController::class, 'financial'])->name('app.financial');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.public.not-found', ['pageTitle' => '404'], 404));
