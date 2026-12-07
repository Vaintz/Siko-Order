<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\ToppingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

    Route::resource('variants', VariantController::class)->except('show');
    Route::resource('levels', LevelController::class)->except('show');
    Route::resource('toppings', ToppingController::class)->except('show');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
