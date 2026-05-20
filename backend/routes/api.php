<?php

use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['ok' => true, 'ts' => now()->timestamp]);

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/{slug}', [ProductController::class, 'show']);
});

Route::prefix('checkout')->group(function () {
    Route::post('/session', [CheckoutController::class, 'createSession']);
    Route::get('/orders/{reference}', [CheckoutController::class, 'show']);
});

// Stripe webhook — must bypass CSRF (handled in bootstrap/app.php)
Route::post('/webhooks/stripe', [WebhookController::class, 'handle']);
