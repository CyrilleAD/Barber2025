<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GoogleCalendarController;
use Illuminate\Support\Facades\Route;

// ========================================
// ROUTES PUBLIQUES - INTERFACE DE RÉSERVATION
// ========================================

// Page d'accueil publique
Route::get('/', [BookingController::class, 'index'])->name('home');

// Calendrier des disponibilités (sélection de date)
Route::get('/reservations/dates', [BookingController::class, 'availabilities'])->name('booking.availabilities');

// Créneaux pour une date donnée (sélection d'heure)
Route::get('/reservations/dates/{date}', [BookingController::class, 'selectDate'])->name('booking.select-date');

// Traiter la réservation (POST)
Route::post('/reservations', [BookingController::class, 'storeReservation'])->name('booking.store');

// Page de confirmation après réservation
Route::get('/reservations/confirmation/{reservationId}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

// ========================================
// ROUTES ADMIN
// ========================================

// Routes d'authentification admin (accessibles sans login)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
});

// Routes admin protégées (nécessitent authentification)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des disponibilités (CRUD complet)
    Route::resource('availabilities', \App\Http\Controllers\Admin\AvailabilityController::class);

    // Gestion des réservations
    Route::get('reservations', [\App\Http\Controllers\Admin\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{reservation}', [\App\Http\Controllers\Admin\ReservationController::class, 'show'])->name('reservations.show');
    Route::post('reservations/{reservation}/confirm', [\App\Http\Controllers\Admin\ReservationController::class, 'confirm'])->name('reservations.confirm');
    Route::post('reservations/{reservation}/cancel', [\App\Http\Controllers\Admin\ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::delete('reservations/{reservation}', [\App\Http\Controllers\Admin\ReservationController::class, 'destroy'])->name('reservations.destroy');

    // Gestion des clients
    Route::get('clients', [\App\Http\Controllers\Admin\ClientController::class, 'index'])->name('clients.index');
    Route::get('clients/{client}', [\App\Http\Controllers\Admin\ClientController::class, 'show'])->name('clients.show');
    Route::delete('clients/{client}', [\App\Http\Controllers\Admin\ClientController::class, 'destroy'])->name('clients.destroy');

    // Calendrier des réservations
    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

    // Google Calendar management
    Route::get('google-calendar', [GoogleCalendarController::class, 'index'])->name('google-calendar.index');
    Route::get('google-calendar/connect', [GoogleCalendarController::class, 'connect'])->name('google-calendar.connect');
    Route::post('google-calendar/disconnect', [GoogleCalendarController::class, 'disconnect'])->name('google-calendar.disconnect');

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// Google OAuth callback (not in admin middleware because Google redirects here)
Route::get('/google/callback', [GoogleCalendarController::class, 'callback'])->name('google.callback');
