<?php

use App\Http\Controllers\Api\PainPointController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - GAPO API v1
|--------------------------------------------------------------------------
|
| Todas las rutas API están bajo el prefijo /api
| Algunas rutas requieren autenticación (sanctum)
|
*/

// Rutas públicas - Feed de dolorencias
Route::prefix('v1')->group(function () {
    // Pain Points
    Route::get('/pain-points', [PainPointController::class, 'index']);
    Route::post('/pain-points', [PainPointController::class, 'store']);

    // Planes de suscripción
    Route::get('/plans', [SubscriptionController::class, 'plans']);
});

// Rutas protegidas - Requieren autenticación
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Reservar dolencia
    Route::post('/pain-points/{id}/reserve', [PainPointController::class, 'reserve']);

    // Generar plan MVP
    Route::post('/pain-points/{id}/generate-mvp', [PainPointController::class, 'generateMvp']);

    // Mis reservas
    Route::get('/pain-points/my-reservations', [PainPointController::class, 'myReservations']);

    // Suscripciones
    Route::post('/subscriptions', [SubscriptionController::class, 'store']);
    Route::get('/subscriptions/my', [SubscriptionController::class, 'mySubscription']);
});

// Webhooks - No requieren autenticación (validación interna)
Route::prefix('webhooks')->group(function () {
    Route::post('/stripe', [SubscriptionController::class, 'handleStripeWebhook']);
    Route::post('/paypal', [SubscriptionController::class, 'handlePayPalWebhook']);
    Route::post('/cryptomus', [SubscriptionController::class, 'handleCryptomusWebhook']);
});

// Rutas de scraping interno (protegidas por API key)
Route::prefix('internal')->group(function () {
    Route::post('/pain-points', [PainPointController::class, 'store'])
        ->middleware('api.key');
});
