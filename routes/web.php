<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\BarberAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AvailabilityController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rendez-vous publics
Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/appointments/{appointment}/confirmation', [AppointmentController::class, 'confirmation'])->name('appointments.confirmation');

/*
|--------------------------------------------------------------------------
| Routes Authentification Barbier
|--------------------------------------------------------------------------
*/

Route::prefix('barber')->name('barber.')->group(function () {
    // Connexion
    Route::get('/login', [BarberAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [BarberAuthController::class, 'login'])->name('login.submit');

    // Déconnexion (protégé)
    Route::post('/logout', [BarberAuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Routes Admin Barbier (Protégées)
|--------------------------------------------------------------------------
*/

Route::prefix('barber')->name('barber.')->middleware(['auth', 'barber'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des disponibilités
    Route::get('/availabilities', [AvailabilityController::class, 'index'])->name('availabilities.index');
    Route::get('/availabilities/create', [AvailabilityController::class, 'create'])->name('availabilities.create');
    Route::post('/availabilities', [AvailabilityController::class, 'store'])->name('availabilities.store');
    Route::get('/availabilities/{availability}', [AvailabilityController::class, 'show'])->name('availabilities.show');
    Route::delete('/availabilities/{availability}', [AvailabilityController::class, 'destroy'])->name('availabilities.destroy');
});
