<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// -------------------------------------------------------
// Root — redirect to home
// -------------------------------------------------------
Route::get('/', fn() => view('home'))->name('home');

// -------------------------------------------------------
// Guest-only routes (redirect to dashboard if logged in)
// -------------------------------------------------------
Route::middleware('guest')->group(function () {

    // Show registration form
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // Handle registration form submission
    Route::post('/register', [AuthController::class, 'register']);

    // Show login form
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Handle login form submission
    Route::post('/login', [AuthController::class, 'login']);

});

// -------------------------------------------------------
// Logout (must be logged in)
// -------------------------------------------------------
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// -------------------------------------------------------
// Admin routes — requires auth AND role = admin
// -------------------------------------------------------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])
            ->name('dashboard');
    });

// -------------------------------------------------------
// User routes — requires auth AND role = user
// -------------------------------------------------------
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'userDashboard'])
            ->name('dashboard');
    });