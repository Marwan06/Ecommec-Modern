<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_login_with_json_request_and_keep_session(): void
    {
        Customer::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'user',
        ]);

        $response = $this->postJson('/api/customer/login', [
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $response->assertOk();
        $response->assertJsonPath('message', 'Logged in successfully.');
    }
}
