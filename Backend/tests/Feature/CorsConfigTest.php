<?php

namespace Tests\Feature;

use Tests\TestCase;

class CorsConfigTest extends TestCase
{
    public function test_frontend_dev_server_is_allowed_with_credentials(): void
    {
        $this->assertTrue(config('cors.supports_credentials'));
        $this->assertContains('http://localhost:5173', config('cors.allowed_origins'));
        $this->assertContains('http://127.0.0.1:5173', config('cors.allowed_origins'));
    }
}
