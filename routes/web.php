<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});
Route::middleware('auth')->group(function () {
    Route::get('/payment', [StripeController::class, 'showPaymentForm'])->name('payment.form');
    Route::post('/payment/create', [StripeController::class, 'createPayment'])->name('payment.create');
    Route::get('/payment/success', function () {
        return view('payment.success');
    })->name('payment.success');
    Route::get('/payemnts', [StripeController::class, 'paymentHistory'])->name('payment.history');
});
