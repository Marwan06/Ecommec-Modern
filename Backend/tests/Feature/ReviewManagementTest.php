<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_a_review_only(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'admin',
        ]);

        $product = Product::create([
            'name' => 'Laptop',
            'price' => 1200,
            'stock' => 5,
            'company' => 'Dell',
            'category' => 'Tech',
            'description' => 'Great laptop',
            'count' => 0,
            'img' => 'laptop.png',
        ]);

        $review = Review::create([
            'product_id' => $product->id,
            'customer_name' => 'Ali',
            'rating' => 4,
            'comment' => 'Nice product and fast delivery',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->delete('/reviews/' . $review->id)
            ->assertRedirect('/reviews')
            ->assertSessionHas('success', 'Review deleted successfully.');

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }
}
