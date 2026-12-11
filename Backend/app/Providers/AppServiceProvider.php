<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
{
    view()->composer('*', function ($view) {
        // 1. عداد الكارت
        $cart = session()->get('cart', []);
        
        // 2. جلب الأقسام (Categories) من الجدول مباشرة وبدون تكرار
        $categories = \App\Models\Product::select('category')->distinct()->pluck('category');

        $view->with('cartCount', count($cart))
            ->with('categories', $categories);
    });
}
}