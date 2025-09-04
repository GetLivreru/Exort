<?php

use App\Http\Controllers\StripeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/stripe/create-payment', [StripeController::class, 'createPayment']);
    Route::post('/stripe/confirm-payment', [StripeController::class, 'confirmPayment']);
});

// Webhook маршрут (без middleware auth!)
Route::post('/stripe/webhook', [StripeController::class, 'webhook']);
