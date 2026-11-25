<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Captain\CaptainPortalController;
use App\Http\Controllers\Captain\DashboardController as CaptainDashboardController;
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\PublicTournamentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicTournamentController::class, 'home'])->name('home');
Route::get('/tournaments', [PublicTournamentController::class, 'index'])->name('tournaments.index');
Route::get('/tournaments/{slug}', [PublicTournamentController::class, 'show'])->name('tournaments.show');

// Guest-only authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated routes
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Captain Area (Gamer / Participant Experience)
Route::prefix('captain')
    ->name('captain.')
    ->middleware(['auth', 'role:captain'])
    ->group(function () {
        // Fallback for dashboard route -> redirects to teams portal
        Route::get('/dashboard', [CaptainDashboardController::class, 'index'])->name('dashboard');

        Route::get('/teams', [CaptainPortalController::class, 'teams'])->name('teams');
        Route::get('/payments', [CaptainPortalController::class, 'payments'])->name('payments');
        Route::get('/history', [CaptainPortalController::class, 'history'])->name('history');
        Route::get('/announcements', [CaptainPortalController::class, 'announcements'])->name('announcements');
    });

// Organizer Area (Tournament Management Panel)
Route::prefix('organizer')
    ->name('organizer.')
    ->middleware(['auth', 'role:organizer'])
    ->group(function () {
        Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/tournaments', [OrganizerDashboardController::class, 'tournaments'])->name('tournaments');
        Route::get('/payments', [OrganizerDashboardController::class, 'payments'])->name('payments');
        Route::get('/matches', [OrganizerDashboardController::class, 'matches'])->name('matches');
        Route::get('/standings', [OrganizerDashboardController::class, 'standings'])->name('standings');
        Route::get('/announcements', [OrganizerDashboardController::class, 'announcements'])->name('announcements');
        Route::get('/reports', [OrganizerDashboardController::class, 'reports'])->name('reports');
    });
