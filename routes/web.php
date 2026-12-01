<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
| The home page lets you choose an activity (TFA5–TFA8).
*/
Route::get('/', [ActivityController::class, 'index'])->name('home');
Route::get('/tfa/{number}', [ActivityController::class, 'show'])
    ->whereIn('number', ['5', '6', '7', '8'])
    ->name('tfa.show');
Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| Protected pages — TFA8
|--------------------------------------------------------------------------
| Everything in this group needs a logged-in user. A guest who opens any of
| these URLs is redirected to /login by Laravel's auth middleware.
|
| Each Route::resource() line replaces the seven manual routes from earlier
| TFAs: index, create, store, show, edit, update and destroy.
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);

    // Breeze profile pages
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze authentication routes (login, register, logout, password reset)
require __DIR__.'/auth.php';
