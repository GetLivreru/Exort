<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/stripe/create-payment', [StripeController::class, 'createPayment']);
    Route::post('/stripe/confirm-payment', [StripeController::class, 'confirmPayment']);
});

// Webhook маршрут (без middleware auth!)
Route::post('/stripe/webhook', [StripeController::class, 'webhook']);