<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/grup-card', [HomeController::class, 'grupCard'])->name('user.grup-card');

// ===== POV ADMIN ===== //
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/data-card', [CardController::class, 'index'])->name('admin.data-card');