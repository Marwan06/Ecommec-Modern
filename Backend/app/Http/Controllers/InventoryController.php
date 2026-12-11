<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $productsQuery = product::query()
            ->select(['id', 'name', 'stock', 'count']);

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                // ID: مطابق جزئي (starts with)
                $q->where('id', 'like', $search . '%')
                    // Name: مطابق جزئي (starts with)
                    ->orWhere('name', 'like', $search . '%');
            });
        }

        $products = $productsQuery->latest()->get();

        return view('inventory.index', compact('products'));
    }

}

