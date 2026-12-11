<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class OrderApiController extends Controller
{
    public function index()
    {
        $orders = Order::with('product')
            ->where('customer_id', Auth::guard('customer')->id())
            ->latest()
            ->get();

        return response()->json([
            'orders' => $this->groupOrdersByCheckout($orders),
        ]);
    }

    public function show($id)
    {
        $order = Order::with('product')
            ->where('id', $id)
            ->where('customer_id', Auth::guard('customer')->id())
            ->firstOrFail();

        $groupedOrder = $this->findOrderGroup($order);

        return response()->json([
            'order' => $this->buildGroupedOrder($groupedOrder),
        ]);
    }

    public function cancel(Order $order)
    {
        if ((int) $order->customer_id !== (int) Auth::guard('customer')->id()) {
            return response()->json([
                'message' => 'You cannot cancel this order.',
            ], 403);
        }

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending orders can be cancelled.',
            ], 422);
        }

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($lockedOrder->status !== 'pending') {
                abort(422, 'Only pending orders can be cancelled.');
            }

            $product = Product::query()
                ->lockForUpdate()
                ->find($lockedOrder->product_id);

            if ($product) {
                $product->increment('stock', $lockedOrder->quantity);
            }

            $lockedOrder->update([
                'status' => 'cancelled',
            ]);
        });

        return response()->json([
            'message' => 'Order cancelled successfully.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $customerId = Auth::guard('customer')->id();
        $createdOrders = [];
        $orderTotal = 0;

        DB::transaction(function () use (
            $validated,
            $customerId,
            &$createdOrders,
            &$orderTotal
        ) {
            foreach ($validated['items'] as $item) {
                $product = Product::query()
                    ->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];

                if ((int) $product->stock < $quantity) {
                    abort(422, "Not enough stock for {$product->name}.");
                }

                $subtotal = (float) $product->price * $quantity;
                $discount = 0;
                $totalPrice = $subtotal - $discount;

                $order = Order::create([
                    'customer_id' => $customerId,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total_price' => $totalPrice,
                    'profit' => 0,
                    'status' => 'pending',
                ]);

                $product->decrement('stock', $quantity);

                $createdOrders[] = $this->formatOrder(
                    $order->load('product')
                );

                $orderTotal += $totalPrice;
            }
        });

        return response()->json([
            'message' => 'Order placed successfully.',
            'orders' => $createdOrders,
            'total' => number_format($orderTotal, 2, '.', ''),
        ], 201);
    }

    private function groupOrdersByCheckout(Collection $orders): array
    {
        $groups = $orders
            ->groupBy(function (Order $order) {
                $createdAt = $order->created_at ? $order->created_at->format('Y-m-d H:i:s.u') : $order->id;

                return $createdAt;
            })
            ->values();

        return $groups
            ->map(fn (Collection $group) => $this->buildGroupedOrder($group))
            ->values()
            ->all();
    }

    private function findOrderGroup(Order $order): Collection
    {
        return Order::with('product')
            ->where('customer_id', Auth::guard('customer')->id())
            ->where('created_at', $order->created_at)
            ->latest()
            ->get();
    }

    private function buildGroupedOrder(Collection $orders): array
    {
        $groupedOrders = $orders->values();

        if ($groupedOrders->isEmpty()) {
            return [];
        }

        $baseOrder = $groupedOrders->first();
        $items = $groupedOrders
            ->map(function (Order $order) {
                return [
                    'id' => $order->id,
                    'customer_id' => $order->customer_id,
                    'product_id' => $order->product_id,
                    'quantity' => (int) $order->quantity,
                    'subtotal' => number_format((float) ($order->subtotal ?? $order->total_price ?? 0), 2, '.', ''),
                    'discount' => number_format((float) ($order->discount ?? 0), 2, '.', ''),
                    'total_price' => number_format((float) ($order->total_price ?? 0), 2, '.', ''),
                    'status' => $order->status,
                    'created_at' => $order->created_at?->toISOString(),
                    'updated_at' => $order->updated_at?->toISOString(),
                    'product' => $this->formatProduct($order->product),
                ];
            })
            ->values()
            ->all();

        $totalPrice = $groupedOrders->sum(function (Order $order) {
            return (float) ($order->total_price ?? 0);
        });

        $subtotal = $groupedOrders->sum(function (Order $order) {
            return (float) ($order->subtotal ?? $order->total_price ?? 0);
        });

        $discount = $groupedOrders->sum(function (Order $order) {
            return (float) ($order->discount ?? 0);
        });

        $orderData = $baseOrder->toArray();
        $orderData['id'] = (int) $baseOrder->id;
        $orderData['quantity'] = (int) $groupedOrders->sum('quantity');
        $orderData['subtotal'] = number_format($subtotal, 2, '.', '');
        $orderData['discount'] = number_format($discount, 2, '.', '');
        $orderData['total_price'] = number_format($totalPrice, 2, '.', '');
        $orderData['product'] = $items[0]['product'] ?? null;
        $orderData['items'] = $items;

        return $orderData;
    }

    private function formatOrder(Order $order): array
    {
        $orderData = $order->toArray();
        $orderData['product'] = $this->formatProduct($order->product);

        return $orderData;
    }

    private function formatProduct(?Product $product): ?array
    {
        if (!$product) {
            return null;
        }

        $images = json_decode((string) $product->img, true);

        if (!is_array($images)) {
            $images = $product->img ? [$product->img] : [];
        }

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
    }
}
