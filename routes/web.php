<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\SearchController;
use App\Http\Controllers\User\VenueController as UserVenueController;
use App\Http\Controllers\Partner\OnboardingController;
use App\Http\Controllers\Partner\PortalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('user.search');
});

Route::get('/search', [SearchController::class, 'index'])->name('user.search');
Route::get('/venues/{id}', [UserVenueController::class, 'show'])->name('user.venues.show');

Route::prefix('partner')->name('partner.')->group(function () {
    Route::get('/register', [OnboardingController::class, 'register'])->name('register');
    Route::get('/pending', [OnboardingController::class, 'pending'])->name('pending');

    Route::middleware('active.partner')->group(function () {
        Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/venues', [PortalController::class, 'venues'])->name('venues');
        Route::get('/bookings', [PortalController::class, 'bookings'])->name('bookings');
        Route::get('/products', [PortalController::class, 'products'])->name('products');
        Route::get('/promotions', [PortalController::class, 'promotions'])->name('promotions');
        Route::get('/reviews', [PortalController::class, 'reviews'])->name('reviews');
        Route::get('/payouts', [PortalController::class, 'payouts'])->name('payouts');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    // 1. Tổng quan hệ thống
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Quản lý Đối tác (Chủ sân)
    Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
    Route::post('/partners/toggle/{id}', [PartnerController::class, 'toggle'])->name('partners.toggle');
    Route::delete('/partners/destroy/{id}', [PartnerController::class, 'destroy'])->name('partners.destroy');

    // 3. Quản lý Cơ sở & Sân
    Route::get('/venues', [VenueController::class, 'index'])->name('venues.index');
    Route::post('/venues/store', [VenueController::class, 'store'])->name('venues.store');
    Route::post('/venues/update/{id}', [VenueController::class, 'update'])->name('venues.update');
    Route::delete('/venues/destroy/{id}', [VenueController::class, 'destroy'])->name('venues.destroy');

    // 4. Quản lý Loại hình thể thao
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');

    // 5. Lịch đặt (Bookings)
    Route::get('/orders', [BookingController::class, 'index'])->name('orders.index');

    // 6. Tài chính & Hoa hồng
    Route::get('/withdrawals', [FinanceController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/pay', [FinanceController::class, 'pay'])->name('withdrawals.pay');

    // 7. Khách hàng
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/toggle/{id}', [UserController::class, 'toggle'])->name('users.toggle');
    Route::delete('/users/destroy/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // 8. Hỗ trợ (Chat)
    Route::get('/chat', function() {
        $conversations = collect([]);
        return view('admin.chat.index', compact('conversations'));
    })->name('chat.index');

    // Các Route hệ thống khác
    Route::get('/notifications-counts', fn() => response()->json(['success' => true, 'orders' => 0, 'messages' => 0]))->name('notifications.counts');
    Route::post('/logout', fn() => 'Logout')->name('logout');
});
