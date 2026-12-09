<?php

use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\GrupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER (terbuka untuk umum) ===== //
Route::get('/', [HomeController::class, 'beranda'])
    ->name('user.beranda');

Route::get('/card_details/{id}', [HomeController::class, 'cardDetails'])
    ->name('user.card-details');

Route::post('/add_to_cart/{id}', [HomeController::class, 'addToCart'])
    ->middleware('auth')
    ->name('user.add-to-cart');

// Katalog photocard
Route::get('/grup-card', [HomeController::class, 'grupCard'])
    ->name('user.grup-card');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
 
    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('card', CardController::class);
    Route::resource('order', OrderController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('grup', GrupController::class)->except('show');
});

Route::get('/show_cart', [HomeController::class, 'showCart']);

Route::get('/remove_cart/{id}', [HomeController::class, 'removeCart']);

Route::post('/cod', [HomeController::class, 'cash_order'])->middleware('auth')->name('cod');

Route::middleware('auth')->group(function () {
    Route::post('/card', [PaymentController::class, 'payWithCard'])->name('card');
    Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
});

// Webhook Midtrans tidak membutuhkan session auth user
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');


Route::get('/card_search', [HomeController::class, 'cardSearch'])->name('user.card-search');

require __DIR__.'/auth.php';
