<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads_with_reasonable_query_count()
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $productA = Product::create([
            'name' => 'Product A',
            'price' => 100,
            'stock' => 20,
            'company' => 'Acme',
            'category' => 'Electronics',
            'description' => 'Test product',
            'count' => 0,
            'img' => 'product-a.jpg',
        ]);

        $productB = Product::create([
            'name' => 'Product B',
            'price' => 200,
            'stock' => 8,
            'company' => 'Acme',
            'category' => 'Home',
            'description' => 'Another test product',
            'count' => 0,
            'img' => 'product-b.jpg',
        ]);

        $customer = Customer::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '123456789',
            'address' => 'Somewhere',
            'password' => bcrypt('secret'),
            'role' => 'user',
        ]);

        Order::create([
            'customer_id' => $customer->id,
            'product_id' => $productA->id,
            'quantity' => 2,
            'total_price' => 250.00,
            'status' => 'completed',
        ]);

        Order::create([
            'customer_id' => $customer->id,
            'product_id' => $productB->id,
            'quantity' => 3,
            'total_price' => 650.00,
            'status' => 'completed',
        ]);

        DB::enableQueryLog();

        $response = $this->get('/');

        $queryCount = count(DB::getQueryLog());

        $response->assertOk();
        $this->assertLessThanOrEqual(12, $queryCount, 'Dashboard query count is too high.');
    }
}
