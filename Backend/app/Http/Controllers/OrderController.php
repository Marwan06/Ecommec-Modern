<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $status = $request->status;

    $orders = Order::with([
        'customer',
        'product',
    ]);

    if ($search) {
        $orders->where(function ($query) use ($search) {
            $query->where('id', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                });
        });
    }

    if ($status) {
        $orders->where('status', $status);
    }

    $orders = $orders->latest()->get();

    return view('orders.index', compact('orders'));
}


    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();

        return view(
            'orders.create',
            compact(
                'customers',
                'products'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1',
            'status' => 'required'
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        Order::create([
            'customer_id' => $request->customer_id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity,
            'status' => $request->status
        ]);

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                'Order Added Successfully'
            );
    }

    public function show(Order $order)
    {
        return view(
            'orders.show',
            compact('order')
        );
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        $products = Product::all();

        return view(
            'orders.edit',
            compact(
                'order',
                'customers',
                'products'
            )
        );
    }

    public function update(
        Request $request,
        Order $order
    ) {
        $request->validate([
            'customer_id' => 'required',
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1',
            'status' => 'required'
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        $order->update([
            'customer_id' => $request->customer_id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity,
            'status' => $request->status
        ]);

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                'Order Updated Successfully'
            );
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                'Order Deleted Successfully'
            );
    }

    public function updateStatus(Request $request, Order $order)
{
    $validated = $request->validate([
        'status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
    ]);

    $order->update([
        'status' => $validated['status'],
    ]);

    return redirect()
        ->route('orders.index')
        ->with('success', 'Order status updated successfully.');
}

}