<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\CheckOutController;
use App\Http\Controllers\Public\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('landing');

Route::prefix('public')->group(function () {
    Route::get('/shop', [ProductController::class, 'shop'])
        ->name('public.shop');
    Route::get('/about', function () {
        return view('public.about');
    })->name('public.about');
    Route::get('/contact', function () {
        return view('public.contact');
    })->name('public.contact');
});

Route::middleware('auth')->group(function () {

    Route::resource('products', ProductController::class);
    Route::delete('cart/bulk-delete', [CartController::class, 'destroy'])->name('cart.bulk-delete');
    Route::resource('cart', CartController::class);
    Route::resource('/checkout', CheckOutController::class);

    Route::get('/profile/to-pay', [ProfileController::class, 'pay'])->name('profile.pay');
    Route::get('/profile/to-ship', [ProfileController::class, 'ship'])->name('profile.ship');
    Route::get('/profile/to-receive', [ProfileController::class, 'receive'])->name('profile.receive');
    Route::get('/profile/complete', [ProfileController::class, 'completed'])->name('profile.complete');
    Route::get('/profile/return', [ProfileController::class, 'returned'])->name('profile.return');
    Route::get('/profile/cancelled', [ProfileController::class, 'cancelled'])->name('profile.cancelled');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
