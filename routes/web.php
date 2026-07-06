<?php

use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\MejaController;
use Illuminate\Support\Facades\Route;

// ==========================================
// CUSTOMER ROUTES
// ==========================================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/update/{menuId}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{menuId}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

Route::prefix('order')->name('order.')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/{orderCode}/payment', [OrderController::class, 'payment'])->name('payment');
    Route::get('/{orderCode}/status', [OrderController::class, 'status'])->name('status');
    Route::post('/{orderCode}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('confirm-payment');
});

Route::post('/review', [ReviewController::class, 'store'])->name('review.store');

// ==========================================
// ADMIN ROUTES
// ==========================================

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
        Route::patch('/{order}/approve', [AdminOrderController::class, 'approve'])->name('approve');
        Route::patch('/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('update-status');
        Route::patch('/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('cancel');
    });

    Route::resource('menus', AdminMenuController::class);

    Route::prefix('mejas')->name('mejas.')->group(function () {
        Route::get('/', [MejaController::class, 'index'])->name('index');
        Route::post('/', [MejaController::class, 'store'])->name('store');
        Route::patch('/{meja}/status', [MejaController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{meja}', [MejaController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__ . '/auth.php';