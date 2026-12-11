<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutGroupingTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_details_include_all_products_from_same_checkout(): void
    {
        $customer = Customer::create([
            'name' => 'Ali',
            'email' => 'ali@example.com',
            'phone' => '123456789',
            'address' => 'Cairo',
            'password' => bcrypt('secret123'),
            'role' => 'user',
        ]);

        $productOne = Product::create([
            'name' => 'Laptop',
            'price' => 1000,
            'stock' => 10,
            'company' => 'Dell',
            'category' => 'Tech',
            'description' => 'Nice',
            'count' => 0,
            'img' => 'laptop.png',
        ]);

        $productTwo = Product::create([
            'name' => 'Mouse',
            'price' => 50,
            'stock' => 20,
            'company' => 'Logitech',
            'category' => 'Tech',
            'description' => 'Good',
            'count' => 0,
            'img' => 'mouse.png',
        ]);

        $now = now();

        $firstOrder = Order::create([
            'customer_id' => $customer->id,
            'product_id' => $productOne->id,
            'quantity' => 1,
            'subtotal' => 1000,
            'discount' => 0,
            'total_price' => 1000,
            'profit' => 0,
            'status' => 'pending',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Order::create([
            'customer_id' => $customer->id,
            'product_id' => $productTwo->id,
            'quantity' => 2,
            'subtotal' => 100,
            'discount' => 0,
            'total_price' => 100,
            'profit' => 0,
            'status' => 'pending',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($customer, 'customer')
            ->getJson('/api/orders/' . $firstOrder->id)
            ->assertOk()
            ->assertJsonPath('order.items.0.product.name', 'Laptop')
            ->assertJsonPath('order.items.1.product.name', 'Mouse');
    }
}
