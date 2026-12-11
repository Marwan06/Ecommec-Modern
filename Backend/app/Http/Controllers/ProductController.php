<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $productsQuery = product::query();

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('id', 'like', $search . '%')
                    ->orWhere('name', 'like', $search . '%');
            });
        }

        $products = $productsQuery->latest()->get();


        // keep existing view naming if used elsewhere
        return view('products', compact('products'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric'],
            'stock' => ['required', 'integer'],
            'count' => ['required', 'integer'],
            'img' => ['required', 'array', 'min:1'],
            'img.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $paths = [];
        $files = $request->file('img');

        if ($files) {
            foreach ($files as $file) {
                $ext = $file->getClientOriginalExtension();
                $randomName = 'product_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $file->move(public_path('uploads/products'), $randomName);
                $paths[] = $randomName;
            }
        }

        $product = new product();
        $product->name = $validated['name'];
        $product->company = $validated['company'];
        $product->category = $validated['category'];
        $product->description = $validated['description'];
        $product->price = (int) $validated['price'];
        $product->stock = (int) $validated['stock'];
        $product->count = (int) $validated['count'];

        // Keep the original upload order exactly as selected by the user
        $paths = array_values(array_filter($paths, fn ($path) => is_string($path) && trim($path) !== ''));
        $product->img = json_encode($paths);
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product saved successfully.');

    }


    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return view('products.show', ['product' => $product]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        return view('products.edit', compact('product'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric'],
            'stock' => ['required', 'integer'],
            'count' => ['required', 'integer'],
            'img' => ['nullable', 'array', 'min:1'],
            'img.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $product->name = $validated['name'];
        $product->company = $validated['company'];
        $product->category = $validated['category'];
        $product->description = $validated['description'];
        $product->price = (int) $validated['price'];
        $product->stock = (int) $validated['stock'];
        $product->count = (int) $validated['count'];

        $paths = [];
        $files = $request->file('img');

        if ($files) {
            foreach ($files as $file) {
                $ext = $file->getClientOriginalExtension();
                $randomName = 'product_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $file->move(public_path('uploads/products'), $randomName);
                $paths[] = $randomName;
            }

            // Keep the original upload order exactly as selected by the user
            $paths = array_values(array_filter($paths, fn ($path) => is_string($path) && trim($path) !== ''));
            $product->img = json_encode($paths);
        }

        $product->save();

        return redirect()->route('products.show', $product->id)->with('success', 'Product updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        // Delete uploaded images if they exist
        $imgRaw = $product->img;
        $images = [];
        if (is_string($imgRaw) && strlen($imgRaw) > 0) {
            $decoded = json_decode($imgRaw, true);
            if (is_array($decoded)) {
                $images = $decoded;
            } else {
                $images = [$imgRaw];
            }
        } elseif (is_array($imgRaw)) {
            $images = $imgRaw;
        }

        foreach ($images as $img) {
            $fullPath = public_path('uploads/products/'.$img);
            if (is_string($img) && $img && file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

}

