<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $now = now();

        $productsCount = Product::count();
        $categoriesCount = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct('category')
            ->count('category');
        $usersCount = User::count();
        $customersCount = Customer::count();

        $revenueLast7Days = (float) Order::query()
            ->where('created_at', '>=', $now->copy()->subDays(7))
            ->sum('total_price');

        $ordersTotalCount = Order::count();

        $mostOrderedProducts = Order::query()
            ->where('created_at', '>=', $now->copy()->subDays(7))
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->with('product:id,name,company,img')
            ->get();

        $lowStock = Product::query()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $latestCustomers = Customer::query()
            ->latest('created_at')
            ->take(5)
            ->get();

        $months = collect(range(0, 11))
            ->map(fn ($i) => $now->copy()->subMonths(11 - $i)->startOfMonth());

        $monthlyRevenueMap = Order::query()
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month_key, SUM(total_price) as total')
            ->whereBetween('created_at', [$months->first()->startOfMonth(), $months->last()->endOfMonth()])
            ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
            ->get()
            ->mapWithKeys(function ($row) {
                $date = Carbon::createFromFormat('Y-m-d', $row->month_key . '-01');

                return [$date->format('M') => (float) ($row->total ?? 0)];
            });

        $monthlyRevenue = $months->map(function ($date) use ($monthlyRevenueMap) {
            return (float) ($monthlyRevenueMap->get($date->format('M'), 0));
        });

        $monthlyLabels = $months->map(fn ($d) => $d->format('M'))->values();

        $offersSpot = Offer::query()
            ->with('product:id,name,company,img')
            ->where('status', 'active')
            ->orderByDesc('discount')
            ->take(4)
            ->get();

        return view('dashboard.index', compact(
            'productsCount',
            'categoriesCount',
            'usersCount',
            'customersCount',
            'revenueLast7Days',
            'ordersTotalCount',
            'mostOrderedProducts',
            'lowStock',
            'latestCustomers',
            'monthlyLabels',
            'monthlyRevenue',
            'offersSpot'
        ));
    }
}