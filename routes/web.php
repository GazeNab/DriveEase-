<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\VehicleController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Only visitors who are NOT logged in can see these
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::view('/forgot-password', 'forgot-password')->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Any logged-in user
Route::middleware('auth')->group(function () {
    Route::view('/access-denied', 'access-denied')->name('access-denied');
});

// Admin and staff
Route::middleware(['auth', EnsureRole::class . ':admin,staff'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('vehicles', VehicleController::class)->except('show');
    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('reservations', ReservationController::class)->except('show');

    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::patch('/rentals/{rental}/return', [RentalController::class, 'returned'])->name('rentals.return');

    Route::resource('payments', PaymentController::class)->except('show');

    Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
});

// Admin only
Route::middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
});

// Customers only
Route::middleware(['auth', EnsureRole::class . ':user'])->group(function () {
    Route::get('/customer/dashboard', [CustomerPortalController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/reservations', [CustomerPortalController::class, 'reservations'])->name('customer.reservations');
    Route::get('/customer/rentals', [CustomerPortalController::class, 'rentals'])->name('customer.rentals');
    Route::get('/customer/vehicles', [CustomerPortalController::class, 'browse'])->name('customer.vehicles');
    Route::get('/customer/vehicles/{vehicle}/reserve', [CustomerPortalController::class, 'bookForm'])->name('customer.reserve');
    Route::post('/customer/reserve', [CustomerPortalController::class, 'book'])->name('customer.reserve.store');
    Route::get('/customer/payments', [CustomerPortalController::class, 'payments'])->name('customer.payments');
    Route::get('/customer/profile', [CustomerPortalController::class, 'profile'])->name('customer.profile');
});