<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Localization
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session()->put('locale', $locale);
    }

    return redirect()->back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Admin Dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('legacy-admin')->middleware(['auth', 'not.customer'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);

    Route::resource('products', ProductController::class);
    Route::resource('users', UserController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('offers', OfferController::class);
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/status', [ReviewController::class, 'updateStatus'])->name('reviews.update-status');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/user', function () {
        return redirect()->route('users.index');
    })->name('user.index');

    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics.index');

    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.update-status');

    Route::view('/settings', 'settings')
        ->name('settings');

    Route::post('/settings/appearance', [
        \App\Http\Controllers\AppearanceController::class,
        'update',
    ])->name('settings.appearance.update');
});

/* React Admin API: same-origin session authentication. */
Route::prefix('api/admin')->group(function () {
    Route::get('/csrf', fn () => response()->noContent());
    Route::post('/login', [\App\Http\Controllers\AdminApiController::class, 'login'])->middleware('throttle:10,1');
    Route::middleware(['auth:web', 'not.customer'])->group(function () {
        Route::get('/me', [\App\Http\Controllers\AdminApiController::class, 'me']);
        Route::post('/logout', [\App\Http\Controllers\AdminApiController::class, 'logout']);
        Route::get('/dashboard', [\App\Http\Controllers\AdminApiController::class, 'dashboard']);
        Route::get('/{resource}', [\App\Http\Controllers\AdminApiController::class, 'index'])
            ->whereIn('resource', ['products', 'orders', 'customers', 'users', 'offers', 'reviews', 'inventory', 'analytics']);
        Route::post('/{resource}', [\App\Http\Controllers\AdminApiController::class, 'store'])
            ->whereIn('resource', ['products', 'customers', 'users', 'offers']);
        Route::put('/{resource}/{id}', [\App\Http\Controllers\AdminApiController::class, 'update'])
            ->whereIn('resource', ['products', 'customers', 'users', 'offers']);
        Route::patch('/{resource}/{id}/status', [\App\Http\Controllers\AdminApiController::class, 'updateStatus'])
            ->whereIn('resource', ['orders', 'reviews']);
        Route::delete('/{resource}/{id}', [\App\Http\Controllers\AdminApiController::class, 'destroy'])
            ->whereIn('resource', ['products', 'orders', 'customers', 'users', 'offers', 'reviews']);
    });
});


// Serve the React application for client-side routes in the production container.
Route::fallback(function () {
    $spa = public_path('spa-index.html');
    abort_unless(file_exists($spa), 404);
    return response()->file($spa);
});
