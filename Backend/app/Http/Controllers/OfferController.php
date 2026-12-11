<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $offers = Offer::with('product')->latest()->get();

        return view('offers.index', compact('offers'));
    }

    // ================= CREATE =================
    public function create()
    {
        $products = Product::all();

        return view('offers.create', compact('products'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount'   => 'required|numeric|min:0|max:100',
            'start_date' => 'required|date',
            'end_date'   => 'required|date',
        ]);

        $product = Product::findOrFail($request->product_id);

        $data['old_price'] = $product->price;
        $data['new_price'] = $product->price - ($product->price * $request->discount / 100);

        // status auto
        $data['status'] = now()->between($request->start_date, $request->end_date)
            ? 'active'
            : 'inactive';

        Offer::create($data);

        return redirect()->route('offers.index')->with('success', 'Offer created successfully');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        $products = Product::all();

        return view('offers.edit', compact('offer', 'products'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount'   => 'required|numeric|min:0|max:100',
            'start_date' => 'required|date',
            'end_date'   => 'required|date',
        ]);

        $product = Product::findOrFail($request->product_id);

        $data['old_price'] = $product->price;
        $data['new_price'] = $product->price - ($product->price * $request->discount / 100);

        $data['status'] = now()->between($request->start_date, $request->end_date)
            ? 'active'
            : 'inactive';

        $offer->update($data);

        return redirect()->route('offers.index')->with('success', 'Offer updated successfully');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->delete();

        return back()->with('success', 'Offer deleted successfully');
    }
}