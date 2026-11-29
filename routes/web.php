<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Captain\CaptainPortalController;
use App\Http\Controllers\Captain\DashboardController as CaptainDashboardController;
use App\Http\Controllers\Captain\RegistrationController as CaptainRegistrationController;
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\TournamentController as OrganizerTournamentController;
use App\Http\Controllers\Organizer\TournamentMatchController;
use App\Http\Controllers\PublicTournamentController;
use App\Http\Controllers\PaymentMediaController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicTournamentController::class, 'home'])->name('home');
Route::get('/tournaments', [PublicTournamentController::class, 'index'])->name('tournaments.index');
Route::get('/tournaments/{slug}/standings', [PublicTournamentController::class, 'standings'])->name('tournaments.standings');
Route::get('/tournaments/{slug}/bracket', [PublicTournamentController::class, 'bracket'])->name('tournaments.bracket');
Route::get('/tournaments/{slug}', [PublicTournamentController::class, 'show'])->name('tournaments.show');
Route::get('/tournaments/{tournament}/register', [CaptainRegistrationController::class, 'create'])->middleware(['auth','role:captain'])->name('tournaments.register.form');
Route::post('/tournaments/{tournament}/register', [CaptainRegistrationController::class, 'store'])->middleware(['auth','role:captain'])->name('tournaments.register');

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
        Route::post('/registrations/{registration}/proof', [CaptainRegistrationController::class, 'proof'])->name('registrations.proof');
        Route::post('/registrations/{registration}/check-expiry', [CaptainRegistrationController::class, 'checkExpiry'])->name('registrations.check-expiry');
        Route::get('/registrations/{registration}/proof', [PaymentMediaController::class, 'captainProof'])->name('registrations.proof.show');
        Route::get('/tournaments/{tournament}/qris', [PaymentMediaController::class, 'captainQris'])->name('tournaments.qris');
        Route::get('/notifications', [CaptainRegistrationController::class, 'notifications'])->name('notifications');
        Route::get('/notifications/{notification}', [CaptainRegistrationController::class, 'openNotification'])->name('notifications.open');
    });

// Organizer Area (Tournament Management Panel)
Route::prefix('organizer')
    ->name('organizer.')
    ->middleware(['auth', 'role:organizer'])
    ->group(function () {
        Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/tournaments', [OrganizerDashboardController::class, 'tournaments'])->name('tournaments');
        Route::get('/tournaments/create', [OrganizerTournamentController::class, 'create'])->name('tournaments.create');
        Route::post('/tournaments', [OrganizerTournamentController::class, 'store'])->name('tournaments.store');
        Route::get('/tournaments/{id}', [OrganizerTournamentController::class, 'show'])->name('tournaments.show');
        Route::get('/tournaments/{id}/edit', [OrganizerTournamentController::class, 'edit'])->name('tournaments.edit');
        Route::put('/tournaments/{id}', [OrganizerTournamentController::class, 'update'])->name('tournaments.update');
        Route::post('/tournaments/{id}/reopen', [OrganizerTournamentController::class, 'reopen'])->name('tournaments.reopen');
        Route::post('/tournaments/{tournament}/matches', [TournamentMatchController::class, 'store'])->name('tournaments.matches.store');
        Route::put('/tournaments/{tournament}/matches/{match}', [TournamentMatchController::class, 'update'])->name('tournaments.matches.update');
        Route::post('/tournaments/{tournament}/matches/{match}/complete', [TournamentMatchController::class, 'complete'])->name('tournaments.matches.complete');
        Route::delete('/tournaments/{id}', [OrganizerTournamentController::class, 'destroy'])->name('tournaments.destroy');
        Route::post('/registrations/{registration}/approve', [OrganizerDashboardController::class, 'approve'])->name('registrations.approve');
        Route::post('/registrations/{registration}/reject', [OrganizerDashboardController::class, 'reject'])->name('registrations.reject');
        Route::get('/registrations/{registration}/proof', [PaymentMediaController::class, 'organizerProof'])->name('registrations.proof');
        Route::post('/registrations/{registration}/cancel-verification', [OrganizerDashboardController::class, 'cancelVerification'])->name('registrations.cancel-verification');
        Route::get('/notifications', [OrganizerDashboardController::class, 'notifications'])->name('notifications');
        Route::get('/notifications/{notification}', [OrganizerDashboardController::class, 'openNotification'])->name('notifications.open');
        Route::get('/payments', [OrganizerDashboardController::class, 'payments'])->name('payments');
        Route::get('/matches', [OrganizerDashboardController::class, 'matches'])->name('matches');
        Route::get('/standings', [OrganizerDashboardController::class, 'standings'])->name('standings');
        Route::get('/announcements', [OrganizerDashboardController::class, 'announcements'])->name('announcements');
        Route::get('/reports', [OrganizerDashboardController::class, 'reports'])->name('reports');
    });
