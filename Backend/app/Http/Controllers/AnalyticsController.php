<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Customer;

class AnalyticsController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $usersCount = User::count();
        $customersCount = Customer::count();

        $topProducts = Product::orderByDesc('count')
            ->take(5)
            ->get();

        $lowStock = Product::where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $latestCustomers = Customer::latest()
            ->take(5)
            ->get();

        return view('analytics.index', compact(
            'productsCount',
            'usersCount',
            'customersCount',
            'topProducts',
            'lowStock',
            'latestCustomers'
        ));
    }
}