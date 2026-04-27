<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\VenueController;
use App\Http\Controllers\Client\MatchController;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\Client\ChatController;
use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\PartnerRegisterController;

// ─── PUBLIC ROUTES ───────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ─── AUTH ROUTES ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── VENUE & SERVICES ────────────────────────────────────────
Route::prefix('venues')->name('venues.')->group(function () {
    Route::get('/', [VenueController::class, 'index'])->name('index');
    Route::get('/{id}', [VenueController::class, 'show'])->name('show');
});

// ─── MATCHMAKING (SOCIAL) ────────────────────────────────────
Route::prefix('match')->name('match.')->group(function () {
    Route::get('/', [MatchController::class, 'index'])->name('index');
    Route::get('/create', [MatchController::class, 'create'])->name('create');
    Route::get('/{id}', [MatchController::class, 'show'])->name('show');
});

// ─── BOOKINGS ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/create', [BookingController::class, 'create'])->name('create');
        Route::get('/history', [BookingController::class, 'index'])->name('history');
    });

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

    // Dang ky doi tac
    Route::get('/partner-register', [PartnerRegisterController::class, 'showForm'])->name('partner.register');
    Route::post('/partner-register', [PartnerRegisterController::class, 'register'])->name('partner.register.submit');
});
