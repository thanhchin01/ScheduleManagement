<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Partner\DashboardController;
use App\Http\Controllers\Partner\VenueController;
use App\Http\Controllers\Partner\BookingController;
use App\Http\Controllers\Partner\ProductController;
use App\Http\Controllers\Partner\PromotionController;
use App\Http\Controllers\Partner\ReviewController;
use App\Http\Controllers\Partner\PayoutController;
use App\Http\Controllers\Partner\MatchPostController;

Route::prefix('partner')->name('partner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Venue Management
    Route::prefix('venues')->name('venues.')->group(function () {
        Route::get('/', [VenueController::class, 'index'])->name('index');
        Route::get('/create', [VenueController::class, 'create'])->name('create');
        Route::get('/{id}/edit', [VenueController::class, 'edit'])->name('edit');
    });

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/match-posts', [MatchPostController::class, 'index'])->name('match-posts.index');
    Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts');
});
