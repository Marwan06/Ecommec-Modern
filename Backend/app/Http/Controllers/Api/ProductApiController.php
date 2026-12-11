<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $productsQuery = Product::query();

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category !== '' && strtolower($category) !== 'all') {
            $productsQuery->where('category', $category);
        }

        $products = $productsQuery->latest()->get()->map(function (Product $product) {
            $images = json_decode((string) $product->img, true);

            if (!is_array($images)) {
                $images = $product->img ? [$product->img] : [];
            }

            ksort($images);
            $images = array_values(array_filter($images, fn ($image) => is_string($image) && trim($image) !== ''));

            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
                'company' => $product->company,
                'category' => $product->category,
                'description' => $product->description,
                'images' => array_values(array_filter($images)),
            ];
        });

        return response()->json($products);
    }

    public function show(Product $product)
    {
        $images = json_decode((string) $product->img, true);

        if (!is_array($images)) {
            $images = $product->img ? [$product->img] : [];
        }

        ksort($images);
        $images = array_values(array_filter($images, fn ($image) => is_string($image) && trim($image) !== ''));

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
            'company' => $product->company,
            'category' => $product->category,
            'description' => $product->description,
            'images' => array_values(array_filter($images)),
        ]);
    }

    public function categories()
{
    $categories = Product::query()
        ->select('category')
        ->selectRaw('COUNT(*) as products_count')
        ->whereNotNull('category')
        ->where('category', '!=', '')
        ->groupBy('category')
        ->orderBy('category')
        ->get();

    return response()->json($categories);
}

}
