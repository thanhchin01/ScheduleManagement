<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\MatchPostController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReportController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class)->only(['index', 'show', 'destroy']);
    Route::resource('partners', PartnerController::class);
    Route::resource('venues', VenueController::class);

    Route::get('/match-posts', [MatchPostController::class, 'index'])->name('match-posts.index');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/disputes', [DisputeController::class, 'index'])->name('disputes.index');
    Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts.index');
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');
});
