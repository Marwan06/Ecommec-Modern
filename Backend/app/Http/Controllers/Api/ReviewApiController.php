<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewApiController extends Controller
{
    public function index(Product $product)
    {
        $reviews = Review::query()
            ->where('product_id', $product->id)
            ->where('status', 'approved')
            ->latest()
            ->get();

        $averageRating = $reviews->avg('rating') ?? 0;

        return response()->json([
            'reviews' => $reviews->map(function (Review $review) {
                return [
                    'id' => $review->id,
                    'name' => $review->customer_name,
                    'rating' => (int) $review->rating,
                    'comment' => $review->comment,
                    'date' => $review->created_at?->format('Y-m-d'),
                ];
            })->values(),
            'average_rating' => round((float) $averageRating, 1),
            'reviews_count' => $reviews->count(),
        ]);
    }

    public function store(Request $request, Product $product)
    {
        if (! Auth::guard('customer')->check()) {
            return response()->json([
                'message' => 'Please log in to submit a review.',
            ], 401);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'name' => ['nullable', 'string', 'max:100'],
        ]);

        $customer = Auth::guard('customer')->user();
        $customerName = trim((string) ($validated['name'] ?? $customer->name ?? 'Customer'));

        $review = Review::create([
            'product_id' => $product->id,
            'customer_name' => $customerName !== '' ? $customerName : 'Customer',
            'rating' => $validated['rating'],
            'comment' => trim($validated['comment']),
            'status' => 'approved',
        ]);

        return response()->json([
            'message' => 'Review submitted successfully.',
            'review' => [
                'id' => $review->id,
                'name' => $review->customer_name,
                'rating' => (int) $review->rating,
                'comment' => $review->comment,
                'date' => $review->created_at?->format('Y-m-d'),
            ],
        ], 201);
    }
}
