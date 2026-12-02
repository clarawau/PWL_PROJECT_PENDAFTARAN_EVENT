<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::redirect('/home', '/');

// Tetap ada karena dipakai controller bawaan Breeze, tapi hanya me-redirect sesuai role
Route::get('/dashboard', function () {
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

// ===== Area Admin =====
// Anggota lain tinggal menambah route di dalam grup ini.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    // hln:
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('events', EventController::class);
});



require __DIR__.'/auth.php';
