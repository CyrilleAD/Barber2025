<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookingController;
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

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
