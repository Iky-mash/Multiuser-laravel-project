<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; // <-- Import controller
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginRedirectController;
// ... route lainnya
Route::get('/dashboard', [LoginRedirectController::class, 'redirect'])
    ->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route untuk Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
        ->middleware(['role:admin'])->name('admin.dashboard');

    // Route untuk Dashboard Manajer
    Route::get('/manajer/dashboard', [DashboardController::class, 'manajerDashboard'])
        ->middleware(['role:manajer'])->name('manajer.dashboard');

    // Route untuk Dashboard Staf
    Route::get('/staf/dashboard', [DashboardController::class, 'stafDashboard'])
        ->middleware(['role:staf'])->name('staf.dashboard');

    // Route untuk Dashboard User Biasa
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])
        ->middleware(['role:user'])->name('user.dashboard');
});

require __DIR__ . '/auth.php';
