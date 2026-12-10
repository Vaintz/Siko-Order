<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderOperationsController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\PosOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\ToppingController;
use App\Http\Controllers\VariantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index'])->name('storefront.index');
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/lacak-pesanan', [OrderTrackingController::class, 'lookupForm'])->name('orders.lookup');
Route::post('/lacak-pesanan', [OrderTrackingController::class, 'lookup'])->middleware('throttle:10,1')->name('orders.lookup.submit');
Route::get('/pesanan/{token}', [OrderTrackingController::class, 'show'])->name('orders.track');
Route::post('/pesanan/{token}/bukti-pembayaran', [PaymentProofController::class, 'store'])->middleware('throttle:5,1')->name('orders.payment-proof.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dashboard/poll', [DashboardController::class, 'poll'])->name('dashboard.poll');
    Route::get('/pesanan', [OrderHistoryController::class, 'index'])->name('orders.index');
    Route::get('/pos', [PosOrderController::class, 'create'])->name('pos.create');
    Route::post('/pos', [PosOrderController::class, 'store'])->middleware('throttle:20,1')->name('pos.store');
    Route::get('/pesanan/{order}/bukti-pembayaran', [PaymentProofController::class, 'show'])->name('orders.payment-proof.show');
    Route::post('/pesanan/{order}/konfirmasi-pembayaran', [OrderOperationsController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::post('/pesanan/{order}/status/{status}', [OrderOperationsController::class, 'updateStatus'])->name('orders.status');
    Route::get('/pesanan/{order}/cetak/bill', [PosOrderController::class, 'printBill'])->name('orders.print-bill');
    Route::get('/pesanan/{order}/cetak/dapur', [PosOrderController::class, 'printKitchen'])->name('orders.print-kitchen');
    Route::get('/pesanan/{order}/cetak/gabungan', [PosOrderController::class, 'printCombined'])->name('orders.print-combined');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::middleware('admin')->group(function (): void {
        Route::get('/laporan/penjualan', [SalesReportController::class, 'index'])->name('reports.sales');
        Route::get('/laporan/penjualan/export', [SalesReportController::class, 'export'])->name('reports.sales.export');
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::resource('variants', VariantController::class)->except('show');
        Route::resource('levels', LevelController::class)->except('show');
        Route::resource('toppings', ToppingController::class)->except('show');
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::patch('/staff/{user}', [StaffController::class, 'update'])->whereNumber('user')->name('staff.update');
        Route::post('/staff/{user}/reset-password', [StaffController::class, 'resetPassword'])->whereNumber('user')->name('staff.reset-password');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
