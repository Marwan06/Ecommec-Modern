<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\ReviewApiController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working',
    ]);
});

// Public product routes.
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{product}', [ProductApiController::class, 'show']);
Route::get('/products/{product}/reviews', [ReviewApiController::class, 'index']);
Route::post('/products/{product}/reviews', [ReviewApiController::class, 'store']);
Route::get('/categories', [ProductApiController::class, 'categories']);

// Routes that use the Laravel session and customer guard.
Route::middleware('web')->group(function () {
    Route::withoutMiddleware([VerifyCsrfToken::class])->group(function () {
        Route::post('/customer/register', [CustomerAuthController::class, 'register']);
        Route::post('/customer/login', [CustomerAuthController::class, 'login']);
        Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])
            ->middleware('auth:customer');

        Route::post('/orders', [OrderApiController::class, 'store'])
            ->middleware('auth:customer');

        Route::patch('/orders/{order}/cancel', [OrderApiController::class, 'cancel'])
            ->middleware('auth:customer');
    });

    Route::get('/customer/me', [CustomerAuthController::class, 'me'])
        ->middleware('auth:customer');

    Route::get('/orders', [OrderApiController::class, 'index'])
        ->middleware('auth:customer');

    Route::get('/orders/{order}', [OrderApiController::class, 'show'])
        ->middleware('auth:customer');
});
