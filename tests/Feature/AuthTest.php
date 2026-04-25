<?php

namespace Tests\Feature;

use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test Vendor',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'business_name' => 'Test Business',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['vendor' => ['id', 'name', 'email', 'business_name']]);

        $this->assertDatabaseHas('vendors', ['email' => 'test@example.com']);
    }

    public function test_vendor_can_login(): void
    {
        $vendor = Vendor::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $vendor->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['vendor', 'token', 'token_type', 'expires_in']);
    }

    public function test_vendor_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_vendor_can_logout(): void
    {
        $vendor = Vendor::factory()->create();
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/auth/logout');

        $response->assertStatus(200);
    }

    public function test_authenticated_vendor_can_get_profile(): void
    {
        $vendor = Vendor::factory()->create();
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me');

        $response->assertStatus(200)
            ->assertJson(['vendor' => ['id' => $vendor->id]]);
    }

    public function test_unauthenticated_vendor_cannot_access_protected_routes(): void
    {
        $response = $this->getJson('/api/auth/me');
        $response->assertStatus(401);
    }
}
